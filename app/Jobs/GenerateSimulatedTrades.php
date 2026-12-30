<?php

namespace App\Jobs;

use App\Models\CopyPosition;
use App\Models\CopySimulatedTrade;
use App\Models\TradingAsset;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateSimulatedTrades
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the self-correcting simulated trade algorithm.
     *
     * For each active copy position whose next_trade_at has arrived, this job:
     *  1. Calculates how far the session has progressed toward its target profit.
     *  2. Adjusts win probability to close any gap between expected and actual profit.
     *  3. Records a CopySimulatedTrade and updates accumulated_profit.
     *  4. Schedules the next trade within the expert's interval range.
     */
    public function handle(): void
    {
        $positions = CopyPosition::dueTrade()->with('expert')->get();

        foreach ($positions as $position) {
            try {
                $expert = $position->expert;
                if (!$expert) {
                    continue;
                }

                // Working amount and target profit fall back to invested_amount and
                // daily-ROI-based accumulation for positions created before this migration.
                $workingAmount = $position->working_amount ?? $position->invested_amount;
                $targetProfit  = $position->target_profit;

                // If target_profit was never set (legacy position), compute it now.
                if ($targetProfit === null || $targetProfit <= 0) {
                    $profitPct    = $expert->profit_percentage > 0
                        ? $expert->profit_percentage
                        : ($expert->daily_roi * ($expert->getDurationInHours() / 24));
                    $targetProfit = round($workingAmount * ($profitPct / 100), 2);
                    $position->working_amount = $workingAmount;
                    $position->target_profit  = $targetProfit;
                }

                if ($targetProfit <= 0 || $workingAmount <= 0) {
                    $this->scheduleNext($position, $expert);
                    continue;
                }

                // ── 1. Calculate progress ──────────────────────────────────────
                $totalMinutes   = max(1, $position->started_at->diffInMinutes($position->expires_at));
                $elapsedMinutes = $position->started_at->diffInMinutes(now());
                $progress       = min(1.0, $elapsedMinutes / $totalMinutes);
                $timeRemaining  = 1.0 - $progress;

                // ── 2. Expected vs actual profit, and deficit ──────────────────
                $currentProfit    = $position->accumulated_profit;
                $expectedNow      = $targetProfit * $progress;
                $deficit          = $expectedNow - $currentProfit;

                // ── 3. Self-correcting win probability ────────────────────────
                $onTrackThreshold = $targetProfit * 0.05;
                if (abs($deficit) <= $onTrackThreshold) {
                    $winProbability = 50;
                } elseif ($deficit > 0) {
                    // Behind target — push toward win
                    $winProbability = $timeRemaining < 0.2 ? 90 : 75;
                } else {
                    // Ahead of target — allow more losses
                    $winProbability = $timeRemaining < 0.2 ? 15 : 30;
                }

                // ── 4. Trade size: 2–8% of working amount; up to 15% if late & behind ──
                $minPct = 2;
                $maxPct = 8;
                if (abs($deficit) > ($targetProfit * 0.3) && $timeRemaining < 0.2) {
                    $maxPct = 15;
                }
                $tradePercent = mt_rand($minPct * 100, $maxPct * 100) / 10000;
                $tradeAmount  = max(0.01, round($workingAmount * $tradePercent, 2));

                // ── 5. Pick a random active asset ──────────────────────────────
                $asset = TradingAsset::active()->inRandomOrder()->first();
                if (!$asset || !$asset->price || $asset->price <= 0) {
                    $this->scheduleNext($position, $expert);
                    continue;
                }

                // ── 6. Roll against win probability ───────────────────────────
                $roll   = mt_rand(1, 100);
                $isWin  = $roll <= $winProbability;
                $result = $isWin ? 'WIN' : 'LOSS';
                $pnl    = $isWin ? $tradeAmount : -$tradeAmount;

                $position->accumulated_profit += $pnl;

                // ── 7. Calculate entry/exit price for the trade record ─────────
                $action     = mt_rand(0, 1) === 0 ? 'buy' : 'sell';
                $entryPrice = $asset->price;
                $pctChange  = $tradeAmount > 0 ? (abs($pnl) / $tradeAmount) : 0;
                $exitPrice  = $action === 'buy'
                    ? $entryPrice * (1 + ($isWin ? $pctChange : -$pctChange))
                    : $entryPrice * (1 - ($isWin ? -$pctChange : $pctChange));

                CopySimulatedTrade::create([
                    'copy_position_id' => $position->id,
                    'trading_asset_id' => $asset->id,
                    'asset_name'       => $asset->symbol ?? $asset->name,
                    'asset_class'      => $asset->asset_class,
                    'action'           => $action,
                    'entry_price'      => $entryPrice,
                    'exit_price'       => max(0, round($exitPrice, 8)),
                    'amount'           => $tradeAmount,
                    'profit_loss'      => round($pnl, 2),
                    'result'           => $result,
                    'executed_at'      => now(),
                ]);

                // ── 8. Schedule next trade ─────────────────────────────────────
                $this->scheduleNext($position, $expert);

                $position->save();
            } catch (\Exception $e) {
                Log::error('GenerateSimulatedTrades failed for position #' . $position->id . ': ' . $e->getMessage());
            }
        }
    }

    /**
     * Set next_trade_at on the position based on the expert's configured interval.
     * Sets to null if the next trade would fall after expiry.
     */
    protected function scheduleNext(CopyPosition $position, $expert): void
    {
        $intervalMin = max(1, (int) ($expert->trade_interval_min ?? 5));
        $intervalMax = max($intervalMin, (int) ($expert->trade_interval_max ?? 15));
        // Use app timezone explicitly so the stored value matches MySQL's clock
        $nextAt      = now(config('app.timezone'))->addMinutes(mt_rand($intervalMin, $intervalMax));

        $position->next_trade_at = ($nextAt >= $position->expires_at) ? null : $nextAt;
    }
}
