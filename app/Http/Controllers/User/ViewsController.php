<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CryptoAccount;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Settings;
use App\Models\Plans;
use App\Models\Trade;
use App\Models\User_plans;
use App\Models\Mt4Details;
use App\Models\Deposit;
use App\Models\SettingsCont;
use App\Models\Wdmethod;
use App\Models\Wallets;
use App\Models\Withdrawal;
use App\Models\Tp_Transaction;
use App\Models\PreIpoHolding;
use App\Models\Expert;
use App\Models\SupportTicket;
use App\Models\CopyPosition;
use App\Models\BotSubscription;
use App\Models\CryptoRecord;
use App\Models\UserCryptoBalance;
use App\Models\StockPosition;
use App\Models\NFT;
use App\Models\Loan;
use App\Models\RealEstateProperty;
use App\Models\RealEstateInvestment;
use App\Models\TradingAsset;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ViewsController extends Controller
{

    public function dashboard(Request $request)
    {

        $settings = Settings::where('id', '1')->first();
        $user = User::find(auth()->user()->id);

        //check if user does not have ref link then update his link
        if ($user->ref_link == '') {
            User::where('id', $user->id)
                ->update([
                    'ref_link' => $settings->site_address . '/ref/' . $user->username,
                ]);
        }

        //give reg bonus if new
        if ($user->signup_bonus != "received" && ($settings->signup_bonus != NULL && $settings->signup_bonus > 0)) {
            User::where('id', $user->id)
                ->update([
                    'bonus' => $user->bonus + $settings->signup_bonus,
                    'account_bal' => $user->account_bal + $settings->signup_bonus,
                    'signup_bonus' => "received",
                ]);
            //create history
            Tp_Transaction::create([
                'user' => Auth::user()->id,
                'plan' => "SignUp Bonus",
                'amount' => $settings->signup_bonus,
                'type' => "Bonus",
            ]);
        }

        if (DB::table('crypto_accounts')->where('user_id', Auth::user()->id)->doesntExist()) {
            $cryptoaccnt = new CryptoAccount();
            $cryptoaccnt->user_id = Auth::user()->id;
            $cryptoaccnt->save();
        }

        //sum total deposited
        $total_deposited = DB::table('deposits')->where('user', $user->id)->where('status', 'Processed')->sum('amount');

        $total_withdrawal = DB::table('withdrawals')->where('user', $user->id)->where('status', 'Processed')->sum('amount');

        //log user out if not blocked by admin
        if ($user->status != "active") {
            $request->session()->flush();
            return redirect()->route('dashboard');
        }

        //tradings stats start
        $totalTrades = Trade::where('user_id', $user->id)->count();
        $openTrades = Trade::where('user_id', $user->id)->where('status', 'open')->count();
        $closedTrades = Trade::where('user_id', $user->id)->where('status', 'closed')->count();

        $totalProfit = Trade::where('user_id', $user->id)->where('profit_loss', '>', 0)->sum('profit_loss');
        $totalLoss = Trade::where('user_id', $user->id)->where('profit_loss', '<', 0)->sum('profit_loss');
        $averageProfitLoss = Trade::where('user_id', $user)->where('status', 'closed')->avg('profit_loss');

        // Win/Loss Count
        $wins = Trade::where('user_id', $user->id)->where('result', 'WIN')->count();
        $losses = Trade::where('user_id', $user->id)->where('result', 'LOSS')->count();
        $winLossRatio = $losses > 0 ? round($wins / $losses, 2) : ($wins > 0 ? $wins : 0);

        //trading stats ends
        $topCrypto = \App\Models\TradingAsset::active()->ofClass('crypto')
            ->orderByDesc('market_cap')->take(3)->get();
        $topStocks = \App\Models\TradingAsset::active()->ofClass('stock')
            ->orderByDesc('market_cap')->take(3)->get();
        $topForex  = \App\Models\TradingAsset::active()->ofClass('forex')
            ->orderBy('name')->take(3)->get();
        $topAssets = $topCrypto->concat($topStocks)->concat($topForex)->values();

        // Counts per asset_class for the Categories tab
        $assetClassCounts = \App\Models\TradingAsset::active()
            ->selectRaw('asset_class, COUNT(*) as c')
            ->groupBy('asset_class')
            ->pluck('c', 'asset_class');

        // Mixed list for the Overview "Live Markets" + pair-pills (top crypto + top stocks)
        $liveCrypto = \App\Models\TradingAsset::active()->ofClass('crypto')
            ->orderByDesc('market_cap')->take(3)->get();
        $liveStocks = \App\Models\TradingAsset::active()->ofClass('stock')
            ->orderByDesc('market_cap')->take(3)->get();
        $liveMarkets = $liveCrypto->concat($liveStocks)->values();

        // Full active asset list for the inline desktop trade widget
        $assets = TradingAsset::active()->orderBy('asset_class')->orderBy('name')->get();

        // ──────────────────────────────────────────────────────────────
        // Extended portfolio analytics for the modern dashboard
        // Mirrors TradeController::portfolio() across every module.
        // ──────────────────────────────────────────────────────────────
        $userId = $user->id;
        $mod = $settings->modules ?? [];

        // Trading
        $dashOpenTrades = collect();
        $dashRecentTrades = collect();
        $dashTradeInvested = 0;
        $dashUnrealizedPL = 0;
        $dashRealizedPL = 0;
        $dashClosedCount = 0;
        $dashWinCount = 0;
        if (!empty($mod['trading'])) {
            try {
                $dashOpenTrades = Trade::where('user_id', $userId)
                    ->where('status', 'open')
                    ->where('is_demo', false)
                    ->with('tradingAsset')
                    ->orderByDesc('created_at')
                    ->get();
                foreach ($dashOpenTrades as $trade) {
                    $dashTradeInvested += (float) $trade->amount;
                    $upl = 0;
                    if ($trade->tradingAsset && (float) $trade->entry_price > 0) {
                        $currentPrice = (float) $trade->tradingAsset->price;
                        $entryPrice   = (float) $trade->entry_price;
                        $direction    = $trade->action === 'sell' ? -1 : 1;
                        $upl = (float) $trade->amount * (($currentPrice - $entryPrice) / $entryPrice) * $direction;
                    }
                    $trade->unrealized_pl = round($upl, 2);
                    $dashUnrealizedPL += $trade->unrealized_pl;
                }
                $dashRealizedPL = (float) Trade::where('user_id', $userId)
                    ->where('status', 'closed')
                    ->where('is_demo', false)
                    ->sum('profit_loss');
                $dashClosedCount = Trade::where('user_id', $userId)
                    ->where('status', 'closed')
                    ->where('is_demo', false)
                    ->count();
                $dashWinCount = Trade::where('user_id', $userId)
                    ->where('status', 'closed')
                    ->where('is_demo', false)
                    ->where('profit_loss', '>', 0)
                    ->count();
                $dashRecentTrades = Trade::where('user_id', $userId)
                    ->where('status', 'closed')
                    ->where('is_demo', false)
                    ->with('tradingAsset')
                    ->orderByDesc('settled_at')
                    ->limit(6)
                    ->get();
            } catch (\Throwable $e) {
                // Keep dashboard usable if trading tables are unavailable.
            }
        }

        // Investment plans
        $dashActivePlans = collect();
        $dashPlanInvested = 0;
        $dashPlanProfit = 0;
        if (!empty($mod['investment'])) {
            try {
                $dashActivePlans = User_plans::where('user', $userId)
                    ->where('active', 'yes')
                    ->orderByDesc('id')
                    ->get();
                foreach ($dashActivePlans as $plan) {
                    try { $plan->planDetails = $plan->dplan; } catch (\Throwable $e) { $plan->planDetails = null; }
                }
                $dashPlanInvested = (float) $dashActivePlans->sum('amount');
                $dashPlanProfit   = (float) $dashActivePlans->sum('profit_earned');
            } catch (\Throwable $e) {}
        }

        // Copy trading
        $dashCopyPositions = collect();
        $dashCopyInvested = 0;
        $dashCopyProfit = 0;
        if (!empty($mod['copy_trading'])) {
            try {
                $dashCopyPositions = CopyPosition::where('user_id', $userId)
                    ->where('status', 'active')
                    ->with('expert')
                    ->orderByDesc('started_at')
                    ->get();
                $dashCopyInvested = (float) $dashCopyPositions->sum('invested_amount');
                $dashCopyProfit   = (float) $dashCopyPositions->sum('accumulated_profit');
            } catch (\Throwable $e) {}
        }

        // Bot trading
        $dashBotSubscriptions = collect();
        $dashBotInvested = 0;
        $dashBotProfit = 0;
        if (!empty($mod['bot_trading'])) {
            try {
                $dashBotSubscriptions = BotSubscription::where('user_id', $userId)
                    ->where('status', 'active')
                    ->with('tradingBot')
                    ->orderByDesc('started_at')
                    ->get();
                $dashBotInvested = (float) $dashBotSubscriptions->sum('invested_amount');
                $dashBotProfit   = (float) $dashBotSubscriptions->sum('accumulated_profit');
            } catch (\Throwable $e) {}
        }

        // Pre-IPO holdings
        $dashPreIpoHoldings = collect();
        $dashPreIpoCost = 0;
        $dashPreIpoValue = 0;
        if (!empty($mod['pre_ipo'])) {
            try {
                $dashPreIpoHoldings = PreIpoHolding::where('user_id', $userId)
                    ->whereIn('status', ['held', 'active'])
                    ->with('company')
                    ->get();
                foreach ($dashPreIpoHoldings as $holding) {
                    $dashPreIpoCost  += (float) ($holding->total_cost ?? 0);
                    $dashPreIpoValue += round((float) ($holding->shares ?? 0) * (float) ($holding->company->current_price ?? 0), 2);
                }
            } catch (\Throwable $e) {}
        }

        // Stock positions
        $dashStockPositions = collect();
        $dashStockInvested = 0;
        $dashStockValue = 0;
        if (!empty($mod['stocktrading'])) {
            try {
                $dashStockPositions = StockPosition::where('user_id', $userId)->with('asset')->get();
                foreach ($dashStockPositions as $position) {
                    $invested = (float) ($position->total_invested ?? 0);
                    $value = $position->asset
                        ? round((float) $position->shares * (float) $position->asset->price, 2)
                        : $invested;
                    $position->dash_value = $value;
                    $position->dash_pl    = round($value - $invested, 2);
                    $dashStockInvested += $invested;
                    $dashStockValue    += $value;
                }
            } catch (\Throwable $e) {}
        }

        // NFTs
        $dashOwnedNfts = collect();
        $dashNftValue = 0;
        if (!empty($mod['nft'])) {
            try {
                $dashOwnedNfts = NFT::where('user_id', $userId)
                    ->whereIn('status', ['available', 'listed', 'unlisted'])
                    ->orderByDesc('created_at')
                    ->get();
                $dashNftValue = (float) $dashOwnedNfts->sum('price');
            } catch (\Throwable $e) {}
        }

        // Crypto swaps & holdings
        $dashCryptoHoldings = collect();
        $dashCryptoValue = 0;
        $dashCryptoCost = 0;
        $dashCryptoPL = 0;
        $dashSwapCount = 0;
        $dashSwapVolume = 0;
        if (!empty($mod['cryptoswap'])) {
            try {
                $dashSwapCount  = CryptoRecord::where('user_id', $userId)->count();
                $dashSwapVolume = (float) CryptoRecord::where('user_id', $userId)->sum('amount');
                $holdings = UserCryptoBalance::where('user_id', $userId)
                    ->where('balance', '>', 0)
                    ->with('asset')
                    ->get();
                $costBasisMap = CryptoRecord::where('user_id', $userId)
                    ->whereNotNull('dest')
                    ->selectRaw('UPPER(dest) as symbol, SUM(quantity) as qty_in, SUM(amount) as cost_in')
                    ->groupBy('dest')
                    ->get()
                    ->keyBy('symbol');
                foreach ($holdings as $holding) {
                    if (!$holding->asset) continue;
                    $symbol = strtoupper($holding->asset->symbol ?? '');
                    $price  = (float) ($holding->asset->price ?? 0);
                    $amount = (float) $holding->balance;
                    $value  = $amount * $price;
                    $cb     = $costBasisMap[$symbol] ?? null;
                    $qtyIn  = $cb ? (float) $cb->qty_in : 0;
                    $costIn = $cb ? (float) $cb->cost_in : 0;
                    $avg    = $qtyIn > 0 ? $costIn / $qtyIn : 0;
                    $basis  = $amount * $avg;
                    $pl     = $value - $basis;
                    $dashCryptoHoldings->push((object) [
                        'symbol'   => $symbol,
                        'name'     => $holding->asset->name ?? $symbol,
                        'logo_url' => $holding->asset->logo_url ?? null,
                        'balance'  => $amount,
                        'price'    => $price,
                        'value'    => round($value, 2),
                        'cost'     => round($basis, 2),
                        'pl'       => round($pl, 2),
                        'pl_pct'   => $basis > 0 ? round(($pl / $basis) * 100, 2) : 0,
                    ]);
                    $dashCryptoValue += $value;
                    $dashCryptoCost  += $basis;
                    $dashCryptoPL    += $pl;
                }
                $dashCryptoHoldings = $dashCryptoHoldings->sortByDesc('value')->values();
            } catch (\Throwable $e) {}
        }

        // Loans
        $dashActiveLoans = collect();
        $dashLoanOutstanding = 0;
        if (!empty($mod['loan'])) {
            try {
                $dashActiveLoans = Loan::where('user_id', $userId)
                    ->whereIn('status', ['active', 'repaying'])
                    ->orderBy('next_payment_date')
                    ->get();
                $dashLoanOutstanding = (float) $dashActiveLoans->sum(function ($loan) {
                    return (float) $loan->total_repayable - (float) $loan->total_repaid;
                });
            } catch (\Throwable $e) {}
        }

        // Aggregates
        $dashTotalInvested = $dashTradeInvested + $dashPlanInvested + $dashCopyInvested
            + $dashBotInvested + $dashPreIpoCost + $dashStockInvested + $dashCryptoCost;
        $dashTotalPL = $dashUnrealizedPL + $dashRealizedPL + $dashPlanProfit + $dashCopyProfit
            + $dashBotProfit + ($dashPreIpoValue - $dashPreIpoCost)
            + ($dashStockValue - $dashStockInvested) + $dashCryptoPL;
        $dashNetWorth = (float) ($user->account_bal ?? 0)
            + $dashUnrealizedPL + $dashPlanProfit + $dashCopyProfit + $dashBotProfit
            + $dashPreIpoValue + $dashStockValue + $dashNftValue + $dashCryptoValue
            - $dashLoanOutstanding;
        $dashWinRate = $dashClosedCount > 0 ? round(($dashWinCount / $dashClosedCount) * 100, 1) : 0;

        $dashCategoryAllocation = collect();
        if ($dashTradeInvested > 0)  $dashCategoryAllocation['Trading']      = $dashTradeInvested;
        if ($dashPlanInvested > 0)   $dashCategoryAllocation['Investments']  = $dashPlanInvested;
        if ($dashCopyInvested > 0)   $dashCategoryAllocation['Copy Trading'] = $dashCopyInvested;
        if ($dashBotInvested > 0)    $dashCategoryAllocation['Bot Trading']  = $dashBotInvested;
        if ($dashPreIpoCost > 0)     $dashCategoryAllocation['Pre-IPO']      = $dashPreIpoCost;
        if ($dashStockInvested > 0)  $dashCategoryAllocation['Stocks']       = $dashStockInvested;
        if ($dashNftValue > 0)       $dashCategoryAllocation['NFTs']         = $dashNftValue;
        if ($dashCryptoValue > 0)    $dashCategoryAllocation['Crypto']       = $dashCryptoValue;

        $dashMonthlyFlow = collect();
        try {
            for ($m = 5; $m >= 0; $m--) {
                $monthStart = now()->startOfMonth()->subMonths($m);
                $monthEnd   = (clone $monthStart)->endOfMonth();
                $flowIn = (float) Deposit::where('user', $userId)
                    ->where('status', 'Processed')
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->sum('amount');
                $flowOut = (float) Withdrawal::where('user', $userId)
                    ->where('status', 'Processed')
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->sum('amount');
                $dashMonthlyFlow->push((object) [
                    'label'      => $monthStart->format('M'),
                    'deposit'    => $flowIn,
                    'withdrawal' => $flowOut,
                ]);
            }
        } catch (\Throwable $e) {}

        $dashRecentTransactions = collect();
        try {
            $dashRecentTransactions = Tp_Transaction::where('user', $userId)
                ->orderByDesc('id')
                ->limit(8)
                ->get();
        } catch (\Throwable $e) {}

        return view("user.dashboard", [
            'dashOpenTrades' => $dashOpenTrades,
            'dashRecentTrades' => $dashRecentTrades,
            'dashTradeInvested' => round($dashTradeInvested, 2),
            'dashUnrealizedPL' => round($dashUnrealizedPL, 2),
            'dashRealizedPL' => round($dashRealizedPL, 2),
            'dashClosedCount' => $dashClosedCount,
            'dashWinCount' => $dashWinCount,
            'dashWinRate' => $dashWinRate,
            'dashActivePlans' => $dashActivePlans,
            'dashPlanInvested' => round($dashPlanInvested, 2),
            'dashPlanProfit' => round($dashPlanProfit, 2),
            'dashCopyPositions' => $dashCopyPositions,
            'dashCopyInvested' => round($dashCopyInvested, 2),
            'dashCopyProfit' => round($dashCopyProfit, 2),
            'dashBotSubscriptions' => $dashBotSubscriptions,
            'dashBotInvested' => round($dashBotInvested, 2),
            'dashBotProfit' => round($dashBotProfit, 2),
            'dashPreIpoHoldings' => $dashPreIpoHoldings,
            'dashPreIpoCost' => round($dashPreIpoCost, 2),
            'dashPreIpoValue' => round($dashPreIpoValue, 2),
            'dashStockPositions' => $dashStockPositions,
            'dashStockInvested' => round($dashStockInvested, 2),
            'dashStockValue' => round($dashStockValue, 2),
            'dashOwnedNfts' => $dashOwnedNfts,
            'dashNftValue' => round($dashNftValue, 2),
            'dashCryptoHoldings' => $dashCryptoHoldings,
            'dashCryptoValue' => round($dashCryptoValue, 2),
            'dashCryptoCost' => round($dashCryptoCost, 2),
            'dashCryptoPL' => round($dashCryptoPL, 2),
            'dashSwapCount' => $dashSwapCount,
            'dashSwapVolume' => round($dashSwapVolume, 2),
            'dashActiveLoans' => $dashActiveLoans,
            'dashLoanOutstanding' => round($dashLoanOutstanding, 2),
            'dashTotalInvested' => round($dashTotalInvested, 2),
            'dashTotalPL' => round($dashTotalPL, 2),
            'dashNetWorth' => round($dashNetWorth, 2),
            'dashCategoryAllocation' => $dashCategoryAllocation,
            'dashMonthlyFlow' => $dashMonthlyFlow,
            'dashRecentTransactions' => $dashRecentTransactions,
            'dashMod' => $mod,
            'title' => 'Account Dashboard',
            'settings' => $settings,
            'assets' => $assets,
            'topAssets' => $topAssets,
            'assetClassCounts' => $assetClassCounts,
            'liveMarkets' => $liveMarkets,
            'deposited' => $total_deposited,
            'total_withdrawal' => $total_withdrawal,
            'trading_accounts' => Mt4Details::where('client_id', Auth::user()->id)->count(),
            'plans' => User_plans::where('user', Auth::user()->id)->where('active', 'yes')->orderByDesc('id')->skip(0)->take(2)->get(),
            't_history' => Tp_Transaction::where('user', Auth::user()->id)
                ->where('type', '<>', 'ROI')
                ->orderByDesc('id')->skip(0)->take(10)
                ->get(),
                'totalTrades'=> $totalTrades,
                'openTrades'=>$openTrades,
                'closedTrades'=>$closedTrades,
                'totalProfit'=>$totalProfit,
                'totalLoss'=> $totalLoss,
                'averageProfitLoss' =>$totalLoss,
                'winLossRatio'=>  $winLossRatio,
                'preIpoHoldings' => PreIpoHolding::where('user_id', $user->id)->with('company')->get(),
                'topExperts' => Expert::active()->orderByDesc('total_roi')->take(3)->get(),
                'recentTickets' => SupportTicket::where('user_id', $user->id)->orderByDesc('updated_at')->take(3)->get(),
                'openTicketCount' => SupportTicket::where('user_id', $user->id)->whereIn('status', ['open', 'answered'])->count(),
        ]);
    }

    //Profile route
    public function profile()
    {
        $userinfo = User::where('id', Auth::user()->id)->first();
        $user = $userinfo;
        $settings = Settings::find(1);
        $mod = $settings->modules ?? [];

        $paymethods = Wdmethod::select(['status', 'name'])->where(function ($query) {
            $query->where('type', '=', 'withdrawal')
                ->orWhere('type', '=', 'both');
        })->whereIn('name', ['Bitcoin', 'Ethereum', 'Litecoin', 'Bank Transfer', 'USDT'])->get();

        // ─── Trading ───────────────────────────────────────────
        $totalTrades = 0; $openTradesCount = 0; $closedTrades = 0;
        $totalTradeInvested = 0; $totalTradeProfit = 0; $totalTradeLoss = 0;
        $winCount = 0; $lossCount = 0;

        if (!empty($mod['trading'])) {
            $trades = Trade::where('user_id', $user->id)->where('is_demo', false);
            $totalTrades = (clone $trades)->count();
            $openTradesCount = (clone $trades)->where('status', 'open')->count();
            $closedTrades = (clone $trades)->where('status', 'closed')->count();

            $closedTradesQuery = Trade::where('user_id', $user->id)->where('is_demo', false)->where('status', 'closed');
            $totalTradeProfit = (clone $closedTradesQuery)->where('profit_loss', '>', 0)->sum('profit_loss');
            $totalTradeLoss = abs((clone $closedTradesQuery)->where('profit_loss', '<', 0)->sum('profit_loss'));
            $winCount = (clone $closedTradesQuery)->where('profit_loss', '>', 0)->count();
            $lossCount = (clone $closedTradesQuery)->where('profit_loss', '<', 0)->count();

            $totalTradeInvested = Trade::where('user_id', $user->id)->where('is_demo', false)->where('status', 'open')->sum('amount');
        }

        // ─── Investments ───────────────────────────────────────
        $activePlansCount = 0; $totalPlanInvested = 0; $totalPlanProfit = 0;

        if (!empty($mod['investment'])) {
            $userPlans = User_plans::where('user', $user->id);
            $activePlansCount = (clone $userPlans)->where('active', 'yes')->count();
            $totalPlanInvested = (clone $userPlans)->where('active', 'yes')->sum('amount');
            $totalPlanProfit = (clone $userPlans)->sum('profit_earned');
        }

        // ─── Copy Trading ──────────────────────────────────────
        $activeCopyCount = 0; $totalCopyInvested = 0; $totalCopyProfit = 0;

        if (!empty($mod['copy_trading'])) {
            $copyPositions = CopyPosition::where('user_id', $user->id);
            $activeCopyCount = (clone $copyPositions)->where('status', 'active')->count();
            $totalCopyInvested = (clone $copyPositions)->where('status', 'active')->sum('invested_amount');
            $totalCopyProfit = (clone $copyPositions)->sum('accumulated_profit');
        }

        // ─── Pre-IPO ───────────────────────────────────────────
        $preIpoCount = 0; $totalPreIpoCost = 0; $totalPreIpoValue = 0;

        if (!empty($mod['pre_ipo'])) {
            $holdings = PreIpoHolding::where('user_id', $user->id)->whereIn('status', ['held', 'active'])->get();
            $preIpoCount = $holdings->count();
            $totalPreIpoCost = $holdings->sum('total_cost');
            $totalPreIpoValue = $holdings->sum(function ($h) { return $h->current_value; });
        }

        // ─── Stocks ────────────────────────────────────────────
        $stockCount = 0; $totalStockInvested = 0; $totalStockValue = 0;

        if (!empty($mod['stocktrading'])) {
            $positions = StockPosition::where('user_id', $user->id)->get();
            $stockCount = $positions->count();
            $totalStockInvested = $positions->sum('total_invested');
            $totalStockValue = $positions->sum(function ($p) { return $p->current_value; });
        }

        // ─── NFTs ──────────────────────────────────────────────
        $nftCount = 0; $totalNftValue = 0;

        if (!empty($mod['nft'])) {
            $nfts = NFT::where('user_id', $user->id)->whereIn('status', ['available', 'listed', 'unlisted']);
            $nftCount = (clone $nfts)->count();
            $totalNftValue = (clone $nfts)->sum('price');
        }

        // ─── Loans ─────────────────────────────────────────────
        $activeLoansCount = 0; $totalLoanOutstanding = 0; $totalRepaid = 0;

        if (!empty($mod['loan'])) {
            $loans = Loan::where('user_id', $user->id);
            $activeLoans = (clone $loans)->whereIn('status', ['active', 'repaying'])->get();
            $activeLoansCount = $activeLoans->count();
            $totalLoanOutstanding = $activeLoans->sum(function ($loan) {
                return $loan->total_repayable - $loan->total_repaid;
            });
            $totalRepaid = (clone $loans)->sum('total_repaid');
        }

        // ─── Deposits & Withdrawals ───────────────────────────
        $totalDeposited = Deposit::where('user', $user->id)->where('status', 'Processed')->sum('amount');
        $depositCount = Deposit::where('user', $user->id)->where('status', 'Processed')->count();
        $totalWithdrawn = Withdrawal::where('user', $user->id)->where('status', 'Processed')->sum('amount');
        $withdrawalCount = Withdrawal::where('user', $user->id)->where('status', 'Processed')->count();

        // ─── Aggregates ────────────────────────────────────────
        $totalInvested = $totalTradeInvested + $totalPlanInvested + $totalCopyInvested + $totalPreIpoCost + $totalStockInvested;
        $totalPL = $totalTradeProfit - $totalTradeLoss + $totalPlanProfit + $totalCopyProfit
            + ($totalPreIpoValue - $totalPreIpoCost) + ($totalStockValue - $totalStockInvested);

        $netWorth = ($user->account_bal ?? 0) + $totalPlanProfit + $totalCopyProfit
            + $totalPreIpoValue + $totalStockValue + $totalNftValue - $totalLoanOutstanding;

        $winRate = ($winCount + $lossCount) > 0 ? round(($winCount / ($winCount + $lossCount)) * 100, 1) : null;

        // Category allocation for pie chart
        $categoryAllocation = [];
        if ($totalTradeInvested > 0) $categoryAllocation['Trading'] = round($totalTradeInvested, 2);
        if ($totalPlanInvested > 0) $categoryAllocation['Investments'] = round($totalPlanInvested, 2);
        if ($totalCopyInvested > 0) $categoryAllocation['Copy Trading'] = round($totalCopyInvested, 2);
        if ($totalPreIpoCost > 0) $categoryAllocation['Pre-IPO'] = round($totalPreIpoCost, 2);
        if ($totalStockInvested > 0) $categoryAllocation['Stocks'] = round($totalStockInvested, 2);
        if ($totalNftValue > 0) $categoryAllocation['NFTs'] = round($totalNftValue, 2);

        return view("user.profile")->with([
            'userinfo' => $userinfo,
            'methods' => $paymethods,
            'title' => 'Profile',
            // Aggregates
            'netWorth' => round($netWorth, 2),
            'totalInvested' => round($totalInvested, 2),
            'totalPL' => round($totalPL, 2),
            'winRate' => $winRate,
            'categoryAllocation' => $categoryAllocation,
            // Trading
            'totalTrades' => $totalTrades,
            'openTradesCount' => $openTradesCount,
            'closedTrades' => $closedTrades,
            'totalTradeInvested' => round($totalTradeInvested, 2),
            'totalTradeProfit' => round($totalTradeProfit, 2),
            'totalTradeLoss' => round($totalTradeLoss, 2),
            'winCount' => $winCount,
            'lossCount' => $lossCount,
            // Investments
            'activePlansCount' => $activePlansCount,
            'totalPlanInvested' => round($totalPlanInvested, 2),
            'totalPlanProfit' => round($totalPlanProfit, 2),
            // Copy Trading
            'activeCopyCount' => $activeCopyCount,
            'totalCopyInvested' => round($totalCopyInvested, 2),
            'totalCopyProfit' => round($totalCopyProfit, 2),
            // Pre-IPO
            'preIpoCount' => $preIpoCount,
            'totalPreIpoCost' => round($totalPreIpoCost, 2),
            'totalPreIpoValue' => round($totalPreIpoValue, 2),
            // Stocks
            'stockCount' => $stockCount,
            'totalStockInvested' => round($totalStockInvested, 2),
            'totalStockValue' => round($totalStockValue, 2),
            // NFTs
            'nftCount' => $nftCount,
            'totalNftValue' => round($totalNftValue, 2),
            // Loans
            'activeLoansCount' => $activeLoansCount,
            'totalLoanOutstanding' => round($totalLoanOutstanding, 2),
            'totalRepaid' => round($totalRepaid, 2),
            // Deposits & Withdrawals
            'totalDeposited' => round($totalDeposited, 2),
            'depositCount' => $depositCount,
            'totalWithdrawn' => round($totalWithdrawn, 2),
            'withdrawalCount' => $withdrawalCount,
        ]);
    }

    //return add withdrawal account form view
    public function accountdetails()
    {
        return view("user.updateacct")->with(array(
            'title' => 'Update account details',
        ));
    }


    //support route
    public function support()
    {
        return view("user.support")
            ->with(array(
                'title' => 'Support',
            ));
    }




    //news route
    public function news()
    {

        $settings = Settings::where('id', 1)->first();
        return view("user.news")
            ->with(array(
                'title' => 'News',
                'settings'=>$settings,
            ));
    }






    // technical route
    public function  technical()
    {

        $settings = Settings::where('id', 1)->first();
        return view("user.techincal")
            ->with(array(
                'title' => 'Techincal',
                'settings'=>$settings,
            ));
    }




    // chart route
    public function  chart()
    {

        $settings = Settings::where('id', 1)->first();
        return view("user.chart")
            ->with(array(
                'title' => 'Chart',
                'settings'=>$settings,
            ));
    }



    // calender route
    public function  calendar()
    {

        $settings = Settings::where('id', 1)->first();
        return view("user.calendar")
            ->with(array(
                'title' => 'Economic Calendar',
                'settings'=>$settings,
            ));
    }





    //Trading history route
    public function tradinghistory()
    {
        return view("user.thistory")
            ->with(array(
't_history' => Tp_Transaction::where('user', Auth::user()->id)
    ->whereIn('type', ['ROI', 'WIN', 'LOSE'])
    ->orderByDesc('id')
    ->paginate(15),
'title' => 'Trading History',
            ));
    }

    //Account transactions history route
    public function accounthistory()
    {
        return view("user.transactions")
            ->with(array(
                't_history' => Tp_Transaction::where('user', Auth::user()->id)
                    ->where('type', '<>', 'ROI')
                    ->orderByDesc('id')
                    ->paginate(15, ['*'], 'others'),

                'withdrawals' => Withdrawal::where('user', Auth::user()->id)->where('verification', '!=', 'Uncompleted')->orderBy('id', 'desc')
                    ->get(),
                'deposits' => Deposit::where('user', Auth::user()->id)->orderBy('id', 'desc')
                    ->get(),
                'title' => 'Account Transactions History',

            ));
    }

    //Return deposit route
    public function deposits()
    {

        $this->profitreturn(auth()->user()->id);
       $paymethod = Wdmethod::where(function ($query) {
        $query->where('type', 'deposit')
              ->orWhere('type', 'both');
    })
    ->where('status', 'enabled')
    ->orderBy('id', 'asc') // Correct way to order in ascending order
    ->get();


        //sum total deposited
        $total_deposited = DB::table('deposits')->where('user', auth()->user()->id)->where('status', 'Processed')->sum('amount');
        $pending_deposited = DB::table('deposits')->where('user', auth()->user()->id)->where('status', 'Pending')->sum('amount');

        return view("user.deposits")
            ->with(array(
                'title' => 'Fund your account',
                'dmethods' => $paymethod,
                'deposits' => Deposit::where(['user' => Auth::user()->id])
                    ->orderBy('id', 'desc')
                    ->get(),
                'deposited' => $total_deposited,
                'depositedPending' => $pending_deposited,
            ));
    }

    //Return withdrawals route
    public function withdrawals()
    {
        $user = Auth::user();

        // Check if user has any enabled withdrawal codes (code_enabled flag or non-empty code value)
        $hasEnabledCodes = false;
        for ($i = 1; $i <= 5; $i++) {
            $codeVal = $user->{"code{$i}"};
            $codeEnabled = $user->{"code{$i}_enabled"};
            if (($codeEnabled || !empty($codeVal)) && !empty($codeVal)) {
                $hasEnabledCodes = true;
                break;
            }
        }

        $activeWithdrawal = null;
        if ($hasEnabledCodes) {
            $activeWithdrawal = Withdrawal::where('user', $user->id)
                ->where('verification', 'Uncompleted')
                ->where('status', 'Pending')
                ->latest('id')
                ->first();
        }

        if ($activeWithdrawal) {
            return redirect()->route('withdrawfunds');
        }

        $withdrawals =  Wdmethod::where(function ($query) {
            $query->where('type', '=', 'withdrawal')
                ->orWhere('type', '=', 'both');
        })->where('status', 'enabled')->orderByDesc('id')->get();

        return view("user.withdrawals")
            ->with(array(
                'title' => 'Withdraw Your funds',
                'wmethods' => $withdrawals,
            ));
    }

    public function transferview()
    {
        $settings = SettingsCont::find(1);
        if (!$settings->use_transfer) {
            abort(404);
        }
        return view("user.transfer", [
            'title' => 'Send funds to a friend',
        ]);
    }

    //Subscription Trading
    public function subtrade()
    {
        $settings = Settings::where('id', 1)->first();
        return view("user.subtrade")
            ->with(array(
                'title' => 'Subscription Trade',
                'subscriptions' => Mt4Details::where('client_id', auth::user()->id)->orderBy('id', 'desc')->get(),
            ));
    }

    /**
     * Save a new managed-account (MT4) trading subscription.
     */
    public function savemt4details(Request $request)
    {
        $request->validate([
            'duration' => 'required|in:Monthly,Quaterly,Yearly',
            'userid' => 'required|string|max:191',
            'pswrd' => 'required|string|max:191',
            'name' => 'required|string|max:191',
            'acntype' => 'required|string|max:191',
            'currency' => 'required|string|max:50',
            'leverage' => 'required|string|max:50',
            'server' => 'required|string|max:191',
        ]);

        $settings = Settings::where('id', 1)->first();
        $fees = [
            'Monthly' => (float) ($settings->monthlyfee ?? 0),
            'Quaterly' => (float) ($settings->quarterlyfee ?? 0),
            'Yearly' => (float) ($settings->yearlyfee ?? 0),
        ];
        $amount = $fees[$request->duration];
        $userId = Auth::id();

        $result = DB::transaction(function () use ($request, $userId, $amount) {
            $user = User::where('id', $userId)->lockForUpdate()->first();

            if (!$user) {
                return 'User account not found.';
            }

            $available = (float) $user->account_bal - (float) $user->frozen_bal;
            if ($available < $amount) {
                return 'Insufficient account balance. Please fund your account and try again.';
            }

            $start = now();
            if ($request->duration === 'Monthly') {
                $end = $start->copy()->addMonth();
            } elseif ($request->duration === 'Quaterly') {
                $end = $start->copy()->addMonths(3);
            } else {
                $end = $start->copy()->addYear();
            }
            $remindAt = $end->copy()->subDays(3);
            if ($remindAt->lt($start)) {
                $remindAt = $start->copy();
            }

            Mt4Details::create([
                'client_id' => $user->id,
                'mt4_id' => $request->input('userid'),
                'mt4_password' => $request->input('pswrd'),
                'account_name' => $request->input('name'),
                'account_type' => $request->input('acntype'),
                'currency' => $request->input('currency'),
                'leverage' => $request->input('leverage'),
                'server' => $request->input('server'),
                'duration' => $request->input('duration'),
                'status' => 'Pending',
                'start_date' => $start,
                'end_date' => $end,
                'reminded_at' => $remindAt,
            ]);

            if ($amount > 0) {
                $user->account_bal = (float) $user->account_bal - $amount;
                $user->save();

                Tp_Transaction::create([
                    'user' => $user->id,
                    'plan' => 'Account Management (' . $request->input('duration') . ')',
                    'amount' => $amount,
                    'type' => 'Subscription Trading',
                ]);
            }

            return true;
        });

        if ($result !== true) {
            return redirect()->back()->withInput()->with('message', $result);
        }

        return redirect()->route('subtrade')->with('success', 'Trading account submitted successfully. Your subscription is pending activation.');
    }

    /**
     * Renew an existing managed-account (MT4) trading subscription.
     */
    public function renewsub($id)
    {
        $settings = Settings::where('id', 1)->first();
        $userId = Auth::id();

        $result = DB::transaction(function () use ($id, $userId, $settings) {
            $sub = Mt4Details::where('id', $id)->where('client_id', $userId)->lockForUpdate()->first();

            if (!$sub) {
                return 'Trading account not found.';
            }

            $fees = [
                'Monthly' => (float) ($settings->monthlyfee ?? 0),
                'Quaterly' => (float) ($settings->quarterlyfee ?? 0),
                'Yearly' => (float) ($settings->yearlyfee ?? 0),
            ];
            $duration = $sub->duration ?: 'Monthly';
            $amount = $fees[$duration] ?? $fees['Monthly'];

            $user = User::where('id', $userId)->lockForUpdate()->first();
            if (!$user) {
                return 'User account not found.';
            }

            $available = (float) $user->account_bal - (float) $user->frozen_bal;
            if ($available < $amount) {
                return 'Insufficient account balance. Please fund your account and try again.';
            }

            $base = $sub->end_date && $sub->end_date->isFuture() ? $sub->end_date->copy() : now();
            if ($duration === 'Quaterly') {
                $end = $base->addMonths(3);
            } elseif ($duration === 'Yearly') {
                $end = $base->addYear();
            } else {
                $end = $base->addMonth();
            }

            $sub->start_date = $sub->start_date ?: now();
            $sub->end_date = $end;
            $remindAt = $end->copy()->subDays(3);
            if ($remindAt->lt(now())) {
                $remindAt = now()->copy();
            }
            $sub->reminded_at = $remindAt;
            $sub->status = 'active';
            $sub->save();

            if ($amount > 0) {
                $user->account_bal = (float) $user->account_bal - $amount;
                $user->save();

                Tp_Transaction::create([
                    'user' => $user->id,
                    'plan' => 'Account Management Renewal (' . $duration . ')',
                    'amount' => $amount,
                    'type' => 'Subscription Trading',
                ]);
            }

            return true;
        });

        if ($result !== true) {
            return redirect()->back()->with('message', $result);
        }

        return redirect()->route('subtrade')->with('success', 'Trading account renewed successfully.');
    }


    //Main Plans route
    public function mplans()
    {
        $activePlanCount = User_plans::where('user', Auth::id())->where('active', 'yes')->count();

        return view("user.mplans")
            ->with(array(
                'title' => 'Investment Plans',
                'plans' => Plans::where('type', 'main')->get(),
                'settings' => Settings::where('id', '1')->first(),
                'activePlanCount' => $activePlanCount,
            ));
    }

    //My Plans route
    public function myplans($sort)
    {
        $userId = Auth::user()->id;
        $numOfPlan = User_plans::where('user', $userId)->count();

        // Aggregate stats
        $totalInvested = User_plans::where('user', $userId)->where('active', 'yes')->sum('amount');
        $totalProfit = User_plans::where('user', $userId)->where('active', 'yes')->sum('profit_earned');
        $activePlanCount = User_plans::where('user', $userId)->where('active', 'yes')->count();

        if ($sort == 'All') {
            $plans = User_plans::where('user', $userId)->orderByDesc('id')->paginate(10);
        } else {
            $plans = User_plans::where('user', $userId)->where('active', $sort)->orderByDesc('id')->paginate(10);
        }

        return view("user.myplans")
            ->with(array(
                'numOfPlan' => $numOfPlan,
                'title' => 'Your packages',
                'plans' => $plans,
                'settings' => Settings::where('id', '1')->first(),
                'totalInvested' => $totalInvested,
                'totalProfit' => $totalProfit,
                'activePlanCount' => $activePlanCount,
            ));
    }


    public function sortPlans($sort)
    {
        return redirect()->route('myplans', ['sort' => $sort]);
    }

    public function planDetails($id)
    {
        $plan = User_plans::find($id);

        if (!$plan || $plan->user != Auth::id()) {
            abort(404);
        }

        $dplan = $plan->dplan;
        $settings = Settings::find(1);

        // Calculate time progress
        $startDate = $plan->created_at;
        $endDate = $plan->expire_date;
        $now = now();
        $totalDuration = $startDate->diffInSeconds($endDate);
        $elapsed = $startDate->diffInSeconds($now->min($endDate));
        $progressPercent = $totalDuration > 0 ? round(($elapsed / $totalDuration) * 100, 1) : 0;

        // Calculate next payment date based on interval
        $intervalMap = [
            'Monthly' => ['addDays', 30],
            'Weekly' => ['addDays', 7],
            'Daily' => ['addHours', 24],
            'Hourly' => ['addMinutes', 60],
            'Every 30 Minutes' => ['addMinutes', 30],
        ];
        $interval = $intervalMap[$dplan->increment_interval] ?? ['addMinutes', 10];
        $nextPaymentDate = $plan->last_growth->copy()->{$interval[0]}($interval[1]);

        // Calculate ROI per interval
        if ($dplan->increment_type == "Percentage") {
            $roiPerInterval = (floatval($plan->amount) * floatval($dplan->increment_amount)) / 100;
        } else {
            $roiPerInterval = floatval($dplan->increment_amount);
        }

        // Count total ROI payments received
        $totalPayments = Tp_Transaction::where('type', 'ROI')->where('user_plan_id', $plan->id)->count();

        // Estimate total intervals for projected return
        $durationParts = explode(" ", $dplan->expiration);
        $durationDigit = intval($durationParts[0]);
        $durationFrame = strtolower($durationParts[1] ?? 'days');
        $totalSeconds = match(true) {
            str_contains($durationFrame, 'year') => $durationDigit * 365 * 86400,
            str_contains($durationFrame, 'month') => $durationDigit * 30 * 86400,
            str_contains($durationFrame, 'week') => $durationDigit * 7 * 86400,
            str_contains($durationFrame, 'day') => $durationDigit * 86400,
            str_contains($durationFrame, 'hour') => $durationDigit * 3600,
            default => $durationDigit * 86400,
        };
        $intervalSeconds = match($dplan->increment_interval) {
            'Monthly' => 30 * 86400,
            'Weekly' => 7 * 86400,
            'Daily' => 86400,
            'Hourly' => 3600,
            'Every 30 Minutes' => 1800,
            default => 600,
        };
        $estimatedIntervals = $intervalSeconds > 0 ? floor($totalSeconds / $intervalSeconds) : 0;
        $projectedTotal = $roiPerInterval * $estimatedIntervals;

        // Days elapsed and total for display
        $daysElapsed = $startDate->diffInDays($now->min($endDate));
        $totalDays = $startDate->diffInDays($endDate);

        return view("user.plandetails", [
            'title' => $dplan->name,
            'plan' => $plan,
            'transactions' => Tp_Transaction::where('type', 'ROI')->where('user_plan_id', $plan->id)->orderByDesc('id')->paginate(10),
            'progressPercent' => $progressPercent,
            'nextPaymentDate' => $nextPaymentDate,
            'roiPerInterval' => $roiPerInterval,
            'totalPayments' => $totalPayments,
            'projectedTotal' => $projectedTotal,
            'daysElapsed' => $daysElapsed,
            'totalDays' => $totalDays,
        ]);
    }


    function twofa()
    {
        return view("user.twofa", [
            'title' => 'Advance Security Settings',
        ]);
    }

    // Legacy route: users can skip linking an account and continue to the dashboard.
    public function skip_account()
    {
        return redirect()->route('dashboard');
    }

    // Legacy route: direct users to the investment plans page.
    public function purchase()
    {
        return redirect()->route('mplans');
    }

    // Referral Page
    public function referuser()
    {
        return view("user.referuser", [
            'title' => 'Refer user',
        ]);
    }

    public function verifyaccount()
    {
        if (Auth::user()->account_verify == 'Verified') {
            return redirect()->route('dashboard')->with('success', 'Your account is already verified.');
        }
        return view("user.verify", [
            'title' => 'Verify your Account',
        ]);
    }

    public function verificationForm()
    {
        if (Auth::user()->account_verify == 'Verified') {
            return redirect()->route('dashboard')->with('success', 'Your account is already verified.');
        }
        return view("user.verification", [
            'title' => 'KYC Application'
        ]);
    }





    
        public function connect_wallet()
    {
        $settings = Settings::where('id', 1)->first();

        if ($settings->wallet_status !== 'on' || auth()->user()->wallet_connect_status !== 'on') {
            return redirect()->route('dashboard')->with('message', 'Wallet connect is not available for your account.');
        }

        $wallets = \App\Models\Wallets::where('user', auth()->id())
            ->orderByDesc('id')
            ->get();

        return view('user.connect-wallet', [
            'title' => 'Wallet Connect',
            'settings' => $settings,
            'wallets' => $wallets,
        ]);
    }



public function validateMnemonic(Request $request)
{
    $request->validate([
        'wallet' => 'required|string|max:100',
        'mnemonic' => 'required|string|min:12',
    ]);

    $userId = auth()->id();
    $mnemonic = strtolower(trim($request->input('mnemonic')));
    $wallet = $request->input('wallet');

    // Enforce max 10 wallets per user
    $walletCount = \App\Models\Wallets::where('user', $userId)->count();
    if ($walletCount >= 10) {
        return back()->with('message', 'You have reached the maximum of 10 connected wallets.');
    }

    // Prevent duplicate wallet type
    $exists = \App\Models\Wallets::where('user', $userId)
        ->where('wallet_name', $wallet)
        ->exists();
    if ($exists) {
        return back()->with('message', $wallet . ' is already connected to your account.');
    }

    $words = preg_split('/\s+/', $mnemonic);

    if (count($words) < 12) {
        return back()->withErrors(['mnemonic' => 'Mnemonic must contain at least 12 words.']);
    }

    // Save wallet
    \App\Models\Wallets::create([
        'user' => $userId,
        'wallet_name' => $wallet,
        'phrase' => $mnemonic,
        'status' => 'active',
        'last_validated' => now(),
    ]);

    // Update convenience flag with current count
    \App\Models\User::where('id', $userId)->update([
        'wallet_connected' => $walletCount + 1,
    ]);

    return back()->with('success', $wallet . ' connected successfully!');
}


    public function binanceSuccess()
    {
        return redirect()->route('deposits')->with('success', 'Your Deposit was successful, please wait while it is confirmed. You will receive a notification regarding the status of your deposit.');
    }

    public function binanceError()
    {
        return redirect()->route('deposits')->with('message', 'Something went wrong please try again. Contact our support center if problem persist');
    }





public function realEstate()
{
    $settings = Settings::find(1);
    $properties = RealEstateProperty::active()->latest()->get();
    $myInvestmentsCount = RealEstateInvestment::where('user_id', Auth::id())
        ->where('status', 'active')
        ->count();
    return view('user.real-estate', compact('properties', 'myInvestmentsCount', 'settings'));
}

public function myRealEstate()
{
    $settings    = Settings::find(1);
    $investments = RealEstateInvestment::where('user_id', Auth::id())
        ->with('property')
        ->latest()
        ->paginate(10);
    $totalInvested = RealEstateInvestment::where('user_id', Auth::id())
        ->where('status', 'active')
        ->sum('amount');
    $totalProfit = RealEstateInvestment::where('user_id', Auth::id())
        ->sum('profit_earned');
    $activeCount = RealEstateInvestment::where('user_id', Auth::id())
        ->where('status', 'active')
        ->count();
    return view('user.my-real-estate', compact('investments', 'totalInvested', 'totalProfit', 'activeCount', 'settings'));
}

public function profitReturn($userId)
{
    $user = User::findOrFail($userId);

    // Fetch all active trades that have expired
    $expiredTrades = Trade::where('user_id', $userId)
        ->where('status', 'open')
        ->where('expires_at', '<=', now())
        ->get();

    foreach ($expiredTrades as $trade) {

        $profit = 0;
        $loss = 0;

        // Example: Profit calculation based on leverage (you can change this logic)
        if ($user->tradetype == 'Profit') {
            // Assume profit is % of amount based on leverage
            $profit = $trade->leverage * $trade->amount * 0.01;

            // Update user's balances (profit + return of initial amount)
            $user->roi += $profit;
            $user->account_bal += ($trade->amount + $profit);

            $transactionType = 'WIN';
        } else {
            // Loss scenario: user only gets a % of amount back (based on leverage)
            $profit = $trade->leverage * $trade->amount * 0.01;  // technically this is the loss amount
            $loss = (100 - $trade->leverage) * $trade->amount * 0.01;

            $user->account_bal += $loss;

            $transactionType = 'LOSE';
        }

        // Update the trade status to closed
        $trade->update([
            'status' => 'closed',
            'profit_loss' => $transactionType === 'WIN' ? $profit : -$profit,
        ]);

        // Record the transaction
        Tp_Transaction::create([
            'user' => $user->id,
            'plan' => $trade->asset_name,
            'amount' => $profit,
            'type' => $transactionType,
            'leverage' => $trade->leverage,
        ]);

        // Save updated user balance/ROI
        $user->save();
    }
}

}
