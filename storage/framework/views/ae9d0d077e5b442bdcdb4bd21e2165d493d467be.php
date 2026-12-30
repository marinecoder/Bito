<?php $__env->startSection('title', $title ?? 'Account Dashboard'); ?>
<?php $__env->startSection('content'); ?>

<?php
    $u = Auth::user();
    $settings = $settings ?? \App\Models\Settings::find(1);
    $mod = $dashMod ?? ($mod ?? []);

    // Safe defaults so the dashboard can render even with partial data
    $bal               = (float) ($u->account_bal ?? 0);
    $bonus             = (float) ($u->bonus ?? 0);
    $deposited         = (float) ($deposited ?? 0);
    $total_withdrawal  = (float) ($total_withdrawal ?? 0);
    $dashOpenTrades        = $dashOpenTrades ?? collect();
    $dashRecentTrades      = $dashRecentTrades ?? collect();
    $dashTradeInvested     = (float) ($dashTradeInvested ?? 0);
    $dashUnrealizedPL      = (float) ($dashUnrealizedPL ?? 0);
    $dashRealizedPL        = (float) ($dashRealizedPL ?? 0);
    $dashClosedCount       = (int) ($dashClosedCount ?? 0);
    $dashWinCount          = (int) ($dashWinCount ?? 0);
    $dashWinRate           = (float) ($dashWinRate ?? 0);
    $dashActivePlans       = $dashActivePlans ?? collect();
    $dashPlanInvested      = (float) ($dashPlanInvested ?? 0);
    $dashPlanProfit        = (float) ($dashPlanProfit ?? 0);
    $dashCopyPositions     = $dashCopyPositions ?? collect();
    $dashCopyInvested      = (float) ($dashCopyInvested ?? 0);
    $dashCopyProfit        = (float) ($dashCopyProfit ?? 0);
    $dashBotSubscriptions  = $dashBotSubscriptions ?? collect();
    $dashBotInvested       = (float) ($dashBotInvested ?? 0);
    $dashBotProfit         = (float) ($dashBotProfit ?? 0);
    $dashPreIpoHoldings    = $dashPreIpoHoldings ?? collect();
    $dashPreIpoCost        = (float) ($dashPreIpoCost ?? 0);
    $dashPreIpoValue       = (float) ($dashPreIpoValue ?? 0);
    $dashStockPositions    = $dashStockPositions ?? collect();
    $dashStockInvested     = (float) ($dashStockInvested ?? 0);
    $dashStockValue        = (float) ($dashStockValue ?? 0);
    $dashOwnedNfts         = $dashOwnedNfts ?? collect();
    $dashNftValue          = (float) ($dashNftValue ?? 0);
    $dashCryptoHoldings    = $dashCryptoHoldings ?? collect();
    $dashCryptoValue       = (float) ($dashCryptoValue ?? 0);
    $dashCryptoCost        = (float) ($dashCryptoCost ?? 0);
    $dashCryptoPL          = (float) ($dashCryptoPL ?? 0);
    $dashSwapCount         = (int) ($dashSwapCount ?? 0);
    $dashSwapVolume        = (float) ($dashSwapVolume ?? 0);
    $dashActiveLoans       = $dashActiveLoans ?? collect();
    $dashLoanOutstanding   = (float) ($dashLoanOutstanding ?? 0);
    $dashTotalInvested     = (float) ($dashTotalInvested ?? 0);
    $dashTotalPL           = (float) ($dashTotalPL ?? 0);
    $dashNetWorth          = (float) ($dashNetWorth ?? $bal);
    $dashCategoryAllocation = $dashCategoryAllocation ?? collect();
    $dashMonthlyFlow       = $dashMonthlyFlow ?? collect();
    $dashRecentTransactions = $dashRecentTransactions ?? collect();
    $topAssets             = $topAssets ?? collect();
    $liveMarkets           = $liveMarkets ?? collect();

    $hasModule = fn($key) => !empty($mod[$key]);

    $totalTradePnL = $dashUnrealizedPL + $dashRealizedPL;
    $tradeUp       = $totalTradePnL >= 0;
    $stockPnL      = $dashStockValue - $dashStockInvested;
    $preIpoPnL     = $dashPreIpoValue - $dashPreIpoCost;
    $plUp          = $dashTotalPL >= 0;
    $winRateTone   = $dashWinRate >= 50 ? 'up' : ($dashClosedCount > 0 ? 'down' : '');

    // Portfolio allocation donut
    $allocColors = [
        'Trading'      => '#4a6cf7',
        'Investments'  => '#6e8efb',
        'Copy Trading' => '#f5c542',
        'Bot Trading'  => '#a855f7',
        'Pre-IPO'      => '#00d47c',
        'Stocks'       => '#3b82f6',
        'NFTs'         => '#ff4560',
        'Crypto'       => '#f7931a',
    ];
    $allocTotal = (float) $dashCategoryAllocation->sum();
    $donutParts = [];
    $cursor     = 0.0;
    foreach ($dashCategoryAllocation as $category => $amount) {
        $share = $allocTotal > 0 ? ((float) $amount / $allocTotal) * 100 : 0;
        $start = $cursor;
        $cursor += $share;
        $donutParts[] = ($allocColors[$category] ?? '#64748b') . ' ' . round($start, 2) . '% ' . round($cursor, 2) . '%';
    }
    $donutStyle = count($donutParts)
        ? 'background: conic-gradient(' . implode(', ', $donutParts) . ');'
        : 'background: var(--c3);';

    // Cash flow bars
    $flowMax = 0.0;
    foreach ($dashMonthlyFlow as $flow) {
        $flowMax = max($flowMax, (float) $flow->deposit, (float) $flow->withdrawal);
    }
    $flowMax = $flowMax > 0 ? $flowMax : 1.0;

    // Portfolio module cards
    $moduleCards = [];
    if ($hasModule('trading')) {
        $moduleCards[] = [
            'label' => 'Trading', 'icon' => 'fa-solid fa-chart-line', 'color' => '#4a6cf7',
            'value' => $dashTradeInvested, 'value_label' => 'Open exposure', 'pnl' => $totalTradePnL,
            'meta' => $dashOpenTrades->count() . ' open · ' . $dashClosedCount . ' closed',
            'url' => route('user.trades.portfolio'), 'cta' => 'Portfolio',
        ];
    }
    if ($hasModule('investment')) {
        $moduleCards[] = [
            'label' => 'Investments', 'icon' => 'fa-solid fa-seedling', 'color' => '#6e8efb',
            'value' => $dashPlanInvested, 'value_label' => 'Active capital', 'pnl' => $dashPlanProfit,
            'meta' => $dashActivePlans->count() . ' active ' . \Illuminate\Support\Str::plural('plan', $dashActivePlans->count()),
            'url' => route('mplans'), 'cta' => 'Plans',
        ];
    }
    if ($hasModule('copy_trading')) {
        $moduleCards[] = [
            'label' => 'Copy Trading', 'icon' => 'fa-regular fa-copy', 'color' => '#f5c542',
            'value' => $dashCopyInvested, 'value_label' => 'Following', 'pnl' => $dashCopyProfit,
            'meta' => $dashCopyPositions->count() . ' active ' . \Illuminate\Support\Str::plural('position', $dashCopyPositions->count()),
            'url' => route('copyTrading'), 'cta' => 'Copy desk',
        ];
    }
    if ($hasModule('bot_trading')) {
        $moduleCards[] = [
            'label' => 'Bot Trading', 'icon' => 'fa-solid fa-robot', 'color' => '#a855f7',
            'value' => $dashBotInvested, 'value_label' => 'Allocated', 'pnl' => $dashBotProfit,
            'meta' => $dashBotSubscriptions->count() . ' running ' . \Illuminate\Support\Str::plural('bot', $dashBotSubscriptions->count()),
            'url' => route('botTrading'), 'cta' => 'Bots',
        ];
    }
    if ($hasModule('pre_ipo')) {
        $moduleCards[] = [
            'label' => 'Pre-IPO', 'icon' => 'fa-solid fa-building-columns', 'color' => '#00d47c',
            'value' => $dashPreIpoValue, 'value_label' => 'Market value', 'pnl' => $preIpoPnL,
            'meta' => $dashPreIpoHoldings->count() . ' ' . \Illuminate\Support\Str::plural('holding', $dashPreIpoHoldings->count()),
            'url' => route('user.pre-ipo.index'), 'cta' => 'Pre-IPO',
        ];
    }
    if ($hasModule('stocktrading')) {
        $moduleCards[] = [
            'label' => 'Stocks', 'icon' => 'fa-solid fa-chart-bar', 'color' => '#3b82f6',
            'value' => $dashStockValue, 'value_label' => 'Market value', 'pnl' => $stockPnL,
            'meta' => $dashStockPositions->count() . ' ' . \Illuminate\Support\Str::plural('position', $dashStockPositions->count()),
            'url' => route('user.stocks.index'), 'cta' => 'Stocks',
        ];
    }
    if ($hasModule('nft')) {
        $moduleCards[] = [
            'label' => 'NFTs', 'icon' => 'fa-solid fa-gem', 'color' => '#ff4560',
            'value' => $dashNftValue, 'value_label' => 'Collection value', 'pnl' => null,
            'meta' => $dashOwnedNfts->count() . ' ' . \Illuminate\Support\Str::plural('item', $dashOwnedNfts->count()) . ' owned',
            'url' => route('user.nfts.my'), 'cta' => 'My NFTs',
        ];
    }
    if ($hasModule('cryptoswap')) {
        $moduleCards[] = [
            'label' => 'Crypto Swaps', 'icon' => 'fa-solid fa-right-left', 'color' => '#f7931a',
            'value' => $dashCryptoValue, 'value_label' => 'Holdings value', 'pnl' => $dashCryptoPL,
            'meta' => $dashCryptoHoldings->count() . ' ' . \Illuminate\Support\Str::plural('coin', $dashCryptoHoldings->count()) . ' · ' . $dashSwapCount . ' swaps',
            'url' => route('user.convert'), 'cta' => 'Convert',
        ];
    }
    if ($hasModule('loan')) {
        $moduleCards[] = [
            'label' => 'Loans', 'icon' => 'fa-solid fa-hand-holding-dollar', 'color' => '#ef4444',
            'value' => $dashLoanOutstanding, 'value_label' => 'Outstanding', 'pnl' => null, 'liability' => true,
            'meta' => $dashActiveLoans->count() . ' active ' . \Illuminate\Support\Str::plural('loan', $dashActiveLoans->count()),
            'url' => route('loans.my'), 'cta' => 'My loans',
        ];
    }

    $tradeUrl = $hasModule('trading') ? route('trade') : route('user.trades.portfolio');
    $assetClasses = [
        'crypto' => ['Crypto', '#f7931a'],
        'stock'  => ['Stock', '#3b82f6'],
        'forex'  => ['Forex', '#00b894'],
        'etf'    => ['ETF', '#0891b2'],
        'index'  => ['Index', '#9333ea'],
    ];
