<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\MiningPlan;
use App\Models\MiningSubscription;
use App\Models\Tp_Transaction;
use App\Services\NotificationService;
use App\Helpers\CurrencyHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MiningController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $plans = MiningPlan::active()->get();
        $subscriptions = MiningSubscription::where('user_id', $user->id)
            ->with('plan')
            ->orderByDesc('created_at')
            ->get();

        $totalInvested = $subscriptions->whereIn('status', ['active', 'stopped'])->sum('invested_amount');
        $totalEarned   = $subscriptions->sum(fn($s) => $s->accumulated_profit + $s->admin_profit_adjustment);

        $title = 'Cloud Mining';
        return view('user.mining.index', compact('title', 'plans', 'subscriptions', 'totalInvested', 'totalEarned'));
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'mining_plan_id' => 'required|exists:mining_plans,id',
            'amount'         => 'required|numeric|min:1',
        ]);

        $plan = MiningPlan::findOrFail($request->mining_plan_id);
        $user = Auth::user();

        if (!$plan->is_active) {
            return redirect()->back()->with('message', 'This mining plan is not currently available.');
        }

        $amount = CurrencyHelper::toUsd($request->amount);

        if ($amount < $plan->min_investment) {
            return redirect()->back()->with('message', 'Minimum investment is ' . CurrencyHelper::formatForUser($plan->min_investment));
        }

        if ($plan->max_investment && $amount > $plan->max_investment) {
            return redirect()->back()->with('message', 'Maximum investment is ' . CurrencyHelper::formatForUser($plan->max_investment));
        }

        if ($user->account_bal < $amount) {
            return redirect()->back()->with('message', 'Insufficient balance. Please deposit funds first.');
        }

        $user->account_bal -= $amount;
        $user->save();

        MiningSubscription::create([
            'user_id'                  => $user->id,
            'mining_plan_id'           => $plan->id,
            'invested_amount'          => $amount,
            'daily_roi_snapshot'       => $plan->daily_roi_percentage,
            'hashrate_snapshot'        => $plan->hashrate,
            'started_at'               => now(),
            'expires_at'               => now()->addDays($plan->duration_days),
            'last_profit_calculated_at'=> now(),
            'status'                   => 'active',
        ]);

        $plan->increment('subscribers_count');

        Tp_Transaction::create([
            'user'   => $user->id,
            'plan'   => 'Mining: ' . $plan->name,
            'amount' => $amount,
            'type'   => 'Mining Investment',
        ]);

        NotificationService::notifyUser(
            $user,
            'mining',
            'Mining Subscription Started',
            'You subscribed to ' . $plan->name . ' with ' . CurrencyHelper::formatForUser($amount) . ' for ' . $plan->duration_days . ' days.',
            url('dashboard/mining')
        );

        return redirect()->route('mining.index')->with('success', 'Mining subscription started! Your rig is now active.');
    }

    public function showSubscription($id)
    {
        $user = Auth::user();

        $subscription = MiningSubscription::where('id', $id)
            ->where('user_id', $user->id)
            ->with('plan')
            ->firstOrFail();

        $title = 'Mining Subscription #' . $subscription->id;
        return view('user.mining.subscription', compact('title', 'subscription'));
    }

    public function stopSubscription($id)
    {
        $user = Auth::user();

        $subscription = MiningSubscription::where('id', $id)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->firstOrFail();

        $subscription->status     = 'stopped';
        $subscription->stopped_at = now();
        $subscription->save();

        if ($subscription->plan) {
            $subscription->plan->decrement('subscribers_count');
        }

        NotificationService::notifyUser(
            $user,
            'mining',
            'Mining Subscription Stopped',
            'Your mining subscription has been stopped. Funds will be settled by our team shortly.',
            url('dashboard/mining')
        );

        return redirect()->route('mining.index')->with('success', 'Your mining subscription has been stopped. Our team will process your settlement shortly.');
    }
}
