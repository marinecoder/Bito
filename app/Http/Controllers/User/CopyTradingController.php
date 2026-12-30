<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Expert;
use App\Models\CopyPosition;
use App\Models\CopySimulatedTrade;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\NotificationService;
use App\Helpers\CurrencyHelper;
use Carbon\Carbon;

class CopyTradingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $experts = Expert::active()->paginate(12);

        $activeCount = CopyPosition::where('user_id', $user->id)
            ->where('status', 'active')
            ->count();

        $title = 'Copy Trading';
        return view('user.copy_trading.index')->with([
            'title' => $title,
            'experts' => $experts,
            'activeCount' => $activeCount,
        ]);
    }

    public function showExpert($id)
    {
        $user = Auth::user();
        $expert = Expert::findOrFail($id);

        $activePosition = CopyPosition::where('user_id', $user->id)
            ->where('expert_id', $id)
            ->where('status', 'active')
            ->first();

        $recentTrades = CopySimulatedTrade::whereHas('position', function ($q) use ($id) {
            $q->where('expert_id', $id);
        })->orderByDesc('executed_at')->limit(20)->get();

        $title = $expert->name;
        return view('user.copy_trading.show')->with([
            'title' => $title,
            'expert' => $expert,
            'activePosition' => $activePosition,
            'recentTrades' => $recentTrades,
        ]);
    }

    public function startCopying(Request $request, $expertId)
    {
        $request->validate([
            'invested_amount' => 'required|numeric|min:1',
        ]);

        $expert = Expert::findOrFail($expertId);
        $user = User::find(Auth::id());

        if (!$expert->is_active) {
            return redirect()->back()->with('message', 'This expert is not available for copying.');
        }

        $amount = CurrencyHelper::toUsd($request->invested_amount);

        if ($amount < $expert->min_startup_capital) {
            return redirect()->back()->with('message', 'Minimum investment is ' . CurrencyHelper::formatForUser($expert->min_startup_capital));
        }

        if ($expert->max_capital && $amount > $expert->max_capital) {
            return redirect()->back()->with('message', 'Maximum investment is ' . CurrencyHelper::formatForUser($expert->max_capital));
        }

        if ($user->account_bal < $amount) {
            return redirect()->back()->with('message', 'Insufficient balance. You have ' . CurrencyHelper::formatForUser($user->account_bal));
        }

        $existing = CopyPosition::where('user_id', $user->id)
            ->where('expert_id', $expertId)
            ->where('status', 'active')
            ->exists();

        if ($existing) {
            return redirect()->back()->with('message', 'You are already copying this expert.');
        }

        // Calculate fee, working amount, target profit
        $feeAmount    = round($amount * ($expert->fee_percentage / 100), 2);
        $workingAmount = round($amount - $feeAmount, 2);
        $profitPct    = $expert->profit_percentage > 0 ? $expert->profit_percentage : ($expert->daily_roi * ($expert->getDurationInHours() / 24));
        $targetProfit  = round($workingAmount * ($profitPct / 100), 2);
        $durationHours = $expert->getDurationInHours();

        // Schedule first trade
        $intervalMin = max(1, (int) $expert->trade_interval_min);
        $intervalMax = max($intervalMin, (int) $expert->trade_interval_max);
        $nextTradeAt = Carbon::now()->addMinutes(mt_rand($intervalMin, $intervalMax));
        $expiresAt   = Carbon::now()->addHours($durationHours);

        // Debit full invested amount
        $user->account_bal -= $amount;
        $user->save();

        CopyPosition::create([
            'user_id'               => $user->id,
            'expert_id'             => $expert->id,
            'invested_amount'       => $amount,
            'fee_amount'            => $feeAmount,
            'working_amount'        => $workingAmount,
            'accumulated_profit'    => 0,
            'target_profit'         => $targetProfit,
            'daily_roi_snapshot'    => $expert->daily_roi,
            'started_at'            => now(),
            'next_trade_at'         => $nextTradeAt,
            'expires_at'            => $expiresAt,
            'status'                => 'active',
        ]);

        NotificationService::notifyUser(
            $user,
            'copy_trade',
            'Started Copying Expert',
            'You are now copying ' . $expert->name . ' with ' . CurrencyHelper::formatForUser($amount) . ' for ' . $durationHours . ' hours.',
            url('dashboard/copy-trading/active')
        );

        return redirect()->route('copyTrading.active')->with('success', 'You are now copying ' . $expert->name . '!');
    }

    public function stopCopying($positionId)
    {
        $user = User::find(Auth::id());

        $position = CopyPosition::where('id', $positionId)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->with('expert')
            ->firstOrFail();

        $expert = $position->expert;

        // Remaining = working_amount + current accumulated profit
        $working      = $position->working_amount ?? $position->invested_amount;
        $currentProfit = $position->accumulated_profit;
        $remaining    = $working + $currentProfit;

        // Apply early-stop penalty
        $penaltyPct    = $expert ? (float) $expert->early_stop_penalty : 0;
        $penaltyAmount = round($remaining * ($penaltyPct / 100), 2);
        $returnAmount  = max(0, round($remaining - $penaltyAmount, 2));

        $user->account_bal += $returnAmount;
        $user->save();

        $position->status     = 'stopped';
        $position->stopped_at = now();
        $position->settled_by = 'user';
        $position->settled_at = now();
        $position->next_trade_at = null;
        $position->save();

        $penaltyNote = $penaltyAmount > 0 ? ' (Penalty: ' . CurrencyHelper::formatForUser($penaltyAmount) . ')' : '';

        NotificationService::notifyUser(
            $user,
            'copy_trade',
            'Copy Trading Stopped',
            'You stopped copying. ' . CurrencyHelper::formatForUser($returnAmount) . ' credited to your balance.' . $penaltyNote,
            url('dashboard/copy-trading/history')
        );

        return redirect()->route('copyTrading.history')->with('success', 'Copying stopped. ' . CurrencyHelper::formatForUser($returnAmount) . ' credited.' . $penaltyNote);
    }

    public function activeCopies()
    {
        $user = Auth::user();
        $sessions = CopyPosition::where('user_id', $user->id)
            ->where('status', 'active')
            ->with(['expert', 'simulatedTrades' => function ($q) {
                $q->orderByDesc('executed_at')->limit(10);
            }])
            ->orderByDesc('created_at')
            ->get();

        $title = 'Active Copy Sessions';
        return view('user.copy_trading.active')->with([
            'title'    => $title,
            'sessions' => $sessions,
        ]);
    }

    public function history()
    {
        $user = Auth::user();
        $sessions = CopyPosition::where('user_id', $user->id)
            ->whereIn('status', ['completed', 'stopped', 'settled'])
            ->with('expert')
            ->orderByDesc('created_at')
            ->paginate(20);

        $title = 'Copy Trade History';
        return view('user.copy_trading.history')->with([
            'title'    => $title,
            'sessions' => $sessions,
        ]);
    }

    public function showPosition($id)
    {
        $user = Auth::user();

        $position = CopyPosition::where('id', $id)
            ->where('user_id', $user->id)
            ->with('expert')
            ->firstOrFail();

        $trades = $position->simulatedTrades()->with('tradingAsset')->orderByDesc('executed_at')->paginate(20);

        $title = 'Copy Position #' . $position->id;
        return view('user.copy_trading.position')->with([
            'title'    => $title,
            'position' => $position,
            'trades'   => $trades,
        ]);
    }
}