?>

<style>
#main-content{background:var(--bg)!important}
.db-page{max-width:1500px;margin:0 auto;padding:20px 18px 110px;color:var(--txt);font-family:'DM Sans',sans-serif;--db-accent:#4a6cf7;--db-accent2:#6e8efb;--db-green:#00d47c;--db-red:#ff4560;--db-yellow:#f5c542;--db-purple:#a855f7;--db-orange:#f7931a;--db-blue:#3b82f6}
body.light-mode .db-page{--db-accent:#2563eb;--db-accent2:#2563eb;--db-green:#059669;--db-red:#dc2626;--db-yellow:#b45309;--db-purple:#7c3aed;--db-orange:#c2410c;--db-blue:#2563eb}
.db-page *{box-sizing:border-box}
.db-page a{text-decoration:none}
.db-alerts{margin-bottom:14px}
body.light-mode .db-alerts p[style*="color:#9ca3af"],
body.light-mode .db-alerts p[style*="color:#6b7280"]{color:#475569!important}
body.light-mode .db-alerts button[style*="rgba(255,255,255,.04)"]{background:#f1f5f9!important;border-color:#e2e8f0!important;color:#64748b!important}

.db-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-bottom:12px}
.db-card{background:var(--c1);border:1px solid var(--bd);border-radius:18px;padding:18px;min-width:0;box-shadow:none}
body.light-mode .db-card{box-shadow:0 1px 2px rgba(15,23,42,.04),0 14px 30px -24px rgba(15,23,42,.18)}
.db-stat{display:flex;flex-direction:column;gap:10px;min-height:136px}
.db-stat-top{display:flex;align-items:center;justify-content:space-between;gap:10px}
.db-stat-label{font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.075em;color:var(--mu)}
.db-ico{width:38px;height:38px;border-radius:11px;display:inline-flex;align-items:center;justify-content:center;font-size:.9rem;flex-shrink:0}
.db-stat-val{font-family:'Sora',sans-serif;font-size:1.45rem;font-weight:700;letter-spacing:-.025em;line-height:1.15;overflow-wrap:anywhere}
.db-stat-sub{font-size:.75rem;color:var(--txt2);margin-top:auto}
.db-stat-sub i{font-size:.65rem;margin-right:4px;opacity:.75}

.db-minis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-bottom:16px}
.db-mini{display:flex;align-items:center;gap:12px;padding:15px 16px;border-radius:16px}
.db-mini .db-ico{width:40px;height:40px;border-radius:12px;font-size:.92rem}
.db-mini-main{min-width:0}
.db-mini-label{font-size:.69rem;font-weight:600;text-transform:uppercase;letter-spacing:.065em;color:var(--mu)}
.db-mini-val{font-family:'Sora',sans-serif;font-size:1.06rem;font-weight:700;letter-spacing:-.02em;margin-top:2px;overflow-wrap:anywhere}
.db-mini-sub{font-size:.7rem;color:var(--mu);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}

.db-grid-2{display:grid;grid-template-columns:minmax(0,1.12fr) minmax(0,1fr);gap:14px;margin-bottom:16px}
.db-grid-2.even{grid-template-columns:repeat(2,minmax(0,1fr))}
.db-card-hd{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:16px}
.db-card-title{display:flex;align-items:center;gap:8px;font-family:'Sora',sans-serif;font-size:.94rem;font-weight:600;letter-spacing:-.01em;margin:0}
.db-card-title i{color:var(--db-accent2);font-size:.82rem}
.db-card-link{display:inline-flex;align-items:center;gap:4px;font-size:.74rem;font-weight:600;color:var(--db-accent2);white-space:nowrap}
.db-card-link:hover{text-decoration:underline}
.db-section-head{display:flex;align-items:flex-end;justify-content:space-between;gap:12px;margin:22px 0 12px}
.db-section-title{display:flex;align-items:center;gap:8px;font-family:'Sora',sans-serif;font-size:1rem;font-weight:600;letter-spacing:-.01em;margin:0}
.db-section-title i{color:var(--db-accent2);font-size:.86rem}
.db-section-sub{font-size:.74rem;color:var(--mu);margin-top:3px}

.db-alloc{display:flex;align-items:center;gap:22px;flex-wrap:wrap}
.db-donut{position:relative;width:174px;height:174px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center}
.db-donut::before{content:"";position:absolute;inset:27px;border-radius:50%;background:var(--c1)}
body.light-mode .db-donut::before{box-shadow:inset 0 0 0 1px var(--bd)}
.db-donut-center{position:relative;z-index:1;text-align:center;line-height:1.2}
.db-donut-center span{display:block;font-size:.58rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;color:var(--mu)}
.db-donut-center b{display:block;font-family:'Sora',sans-serif;font-size:.98rem;font-weight:700;margin-top:3px}
.db-legend{flex:1;min-width:190px;display:grid;grid-template-columns:1fr 1fr;gap:9px 16px}
.db-legend-row{display:flex;align-items:center;gap:8px;min-width:0}
.db-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0}
.db-legend-main{min-width:0;flex:1}
.db-legend-name{display:block;font-size:.74rem;color:var(--txt2);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.db-legend-val{display:block;font-size:.75rem;font-weight:600;color:var(--txt);white-space:nowrap}
.db-empty{padding:30px 12px;text-align:center;color:var(--mu);font-size:.8rem}
.db-empty i{display:block;font-size:1.5rem;opacity:.35;margin-bottom:8px}

.db-bars{display:flex;align-items:flex-end;justify-content:space-between;gap:9px;height:172px}
.db-bar-col{flex:1;height:100%;display:flex;flex-direction:column;align-items:center;gap:7px;min-width:0}
.db-bar-pair{flex:1;width:100%;display:flex;align-items:flex-end;justify-content:center;gap:4px}
.db-bar{width:10px;max-width:11px;min-height:3px;border-radius:5px 5px 2px 2px;transition:height .35s ease}
.db-bar.dep{background:linear-gradient(180deg,var(--db-green),rgba(0,212,124,.35))}
.db-bar.wd{background:linear-gradient(180deg,var(--db-red),rgba(255,69,96,.35))}
body.light-mode .db-bar.dep{background:linear-gradient(180deg,#059669,rgba(5,150,105,.35))}
body.light-mode .db-bar.wd{background:linear-gradient(180deg,#dc2626,rgba(220,38,38,.3))}
.db-bar-lbl{font-size:.67rem;font-weight:600;color:var(--mu)}
.db-chart-legend{display:flex;flex-wrap:wrap;align-items:center;gap:7px 14px;margin-top:12px;padding-top:12px;border-top:1px solid var(--bd);font-size:.72rem;color:var(--txt2)}
.db-chart-legend span{display:inline-flex;align-items:center;gap:6px}
.db-chart-legend b{color:var(--txt);font-weight:600;margin-left:2px}

.db-modules{display:grid;grid-template-columns:repeat(auto-fit,minmax(215px,1fr));gap:12px;margin-bottom:16px}
.db-module{display:flex;flex-direction:column;gap:11px;padding:16px;border-radius:16px;background:var(--c1);border:1px solid var(--bd);color:var(--txt);min-width:0;transition:transform .18s ease,border-color .18s ease,box-shadow .18s ease}
.db-module:hover{transform:translateY(-2px);border-color:var(--db-accent2);color:var(--txt)}
body.light-mode .db-module{box-shadow:0 1px 2px rgba(15,23,42,.03)}
body.light-mode .db-module:hover{box-shadow:0 16px 30px -24px rgba(37,99,235,.55)}
.db-module-top{display:flex;align-items:center;justify-content:space-between;gap:8px}
.db-module-name{display:flex;align-items:center;gap:9px;font-family:'Sora',sans-serif;font-size:.82rem;font-weight:600;min-width:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.db-module-val-label{font-size:.64rem;font-weight:600;text-transform:uppercase;letter-spacing:.075em;color:var(--mu);margin-bottom:3px}
.db-module-val{font-family:'Sora',sans-serif;font-size:1.24rem;font-weight:700;letter-spacing:-.025em;line-height:1.2;overflow-wrap:anywhere}
.db-module-foot{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:auto;font-size:.71rem;color:var(--mu)}
.db-module-foot span:first-child{min-width:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.db-module-foot .go{display:inline-flex;align-items:center;gap:4px;font-weight:600;color:var(--db-accent2);flex-shrink:0}

.db-pill{display:inline-flex;align-items:center;gap:3px;padding:3px 8px;border-radius:999px;font-size:.66rem;font-weight:600;white-space:nowrap}
.db-pill.up{background:rgba(0,212,124,.12);color:var(--db-green)}
.db-pill.down{background:rgba(255,69,96,.12);color:var(--db-red)}
body.light-mode .db-pill.up{background:rgba(5,150,105,.1)}
body.light-mode .db-pill.down{background:rgba(220,38,38,.09)}

.db-up{color:var(--db-green)!important}
.db-down{color:var(--db-red)!important}
.db-flat{color:var(--txt2)!important}

.db-list{display:flex;flex-direction:column}
.db-row{display:flex;align-items:center;gap:11px;padding:11px 0;border-bottom:1px solid var(--bd);color:var(--txt);min-width:0}
.db-row:first-child{padding-top:0}
.db-row:last-child{border-bottom:0;padding-bottom:0}
a.db-row:hover .db-row-title{color:var(--db-accent2)}
.db-avatar{position:relative;width:36px;height:36px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;font-family:'Sora',sans-serif;font-weight:700;font-size:.76rem;flex-shrink:0;overflow:hidden;background:var(--c3);color:var(--txt)}
.db-avatar img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.db-row-main{flex:1;min-width:0}
.db-row-title{display:flex;align-items:center;gap:6px;flex-wrap:wrap;font-size:.81rem;font-weight:600;color:var(--txt);min-width:0}
.db-row-title .name{white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%}
.db-row-sub{font-size:.69rem;color:var(--mu);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.db-row-right{text-align:right;flex-shrink:0}
.db-row-val{font-family:'Sora',sans-serif;font-size:.81rem;font-weight:600;white-space:nowrap}
.db-row-note{font-size:.69rem;margin-top:2px;color:var(--mu);white-space:nowrap}
.db-side{display:inline-flex;align-items:center;padding:2px 6px;border-radius:5px;font-size:.59rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em}
.db-side.buy{background:rgba(0,212,124,.12);color:var(--db-green)}
.db-side.sell{background:rgba(255,69,96,.12);color:var(--db-red)}
body.light-mode .db-side.buy{background:rgba(5,150,105,.1)}
body.light-mode .db-side.sell{background:rgba(220,38,38,.09)}

.db-tag{display:inline-flex;align-items:center;padding:2px 6px;border-radius:5px;font-size:.58rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em;white-space:nowrap}
.db-tag.crypto{background:rgba(247,147,26,.14);color:#fbbf24}
.db-tag.stock{background:rgba(59,130,246,.14);color:#60a5fa}
.db-tag.forex{background:rgba(0,184,148,.14);color:#34d399}
.db-tag.etf{background:rgba(8,145,178,.14);color:#22d3ee}
.db-tag.index{background:rgba(147,51,234,.14);color:#c084fc}
body.light-mode .db-tag.crypto{color:#b45309}
body.light-mode .db-tag.stock{color:#1d4ed8}
body.light-mode .db-tag.forex{color:#047857}
body.light-mode .db-tag.etf{color:#0e7490}
body.light-mode .db-tag.index{color:#7e22ce}
.db-coin{width:34px;height:34px;border-radius:50%;position:relative;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden;background:var(--c3);font-family:'Sora',sans-serif;font-size:.7rem;font-weight:700;color:var(--txt)}
.db-coin img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}

@media (max-width:1100px){
  .db-stats,.db-minis{grid-template-columns:repeat(2,minmax(0,1fr))}
  .db-grid-2,.db-grid-2.even{grid-template-columns:1fr}
}
@media (max-width:640px){
  .db-page{padding:14px 12px 96px}
  .db-card{padding:15px;border-radius:16px}
  .db-stats{gap:10px}
  .db-stat{min-height:122px;padding:14px}
  .db-stat-val{font-size:1.08rem}
  .db-ico{width:34px;height:34px;font-size:.82rem}
  .db-minis{gap:10px}
  .db-mini{padding:12px;gap:9px}
  .db-mini-val{font-size:.92rem}
  .db-mini .db-ico{width:34px;height:34px}
  .db-alloc{gap:16px;justify-content:center}
  .db-donut{width:148px;height:148px}
  .db-donut::before{inset:23px}
  .db-legend{grid-template-columns:1fr;min-width:100%}
  .db-modules{grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:10px}
  .db-module{padding:14px}
  .db-section-head{margin:18px 0 10px}
}
@media (max-width:420px){
  .db-stats{grid-template-columns:repeat(2,minmax(0,1fr))}
  .db-stat-val{font-size:.98rem}
  .db-minis{grid-template-columns:1fr}
  .db-bars{gap:5px}
  .db-bar{width:8px}
}
body.light-mode .db-hide-vals [data-sensitive]{letter-spacing:.08em}
</style>

<div class="db-page">
    
    <div class="db-alerts">
        <?php echo $__env->make('user.partials.admin-banner', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('user.partials.kyc-banner', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>

    
    <section class="db-grid-2">
        <div class="db-card">
            <div class="db-card-hd">
                <h3 class="db-card-title"><i class="fa-solid fa-chart-pie"></i> Portfolio Allocation</h3>
                <a href="<?php echo e(route('user.trades.portfolio')); ?>" class="db-card-link">Full portfolio <i class="fa-solid fa-chevron-right" style="font-size:.6rem"></i></a>
            </div>
            <div class="db-alloc">
                <div class="db-donut" style="<?php echo $donutStyle; ?>" role="img" aria-label="Portfolio allocation by module">
                    <div class="db-donut-center">
                        <span>Invested</span>
                        <b data-sensitive><?php echo \App\Helpers\CurrencyHelper::formatForUser($dashTotalInvested); ?></b>
                    </div>
                </div>
                <?php if($allocTotal > 0): ?>
                <div class="db-legend">
                    <?php $__currentLoopData = $dashCategoryAllocation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $amount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="db-legend-row">
                        <span class="db-dot" style="background:<?php echo e($allocColors[$category] ?? '#64748b'); ?>"></span>
                        <span class="db-legend-main">
                            <span class="db-legend-name"><?php echo e($category); ?></span>
                            <span class="db-legend-val"><?php echo \App\Helpers\CurrencyHelper::formatForUser($amount); ?> · <?php echo e(number_format(($amount / $allocTotal) * 100, 1)); ?>%</span>
                        </span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php else: ?>
                <div class="db-empty" style="flex:1;padding:10px"><i class="fa-solid fa-chart-pie"></i>No active allocations yet. Start trading or investing to build your portfolio.</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="db-card">
            <div class="db-card-hd">
                <h3 class="db-card-title"><i class="fa-solid fa-chart-column"></i> Cash Flow · Last 6 Months</h3>
                <span class="db-card-link" style="cursor:default">Deposits vs withdrawals</span>
            </div>
            <?php if($dashMonthlyFlow->count()): ?>
            <div class="db-bars">
                <?php $__currentLoopData = $dashMonthlyFlow; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $flow): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $depH = $flow->deposit > 0 ? max(4, round(($flow->deposit / $flowMax) * 100)) : 0;
                    $wdH  = $flow->withdrawal > 0 ? max(4, round(($flow->withdrawal / $flowMax) * 100)) : 0;
                ?>
                <div class="db-bar-col" title="<?php echo e($flow->label); ?> · Deposits <?php echo \App\Helpers\CurrencyHelper::formatForUser($flow->deposit); ?> · Withdrawals <?php echo \App\Helpers\CurrencyHelper::formatForUser($flow->withdrawal); ?>">
                    <div class="db-bar-pair">
                        <div class="db-bar dep" style="height:<?php echo e($depH); ?>%"></div>
                        <div class="db-bar wd" style="height:<?php echo e($wdH); ?>%"></div>
                    </div>
                    <span class="db-bar-lbl"><?php echo e($flow->label); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php else: ?>
            <div class="db-empty"><i class="fa-solid fa-chart-column"></i>No cash flow data available yet.</div>
            <?php endif; ?>
            <div class="db-chart-legend">
                <span><span class="db-dot" style="background:var(--db-green)"></span>Deposits <b data-sensitive><?php echo \App\Helpers\CurrencyHelper::formatForUser($deposited); ?></b></span>
                <span><span class="db-dot" style="background:var(--db-red)"></span>Withdrawals <b data-sensitive><?php echo \App\Helpers\CurrencyHelper::formatForUser($total_withdrawal); ?></b></span>
            </div>
        </div>
    </section>

    
    <section class="db-stats" aria-label="Account summary">
        <div class="db-card db-stat">
            <div class="db-stat-top">
                <span class="db-stat-label">Total Balance</span>
                <span class="db-ico" style="background:rgba(74,108,247,.13);color:#6e8efb"><i class="fa-solid fa-wallet"></i></span>
            </div>
            <div class="db-stat-val" data-sensitive><?php echo \App\Helpers\CurrencyHelper::formatForUser($bal); ?></div>
            <div class="db-stat-sub"><i class="fa-solid fa-circle-check"></i>Available cash balance</div>
        </div>

        <div class="db-card db-stat">
            <div class="db-stat-top">
                <span class="db-stat-label">Bonus</span>
                <span class="db-ico" style="background:rgba(245,197,66,.13);color:#d99a0b"><i class="fa-solid fa-gift"></i></span>
            </div>
            <div class="db-stat-val" data-sensitive><?php echo \App\Helpers\CurrencyHelper::formatForUser($bonus); ?></div>
            <div class="db-stat-sub"><i class="fa-solid fa-star"></i>Signup &amp; trading bonuses</div>
        </div>

        <div class="db-card db-stat">
            <div class="db-stat-top">
                <span class="db-stat-label">Total Deposit</span>
                <span class="db-ico" style="background:rgba(0,212,124,.13);color:#00b57c"><i class="fa-solid fa-circle-down"></i></span>
            </div>
            <div class="db-stat-val" data-sensitive><?php echo \App\Helpers\CurrencyHelper::formatForUser($deposited); ?></div>
            <div class="db-stat-sub"><i class="fa-solid fa-circle-check"></i>Processed deposits to date</div>
        </div>

        <div class="db-card db-stat">
            <div class="db-stat-top">
                <span class="db-stat-label">Total Withdrawal</span>
                <span class="db-ico" style="background:rgba(255,69,96,.12);color:#e54861"><i class="fa-solid fa-circle-up"></i></span>
            </div>
            <div class="db-stat-val" data-sensitive><?php echo \App\Helpers\CurrencyHelper::formatForUser($total_withdrawal); ?></div>
            <div class="db-stat-sub"><i class="fa-solid fa-circle-check"></i>Processed withdrawals to date</div>
        </div>
    </section>

    
    <section class="db-minis" aria-label="Performance analytics">
        <div class="db-card db-mini">
            <span class="db-ico" style="background:rgba(59,130,246,.13);color:#60a5fa"><i class="fa-solid fa-scale-balanced"></i></span>
            <div class="db-mini-main">
                <div class="db-mini-label">Net Worth</div>
                <div class="db-mini-val" data-sensitive><?php echo \App\Helpers\CurrencyHelper::formatForUser($dashNetWorth); ?></div>
                <div class="db-mini-sub">Cash + holdings − loans</div>
            </div>
        </div>
        <div class="db-card db-mini">
            <span class="db-ico" style="background:rgba(0,212,124,.12);color:#00b57c"><i class="fa-solid fa-layer-group"></i></span>
            <div class="db-mini-main">
                <div class="db-mini-label">Total Invested</div>
                <div class="db-mini-val" data-sensitive><?php echo \App\Helpers\CurrencyHelper::formatForUser($dashTotalInvested); ?></div>
                <div class="db-mini-sub">Across all active modules</div>
            </div>
        </div>
        <div class="db-card db-mini">
            <span class="db-ico" style="background:rgba(168,85,247,.13);color:#a855f7"><i class="fa-solid fa-arrow-trend-up"></i></span>
            <div class="db-mini-main">
                <div class="db-mini-label">Total P/L</div>
                <div class="db-mini-val <?php echo e($plUp ? 'db-up' : 'db-down'); ?>"><?php echo e($plUp ? '+' : '-'); ?><span data-sensitive><?php echo \App\Helpers\CurrencyHelper::formatForUser(abs($dashTotalPL)); ?></span></div>
                <div class="db-mini-sub">Realized + unrealized</div>
            </div>
        </div>
        <div class="db-card db-mini">
            <span class="db-ico" style="background:rgba(245,197,66,.13);color:#d99a0b"><i class="fa-solid fa-trophy"></i></span>
            <div class="db-mini-main">
                <div class="db-mini-label">Win Rate</div>
                <div class="db-mini-val <?php echo e($winRateTone === 'up' ? 'db-up' : ($winRateTone === 'down' ? 'db-down' : '')); ?>"><?php echo e(number_format($dashWinRate, 1)); ?>%</div>
                <div class="db-mini-sub"><?php echo e($dashWinCount); ?> wins · <?php echo e(max(0, $dashClosedCount - $dashWinCount)); ?> losses · <?php echo e($dashClosedCount); ?> closed</div>
            </div>
        </div>
    </section>

    
    <?php if(count($moduleCards)): ?>
    <div class="db-section-head">
        <div>
            <h3 class="db-section-title"><i class="fa-solid fa-layer-group"></i> Portfolio Modules</h3>
            <div class="db-section-sub">Every account module at a glance</div>
        </div>
        <a href="<?php echo e(route('user.trades.portfolio')); ?>" class="db-card-link">Open portfolio <i class="fa-solid fa-chevron-right" style="font-size:.6rem"></i></a>
    </div>
    <section class="db-modules">
        <?php $__currentLoopData = $moduleCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e($card['url']); ?>" class="db-module">
            <div class="db-module-top">
                <span class="db-module-name">
                    <span class="db-ico" style="width:32px;height:32px;border-radius:9px;background:<?php echo e($card['color']); ?>1f;color:<?php echo e($card['color']); ?>;font-size:.78rem"><i class="<?php echo e($card['icon']); ?>"></i></span>
                    <?php echo e($card['label']); ?>

                </span>
                <?php if(!is_null($card['pnl'])): ?>
                    <?php $cPnl = (float) $card['pnl']; ?>
                    <span class="db-pill <?php echo e($cPnl >= 0 ? 'up' : 'down'); ?>"><?php echo e($cPnl >= 0 ? '+' : '-'); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser(abs($cPnl)); ?></span>
                <?php elseif(!empty($card['liability'])): ?>
                    <span class="db-pill <?php echo e($card['value'] > 0 ? 'down' : 'up'); ?>"><?php echo e($card['value'] > 0 ? 'Owed' : 'Clear'); ?></span>
                <?php else: ?>
                    <span class="db-pill" style="background:rgba(100,116,139,.14);color:var(--txt2)">Assets</span>
                <?php endif; ?>
            </div>
            <div>
                <div class="db-module-val-label"><?php echo e($card['value_label']); ?></div>
                <div class="db-module-val">
                    <?php if(!empty($card['liability']) && $card['value'] > 0): ?>-<?php endif; ?><span data-sensitive><?php echo \App\Helpers\CurrencyHelper::formatForUser($card['value']); ?></span>
                </div>
            </div>
            <div class="db-module-foot">
                <span><?php echo e($card['meta']); ?></span>
                <span class="go"><?php echo e($card['cta']); ?> <i class="fa-solid fa-arrow-right" style="font-size:.6rem"></i></span>
            </div>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>
    <?php endif; ?>

    
    <section class="db-grid-2 even">
        <div class="db-card">
            <div class="db-card-hd">
                <h3 class="db-card-title"><i class="fa-solid fa-clock-rotate-left"></i> Recent Trades</h3>
                <a href="<?php echo e(route('tradinghistory')); ?>" class="db-card-link">View all <i class="fa-solid fa-chevron-right" style="font-size:.6rem"></i></a>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $dashRecentTrades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $tSym  = strtoupper($trade->tradingAsset->symbol ?? ($trade->asset_name ?? 'ASSET'));
                    $tName = $trade->tradingAsset->name ?? ($trade->asset_name ?? 'Trading asset');
                    $tLogo = $trade->tradingAsset->logo_url ?? null;
                    $tSide = strtolower($trade->action ?? 'buy');
                    $tPl   = (float) ($trade->profit_loss ?? 0);
                    $tDate = $trade->settled_at ?? $trade->updated_at ?? $trade->created_at;
                ?>
                <a href="<?php echo e(route('user.trades.show', $trade->id)); ?>" class="db-row">
                    <span class="db-avatar">
                        <?php if($tLogo): ?><img src="<?php echo e($tLogo); ?>" alt="<?php echo e($tSym); ?>" loading="lazy" onerror="this.remove()"><?php endif; ?>
                        <?php echo e(strtoupper(substr($tSym, 0, 1))); ?>

                    </span>
                    <span class="db-row-main">
                        <span class="db-row-title">
                            <span class="name"><?php echo e($tSym); ?></span>
                            <span class="db-side <?php echo e($tSide === 'sell' ? 'sell' : 'buy'); ?>"><?php echo e($tSide === 'sell' ? 'Sell' : 'Buy'); ?></span>
                        </span>
                        <span class="db-row-sub"><?php echo e($tName); ?> · <?php echo e($tDate ? \Illuminate\Support\Carbon::parse($tDate)->format('M d, Y H:i') : '—'); ?></span>
                    </span>
                    <span class="db-row-right">
                        <span class="db-row-val"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->amount ?? 0); ?></span>
                        <span class="db-row-note <?php echo e($tPl >= 0 ? 'db-up' : 'db-down'); ?>"><?php echo e($tPl >= 0 ? '+' : '-'); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser(abs($tPl)); ?></span>
                    </span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="db-empty"><i class="fa-solid fa-chart-candlestick"></i>No closed trades yet. Your settled trades will appear here.</div>
            <?php endif; ?>
        </div>

        <div class="db-card">
            <div class="db-card-hd">
                <h3 class="db-card-title"><i class="fa-solid fa-receipt"></i> Recent Transactions</h3>
                <a href="<?php echo e(route('accounthistory')); ?>" class="db-card-link">View all <i class="fa-solid fa-chevron-right" style="font-size:.6rem"></i></a>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $dashRecentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $txLower = strtolower((string) ($tx->type ?? ''));
                    $txDebit = str_contains($txLower, 'withdraw') || str_contains($txLower, 'fee') || str_contains($txLower, 'loan repayment');
                    if (str_contains($txLower, 'withdraw')) {
                        $txIcon = 'fa-solid fa-circle-up'; $txColor = '#ff4560'; $txBg = 'rgba(255,69,96,.13)';
                    } elseif (str_contains($txLower, 'deposit')) {
                        $txIcon = 'fa-solid fa-circle-down'; $txColor = '#00c98d'; $txBg = 'rgba(0,212,124,.13)';
                    } elseif (str_contains($txLower, 'bonus')) {
                        $txIcon = 'fa-solid fa-gift'; $txColor = '#d99a0b'; $txBg = 'rgba(245,197,66,.14)';
                    } elseif (str_contains($txLower, 'roi') || str_contains($txLower, 'profit')) {
                        $txIcon = 'fa-solid fa-chart-line'; $txColor = '#6e8efb'; $txBg = 'rgba(74,108,247,.13)';
                    } else {
                        $txIcon = 'fa-solid fa-receipt'; $txColor = '#94a3b8'; $txBg = 'rgba(148,163,184,.14)';
                    }
                    $txAmount = abs((float) ($tx->amount ?? 0));
                    $txDate   = $tx->created_at ?? null;
                ?>
                <div class="db-row">
                    <span class="db-avatar" style="border-radius:50%;background:<?php echo e($txBg); ?>;color:<?php echo e($txColor); ?>"><i class="<?php echo e($txIcon); ?>"></i></span>
                    <span class="db-row-main">
                        <span class="db-row-title"><span class="name"><?php echo e($tx->type ?? 'Transaction'); ?></span></span>
                        <span class="db-row-sub"><?php echo e($tx->plan ?? 'Account activity'); ?> · <?php echo e($txDate ? \Illuminate\Support\Carbon::parse($txDate)->format('M d, Y H:i') : '—'); ?></span>
                    </span>
                    <span class="db-row-right">
                        <span class="db-row-val <?php echo e($txDebit ? 'db-down' : 'db-up'); ?>"><?php echo e($txDebit ? '-' : '+'); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser($txAmount); ?></span>
                        <span class="db-row-note"><?php echo e(ucfirst($tx->type ?? 'Entry')); ?></span>
                    </span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="db-empty"><i class="fa-solid fa-receipt"></i>No transactions yet.</div>
            <?php endif; ?>
        </div>
    </section>

    
    <section class="db-grid-2 even">
        <div class="db-card">
            <div class="db-card-hd">
                <h3 class="db-card-title"><i class="fa-solid fa-seedling"></i> Active Plans</h3>
                <?php if($hasModule('investment')): ?>
                <a href="<?php echo e(route('mplans')); ?>" class="db-card-link">Manage plans <i class="fa-solid fa-chevron-right" style="font-size:.6rem"></i></a>
                <?php endif; ?>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $dashActivePlans->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $planName = $plan->planDetails->name ?? ($plan->plan ?? 'Investment Plan');
                    $planProfit = (float) ($plan->profit_earned ?? 0);
                    $planDate = $plan->activated_at ?? $plan->created_at ?? null;
                ?>
                <div class="db-row">
                    <span class="db-avatar" style="background:rgba(110,142,251,.14);color:#6e8efb"><i class="fa-solid fa-seedling"></i></span>
                    <span class="db-row-main">
                        <span class="db-row-title"><span class="name"><?php echo e($planName); ?></span></span>
                        <span class="db-row-sub">Active since <?php echo e($planDate ? \Illuminate\Support\Carbon::parse($planDate)->format('M d, Y') : '—'); ?> · Profit <span class="<?php echo e($planProfit >= 0 ? 'db-up' : 'db-down'); ?>"><?php echo e($planProfit >= 0 ? '+' : '-'); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser(abs($planProfit)); ?></span></span>
                    </span>
                    <span class="db-row-right">
                        <span class="db-row-val"><?php echo \App\Helpers\CurrencyHelper::formatForUser($plan->amount ?? 0); ?></span>
                        <span class="db-row-note"><span class="db-pill up">Active</span></span>
                    </span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="db-empty"><i class="fa-solid fa-seedling"></i>No active investment plans right now.
                    <?php if($hasModule('investment')): ?><div style="margin-top:10px"><a href="<?php echo e(route('mplans')); ?>" class="db-card-link">Browse plans <i class="fa-solid fa-arrow-right" style="font-size:.6rem"></i></a></div><?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="db-card">
            <div class="db-card-hd">
                <h3 class="db-card-title"><i class="fa-solid fa-bolt"></i> Open Positions</h3>
                <?php if($hasModule('trading')): ?>
                <a href="<?php echo e(route('user.trades.positions')); ?>" class="db-card-link">All positions <i class="fa-solid fa-chevron-right" style="font-size:.6rem"></i></a>
                <?php endif; ?>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $dashOpenTrades->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $oSym  = strtoupper($trade->tradingAsset->symbol ?? ($trade->asset_name ?? 'ASSET'));
                    $oName = $trade->tradingAsset->name ?? ($trade->asset_name ?? 'Open position');
                    $oLogo = $trade->tradingAsset->logo_url ?? null;
                    $oSide = strtolower($trade->action ?? 'buy');
                    $oUpl  = (float) ($trade->unrealized_pl ?? 0);
                    $oEntry = (float) ($trade->entry_price ?? 0);
                ?>
                <a href="<?php echo e(route('user.trades.show', $trade->id)); ?>" class="db-row">
                    <span class="db-avatar">
                        <?php if($oLogo): ?><img src="<?php echo e($oLogo); ?>" alt="<?php echo e($oSym); ?>" loading="lazy" onerror="this.remove()"><?php endif; ?>
                        <?php echo e(strtoupper(substr($oSym, 0, 1))); ?>

                    </span>
                    <span class="db-row-main">
                        <span class="db-row-title">
                            <span class="name"><?php echo e($oSym); ?></span>
                            <span class="db-side <?php echo e($oSide === 'sell' ? 'sell' : 'buy'); ?>"><?php echo e($oSide === 'sell' ? 'Sell' : 'Buy'); ?></span>
                        </span>
                        <span class="db-row-sub"><?php echo e($oName); ?> · Entry <?php echo e(\App\Helpers\CurrencyHelper::formatForUser($oEntry, null, $oEntry >= 1 ? 2 : 4)); ?></span>
                    </span>
                    <span class="db-row-right">
                        <span class="db-row-val"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->amount ?? 0); ?></span>
                        <span class="db-row-note <?php echo e($oUpl >= 0 ? 'db-up' : 'db-down'); ?>"><?php echo e($oUpl >= 0 ? '+' : '-'); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser(abs($oUpl)); ?></span>
                    </span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="db-empty"><i class="fa-solid fa-bolt"></i>No open positions.
                    <?php if($hasModule('trading')): ?><div style="margin-top:10px"><a href="<?php echo e(route('trade')); ?>" class="db-card-link">Place a trade <i class="fa-solid fa-arrow-right" style="font-size:.6rem"></i></a></div><?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    
    <?php if($dashCryptoHoldings->count()): ?>
    <section class="db-card" style="margin-bottom:16px">
        <div class="db-card-hd">
            <h3 class="db-card-title"><i class="fa-brands fa-bitcoin"></i> Crypto Holdings</h3>
            <a href="<?php echo e(route('user.convert')); ?>" class="db-card-link">Swap / convert <i class="fa-solid fa-chevron-right" style="font-size:.6rem"></i></a>
        </div>
        <div class="db-list" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:0 24px">
            <?php $__currentLoopData = $dashCryptoHoldings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $holding): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="db-row">
                <span class="db-coin">
                    <?php if($holding->logo_url): ?><img src="<?php echo e($holding->logo_url); ?>" alt="<?php echo e($holding->symbol); ?>" loading="lazy" onerror="this.remove()"><?php endif; ?>
                    <?php echo e(strtoupper(substr($holding->symbol, 0, 1))); ?>

                </span>
                <span class="db-row-main">
                    <span class="db-row-title"><span class="name"><?php echo e($holding->symbol); ?></span><span class="db-tag crypto">Spot</span></span>
                    <span class="db-row-sub"><?php echo e($holding->name); ?> · <?php echo e(rtrim(rtrim(number_format($holding->balance, 8, '.', ','), '0'), '.')); ?> <?php echo e($holding->symbol); ?></span>
                </span>
                <span class="db-row-right">
                    <span class="db-row-val"><?php echo \App\Helpers\CurrencyHelper::formatForUser($holding->value); ?></span>
                    <span class="db-row-note <?php echo e($holding->pl >= 0 ? 'db-up' : 'db-down'); ?>"><?php echo e($holding->pl >= 0 ? '+' : '-'); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser(abs($holding->pl)); ?> (<?php echo e($holding->pl_pct >= 0 ? '+' : ''); ?><?php echo e(number_format($holding->pl_pct, 2)); ?>%)</span>
                </span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
    <?php endif; ?>

    
    <div class="db-section-head">
        <div>
            <h3 class="db-section-title"><i class="fa-solid fa-signal"></i> Market Watch</h3>
            <div class="db-section-sub">Live prices and top assets across crypto, stocks and forex</div>
        </div>
        <a href="<?php echo e(route('user.trades.markets')); ?>" class="db-card-link">All markets <i class="fa-solid fa-chevron-right" style="font-size:.6rem"></i></a>
    </div>
    <section class="db-grid-2 even" style="margin-bottom:0">
        <div class="db-card">
            <div class="db-card-hd">
                <h3 class="db-card-title"><i class="fa-solid fa-arrow-trend-up"></i> Live Markets</h3>
                <a href="<?php echo e($tradeUrl); ?>" class="db-card-link">Trade now <i class="fa-solid fa-chevron-right" style="font-size:.6rem"></i></a>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $liveMarkets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $asset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $aSym   = strtoupper($asset->symbol ?? '—');
                    $aName  = $asset->name ?? $aSym;
                    $aClass = $asset->asset_class ?? 'crypto';
                    $aMeta  = $assetClasses[$aClass] ?? [ucfirst($aClass), '#64748b'];
                    $aPrice = (float) ($asset->price ?? 0);
                    $aChg   = (float) ($asset->price_change_pct_24h ?? 0);
                    $aPriceFmt = \App\Helpers\CurrencyHelper::formatForUser($aPrice, null, $aPrice >= 1 ? 2 : 4);
                ?>
                <a href="<?php echo e($tradeUrl); ?>" class="db-row">
                    <span class="db-coin">
                        <?php if($asset->logo_url): ?><img src="<?php echo e($asset->logo_url); ?>" alt="<?php echo e($aSym); ?>" loading="lazy" onerror="this.remove()"><?php endif; ?>
                        <?php echo e(strtoupper(substr($aSym, 0, 1))); ?>

                    </span>
                    <span class="db-row-main">
                        <span class="db-row-title"><span class="name"><?php echo e($aSym); ?></span><span class="db-tag <?php echo e($aClass); ?>"><?php echo e($aMeta[0]); ?></span></span>
                        <span class="db-row-sub"><?php echo e($aName); ?></span>
                    </span>
                    <span class="db-row-right">
                        <span class="db-row-val"><?php echo e($aPriceFmt); ?></span>
                        <span class="db-row-note <?php echo e($aChg >= 0 ? 'db-up' : 'db-down'); ?>"><?php echo e($aChg >= 0 ? '▲ +' : '▼ '); ?><?php echo e(number_format($aChg, 2)); ?>%</span>
                    </span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="db-empty"><i class="fa-solid fa-chart-line"></i>No live market data available yet.</div>
            <?php endif; ?>
        </div>

        <div class="db-card">
            <div class="db-card-hd">
                <h3 class="db-card-title"><i class="fa-solid fa-fire"></i> Top Assets</h3>
                <a href="<?php echo e(route('user.trades.markets')); ?>" class="db-card-link">Explore <i class="fa-solid fa-chevron-right" style="font-size:.6rem"></i></a>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $topAssets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $asset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $bSym   = strtoupper($asset->symbol ?? '—');
                    $bName  = $asset->name ?? $bSym;
                    $bClass = $asset->asset_class ?? 'crypto';
                    $bMeta  = $assetClasses[$bClass] ?? [ucfirst($bClass), '#64748b'];
                    $bPrice = (float) ($asset->price ?? 0);
                    $bChg   = (float) ($asset->price_change_pct_24h ?? 0);
                    $bPriceFmt = \App\Helpers\CurrencyHelper::formatForUser($bPrice, null, $bClass === 'forex' ? 4 : ($bPrice >= 1 ? 2 : 6));
                ?>
                <a href="<?php echo e($tradeUrl); ?>" class="db-row">
                    <span class="db-coin">
                        <?php if($asset->logo_url): ?><img src="<?php echo e($asset->logo_url); ?>" alt="<?php echo e($bSym); ?>" loading="lazy" onerror="this.remove()"><?php endif; ?>
                        <?php echo e(strtoupper(substr($bSym, 0, 1))); ?>

                    </span>
                    <span class="db-row-main">
                        <span class="db-row-title"><span class="name"><?php echo e($bName); ?></span><span class="db-tag <?php echo e($bClass); ?>"><?php echo e($bMeta[0]); ?></span></span>
                        <span class="db-row-sub"><?php echo e($bSym); ?></span>
                    </span>
                    <span class="db-row-right">
                        <span class="db-row-val"><?php echo e($bPriceFmt); ?></span>
                        <span class="db-row-note <?php echo e($bChg >= 0 ? 'db-up' : 'db-down'); ?>"><?php echo e($bChg >= 0 ? '▲ +' : '▼ '); ?><?php echo e(number_format($bChg, 2)); ?>%</span>
                    </span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="db-empty"><i class="fa-solid fa-coins"></i>No assets available right now.</div>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/bitonomy/public_html/resources/views/user/dashboard.blade.php ENDPATH**/ ?>