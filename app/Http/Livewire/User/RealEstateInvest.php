<?php

namespace App\Http\Livewire\User;

use App\Models\RealEstateInvestment;
use App\Models\RealEstateProperty;
use App\Models\Settings;
use App\Models\Tp_Transaction;
use App\Models\User;
use App\Mail\NewNotification;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class RealEstateInvest extends Component
{
    public $propertyId = null;
    public $amount     = '';
    public $feedback   = '';

    protected $listeners = ['openRealEstateInvest' => 'loadProperty', 'submitRealEstateInvest' => 'submitInvestment'];

    public function loadProperty($id)
    {
        $prop = RealEstateProperty::where('id', $id)->where('status', 'active')->first();
        if (!$prop) {
            $this->feedback = 'Property not available.';
            return;
        }
        $this->propertyId = $id;
        $this->amount     = $prop->min_investment;
        $this->feedback   = '';
    }

    public function submitInvestment($id, $amount)
    {
        $this->propertyId = $id;
        $this->amount     = $amount;
        $this->invest();
    }

    private function fail($msg)
    {
        $this->feedback = $msg;
        $this->dispatchBrowserEvent('re-invest-error', ['message' => $msg]);
    }

    public function invest()
    {
        if (!$this->propertyId) {
            $this->fail('No property selected.');
            return;
        }

        $property = RealEstateProperty::where('id', $this->propertyId)
            ->where('status', 'active')->first();

        if (!$property) {
            $this->fail('Property is no longer available.');
            return;
        }

        $amount = floatval($this->amount);

        if ($amount <= 0) {
            $this->fail('Please enter a valid amount.');
            return;
        }

        if ($amount < $property->min_investment || $amount > $property->max_investment) {
            $this->fail('Amount must be between $' . number_format($property->min_investment, 2)
                . ' and $' . number_format($property->max_investment, 2) . '.');
            return;
        }

        $user = User::find(Auth::id());

        if ($user->account_bal < $amount) {
            $this->fail('Insufficient account balance.');
            return;
        }

        $tokens    = $property->token_price > 0 ? (int) floor($amount / $property->token_price) : 0;
        $available = $property->total_tokens - $property->tokens_sold;

        if ($tokens > $available) {
            $this->fail('Not enough tokens available for this amount.');
            return;
        }

        DB::transaction(function () use ($property, $tokens, $amount, $user) {
            User::where('id', $user->id)->decrement('account_bal', $amount);
            RealEstateProperty::where('id', $property->id)->increment('tokens_sold', $tokens);

            RealEstateInvestment::create([
                'user_id'       => $user->id,
                'property_id'   => $property->id,
                'amount'        => $amount,
                'tokens'        => $tokens,
                'profit_earned' => 0,
                'status'        => 'active',
                'activated_at'  => Carbon::now(),
                'expire_date'   => Carbon::now()->addDays($property->expiration_days),
                'last_growth'   => Carbon::now(),
            ]);

            Tp_Transaction::create([
                'user'   => $user->id,
                'plan'   => $property->name,
                'amount' => $amount,
                'type'   => 'Real Estate Investment',
            ]);

            NotificationService::notifyUser(
                $user, 'investment',
                'Real Estate Investment',
                'You invested $' . number_format($amount, 2) . ' in ' . $property->name . '.',
                url('dashboard/my-real-estate')
            );

            try {
                $settings = Settings::find(1);
                Mail::to($settings->contact_email)->send(new NewNotification(
                    "{$user->name} invested \${$amount} in real estate: {$property->name}",
                    "{$user->name} made a real estate investment",
                    'Admin'
                ));
            } catch (\Exception $e) {
                Log::error('RE invest admin email: ' . $e->getMessage());
            }
        });

        $this->feedback   = '';
        $this->amount     = '';
        $this->propertyId = null;

        $this->dispatchBrowserEvent('re-invest-success', [
            'message' => 'Investment successful! You own ' . number_format($tokens) . ' tokens in ' . $property->name . '.',
        ]);
    }

    public function render()
    {
        $property = $this->propertyId
            ? RealEstateProperty::find($this->propertyId)
            : null;

        return view('livewire.user.real-estate-invest', [
            'property' => $property,
            'balance'  => Auth::user()->account_bal ?? 0,
        ]);
    }
}
