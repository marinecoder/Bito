<?php

namespace App\Jobs;

use App\Models\MiningSubscription;
use App\Models\MiningPlan;
use App\Models\Tp_Transaction;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CalculateMiningProfit
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Calculate and accrue profit for active mining subscriptions,
     * then auto-settle any that have expired.
     */
    public function handle(): void
    {
        // ── Accrue profit for all active subscriptions ──────────────
        $subscriptions = MiningSubscription::active()->with('plan')->get();

        foreach ($subscriptions as $subscription) {
            // Use last_profit_calculated_at if set, otherwise use started_at
            $lastCalc = $subscription->last_profit_calculated_at
                ?? $subscription->started_at;

            if (!$lastCalc) {
                continue;
            }

            $hoursElapsed = $lastCalc->diffInMinutes(now()) / 60;

            if ($hoursElapsed < 0.01) {
                continue;
            }

            $dailyProfit = $subscription->invested_amount * ($subscription->daily_roi_snapshot / 100);
            $profitIncrement = $dailyProfit * ($hoursElapsed / 24);

            $subscription->accumulated_profit += $profitIncrement;
            $subscription->last_profit_calculated_at = now();
            $subscription->save();

            // Track on the plan's total_profit
            if ($subscription->plan) {
                $subscription->plan->total_profit += $profitIncrement;
                $subscription->plan->save();
            }
        }

        // ── Auto-settle expired subscriptions ───────────────────────
        $expired = MiningSubscription::expired()->with(['user', 'plan'])->get();

        foreach ($expired as $subscription) {
            $payout = $subscription->totalPayout();
            $user = $subscription->user;

            if ($user) {
                $user->account_bal += $payout;
                $user->roi = ($user->roi ?? 0) + $subscription->accumulated_profit + $subscription->admin_profit_adjustment;
                $user->save();

                // Audit trail
                Tp_Transaction::create([
                    'user'    => $user->id,
                    'plan'    => 'Mining: ' . ($subscription->plan->name ?? 'Plan'),
                    'amount'  => $payout,
                    'type'    => 'Mining Profit',
                ]);

                NotificationService::notifyUser(
                    $user,
                    'mining',
                    'Mining Subscription Completed',
                    'Your mining subscription has matured. $' . number_format($payout, 2) . ' has been credited to your balance.',
                    url('dashboard/mining')
                );
            }

            $subscription->status = 'completed';
            $subscription->settled_by = 'system';
            $subscription->settled_at = now();
            $subscription->save();

            if ($subscription->plan) {
                $subscription->plan->decrement('subscribers_count');
            }
        }
    }
}
