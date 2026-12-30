<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Mail\NewNotification;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Signal;
use App\Models\Mt4Details;
use App\Models\Settings;
use App\Models\SignalPlan;
use App\Models\SignalSubscription;
use App\Models\Tp_Transaction;
use App\Models\Wdmethod;
use App\Helpers\CurrencyHelper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class UserSubscriptionController extends Controller
{

    public function index()
    {
        $user = auth()->user();
        $title = "Signal Subscribed";
        // Check if the user has an active signal subscription
        $activeSubscription = SignalSubscription::where('user_id', $user->id)
            ->where('expires_at', '>', now())
            ->exists();

        if (!$activeSubscription) {
            return redirect()->route('user.signal.plans')->with('message', 'You need an active subscription via fresh deposit to view signals.');
        }

        $signals = Signal::latest()->get(); // Fetch all signals
        return view('user.signals.index', compact('signals', 'title'));
    }

    public function showPlans()
    {
        $plans = SignalPlan::all();
        $settings = Settings::where('id', 1)->first();
        $payment_methods = Wdmethod::where('status', 'enabled')
            ->where(function ($q) {
                $q->where('type', 'deposit')->orWhere('type', 'both');
            })->get();
        $title = 'Subscribe Signals';
        return view('user.signals.subscribe', compact('plans', 'title', 'settings', 'payment_methods'));
    }

    // Handle Subscription Logic via Fresh Deposit
    public function subscribe(Request $request)
    {
        $user = Auth::user();
        $plan = SignalPlan::findOrFail($request->plan_id);

        // Create or update subscription record
        $subscription = SignalSubscription::updateOrCreate(
            ['user_id' => $user->id, 'signal_plan_id' => $plan->id],
            ['expires_at' => now()->addDays($plan->duration)]
        );

        $method = null;
        if ($request->filled('payment_method')) {
            $method = Wdmethod::where('status', 'enabled')
                ->where(function ($q) use ($request) {
                    $q->where('id', $request->payment_method)
                      ->orWhere('name', $request->payment_method);
                })->first();
        }

        if ($method) {
            $request->session()->put('amount', CurrencyHelper::toUsd($plan->price));
            $request->session()->put('payment_mode', $method->name);
            $request->session()->put('intent', '');

            return redirect()->route('payment')
                ->with('success', 'Signal subscription initiated! Please complete your fresh deposit of ' . CurrencyHelper::formatForUser($plan->price) . ' via ' . $method->name . '.');
        }

        return redirect()->route('deposits')
            ->with('success', 'Signal subscription initiated! Please make a fresh deposit of ' . CurrencyHelper::formatForUser($plan->price) . ' to finalize your subscription.');
    }

    // Show user's active subscriptions
    public function mySubscriptions()
    {
        $title = 'Signals';
        $settings = Settings::where('id', 1)->first();
        $subscriptions = SignalSubscription::where('user_id', Auth::id())
            ->with('plan')
            ->get();
        $payment_methods = Wdmethod::where('status', 'enabled')
            ->where(function ($q) {
                $q->where('type', 'deposit')->orWhere('type', 'both');
            })->get();

        return view('user.signals.subscriptions', compact('subscriptions', 'title', 'settings', 'payment_methods'));
    }

    // Renew an existing signal subscription via Fresh Deposit
    public function renew(Request $request, $subscriptionId)
    {
        $subscription = SignalSubscription::where('id', $subscriptionId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $plan = SignalPlan::findOrFail($subscription->signal_plan_id);

        $baseDate = $subscription->expires_at > now()
            ? \Carbon\Carbon::parse($subscription->expires_at)
            : now();

        $subscription->expires_at = $baseDate->addDays($plan->duration);
        $subscription->save();

        $method = null;
        if ($request->filled('payment_method')) {
            $method = Wdmethod::where('status', 'enabled')
                ->where(function ($q) use ($request) {
                    $q->where('id', $request->payment_method)
                      ->orWhere('name', $request->payment_method);
                })->first();
        }

        if ($method) {
            $request->session()->put('amount', CurrencyHelper::toUsd($plan->price));
            $request->session()->put('payment_mode', $method->name);
            $request->session()->put('intent', '');

            return redirect()->route('payment')
                ->with('success', 'Subscription renewal initiated! Please complete your fresh deposit of ' . CurrencyHelper::formatForUser($plan->price) . ' via ' . $method->name . '.');
        }

        return redirect()->route('deposits')
            ->with('success', 'Subscription renewal initiated! Please make a fresh deposit of ' . CurrencyHelper::formatForUser($plan->price) . ' to finalize your renewal.');
    }

}

