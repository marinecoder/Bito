<?php

namespace App\Jobs;

use App\Models\CopyPosition;
use App\Models\CopySimulatedTrade;
use App\Models\Expert;
use App\Models\TradingAsset;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CalculateCopyTradeProfit
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Finalize expired copy positions:
     *  - Create a final adjustment trade to bring accumulated_profit exactly to target_profit.
     *  - Return working_amount + target_profit + admin_profit_adjustment to user balance.
     *  - Mark session as completed.
     *
     * For legacy positions (no working_amount / target_profit), falls back to the
     * old daily-ROI accumulation and full invested_amount + profit payout.
     */
    public function handle(): void
    {
        $expired = CopyPosition::expired()->with(['user', 'expert'])->get();

        foreach ($expired as $position) {
            try {
                $user = $position->user;
                if (!$user) {
                    continue;
                }

                $workingAmount = $position->working_amount ?? $position->invested_amount;
                $targetProfit  = $position->target_profit;

                // ── New-style session (has target_profit) ──────────────────────
                if ($targetProfit !== null && $workingAmount > 0) {
                    $finalAdjustment = $targetProfit - $position->accumulated_profit;

                    // Create a final adjustment trade if needed (closes the gap precisely)
                    if (abs($finalAdjustment) >= 0.01) {
                        $asset = TradingAsset::active()->inRandomOrder()->first();
                        if ($asset) {
                            $result  = $finalAdjustment > 0 ? 'WIN' : 'LOSS';
                            $adjAmt  = abs(round($finalAdjustment, 2));
                            $action  = mt_rand(0, 1) === 0 ? 'buy' : 'sell';
                            $entry   = $asset->price ?? 1;
                            $pct     = $adjAmt > 0 ? ($adjAmt / max(1, $workingAmount)) : 0;
                            $exit    = $action === 'buy'
                                ? $entry * (1 + ($finalAdjustment > 0 ? $pct : -$pct))
                                : $entry * (1 - ($finalAdjustment > 0 ? -$pct : $pct));

                            CopySimulatedTrade::create([
                                'copy_position_id' => $position->id,
                                'trading_asset_id' => $asset->id,
                                'asset_name'       => $asset->symbol ?? $asset->name,
                                'asset_class'      => $asset->asset_class,
                                'action'           => $action,
                                'entry_price'      => $entry,
                                'exit_price'       => max(0, round($exit, 8)),
                                'amount'           => $adjAmt,
                                'profit_loss'      => round($finalAdjustment, 2),
                                'result'           => $result,
                                'executed_at'      => now(),
                            ]);
                        }
                        $position->accumulated_profit = $targetProfit;
                    }

                    $payout = $workingAmount + $targetProfit + $position->admin_profit_adjustment;

                // ── Legacy session (no target_profit) — old daily-ROI approach ─
                } else {
                    $expert = $position->expert;
                    if ($expert) {
                        $lastCalc    = $position->updated_at > $position->started_at
                            ? $position->updated_at
                            : $position->started_at;
                        $hoursElapsed = now()->diffInMinutes($lastCalc) / 60;
                        if ($hoursElapsed > 0) {
                            $dailyProfit    = $position->invested_amount * ($position->daily_roi_snapshot / 100);
                            $profitInc      = $dailyProfit * ($hoursElapsed / 24);
                            $expertSharePct = $expert->profit_share_percentage / 100;
                            $expertShare    = $profitInc * $expertSharePct;
                            $userProfit     = $profitInc - $expertShare;
                            $position->accumulated_profit += $userProfit;
                            $expert->total_profit         += $expertShare;
                            $expert->save();
                        }
                    }
                    $payout = $position->invested_amount + $position->accumulated_profit + $position->admin_profit_adjustment;
                }

                // ── Credit user and complete session ──────────────────────────
                $user->account_bal += max(0, $payout);
                $user->save();

                $position->status     = 'completed';
                $position->settled_by = 'system';
                $position->settled_at = now();
                $position->next_trade_at = null;
                $position->save();

                NotificationService::notifyUser(
                    $user,
                    'copy_trade',
                    'Copy Trade Completed',
                    'Your copy trading session has matured. $' . number_format(max(0, $payout), 2) . ' has been credited to your balance.',
                    url('dashboard/copy-trading/history')
                );
            } catch (\Exception $e) {
                Log::error('CalculateCopyTradeProfit failed for position #' . $position->id . ': ' . $e->getMessage());
            }
        }
    }
}
