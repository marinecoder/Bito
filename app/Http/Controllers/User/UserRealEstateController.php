<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\RealEstateInvestment;
use App\Models\RealEstateProperty;
use App\Models\Tp_Transaction;
use App\Models\User;
use App\Mail\NewNotification;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class UserRealEstateController extends Controller
{
    /**
     * Invest in a real estate property.
     */
    public function invest(Request $request)
    {
        $request->validate([
            'property_id' => 'required|integer|exists:real_estate_properties,id',
            'amount'      => 'required|numeric|min:1',
        ]);

        $property = RealEstateProperty::where('id', $request->property_id)
            ->where('status', 'active')
            ->first();

        if (!$property) {
            return redirect()->back()->with('message', 'This property is not available for investment.');
        }

        $amount = floatval($request->amount);

        if ($amount < $property->min_investment || $amount > $property->max_investment) {
            return redirect()->back()->with('message',
                'Investment must be between $' . number_format($property->min_investment, 2) .
                ' and $' . number_format($property->max_investment, 2) . '.'
            );
        }

        return DB::transaction(function () use ($request, $property, $amount) {
            $user = User::where('id', Auth::id())->lockForUpdate()->first();

            if ($user->account_bal < $amount) {
                return redirect()->route('deposits')
                    ->with('message', 'Insufficient balance. Please fund your account first.');
            }

            // Calculate tokens
            $tokens = $property->token_price > 0
                ? (int) floor($amount / $property->token_price)
                : 0;

            // Check token availability
            $available = $property->total_tokens - $property->tokens_sold;
            if ($tokens > $available) {
                return redirect()->back()->with('message', 'Not enough tokens available for this investment amount.');
            }

            // Debit user
            User::where('id', $user->id)
                ->decrement('account_bal', $amount);

            // Increment tokens sold
            RealEstateProperty::where('id', $property->id)
                ->increment('tokens_sold', $tokens);

            // Create investment record
            $expireDate = Carbon::now()->addDays($property->expiration_days);

            RealEstateInvestment::create([
                'user_id'      => $user->id,
                'property_id'  => $property->id,
                'amount'       => $amount,
                'tokens'       => $tokens,
                'profit_earned'=> 0,
                'status'       => 'active',
                'activated_at' => Carbon::now(),
                'expire_date'  => $expireDate,
                'last_growth'  => Carbon::now(),
            ]);

            // Transaction record
            Tp_Transaction::create([
                'user'   => $user->id,
                'plan'   => $property->name,
                'amount' => $amount,
                'type'   => 'Real Estate Investment',
            ]);

            // Notify user
            NotificationService::notifyUser(
                $user, 'investment',
                'Real Estate Investment',
                'You invested $' . number_format($amount, 2) . ' in ' . $property->name . '.',
                url('dashboard/my-real-estate')
            );

            // Notify admin
            try {
                $settings = \App\Models\Settings::find(1);
                Mail::to($settings->contact_email)->send(new NewNotification(
                    "$user->name invested $$amount in real estate: {$property->name}",
                    "$user->name made a real estate investment",
                    'Admin'
                ));
            } catch (\Exception $e) {
                Log::error('Real estate invest admin email failed: ' . $e->getMessage());
            }

            return redirect()->route('myrealestate')
                ->with('success', 'Investment successful! You now own ' . number_format($tokens) . ' tokens in ' . $property->name . '.');
        });
    }

    /**
     * Cancel an active investment and return capital.
     */
    public function cancel($id)
    {
        $investment = RealEstateInvestment::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$investment) {
            abort(404);
        }

        if ($investment->status !== 'active') {
            return back()->with('message', 'This investment is not active and cannot be cancelled.');
        }

        $user     = User::find($investment->user_id);
        $property = $investment->property;

        // Mark cancelled
        $investment->update(['status' => 'cancelled']);

        // Return capital
        User::where('id', $user->id)
            ->increment('account_bal', $investment->amount);

        // Release tokens back
        if ($property) {
            RealEstateProperty::where('id', $property->id)
                ->decrement('tokens_sold', $investment->tokens);
        }

        // Transaction record
        Tp_Transaction::create([
            'user'   => $user->id,
            'plan'   => $property->name ?? 'Real Estate',
            'amount' => $investment->amount,
            'type'   => 'Real Estate Capital Returned',
        ]);

        // Notify user
        NotificationService::notifyUser(
            $user, 'investment',
            'Real Estate Investment Cancelled',
            'Your investment of $' . number_format($investment->amount, 2) . ' in ' . ($property->name ?? 'property') . ' has been cancelled and your capital returned.',
            url('dashboard/my-real-estate')
        );

        try {
            Mail::to($user->email)->send(new NewNotification(
                "Your investment in " . ($property->name ?? 'real estate') . " has been cancelled and your capital of $" . number_format($investment->amount, 2) . " has been returned to your account.",
                'Real Estate Investment Cancelled',
                $user->name
            ));
        } catch (\Exception $e) {
            Log::error('Real estate cancel email failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Investment cancelled and capital returned to your account.');
    }
}
