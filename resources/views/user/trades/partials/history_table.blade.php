{{-- Trade History — Desktop table + Mobile card stack --}}

@if($trades->count() > 0)
    {{-- Desktop Table (hidden on mobile) --}}
    <div class="hidden md:block bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm" role="table">
                <caption class="sr-only">Trade history table showing your binary and spot trades</caption>
                <thead>
                    <tr class="border-b border-[#1e1e1e]">
                        <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Asset</th>
                        <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Type</th>
                        <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Direction</th>
                        <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Amount</th>
                        <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Leverage</th>
                        <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">
                            Entry <i class="fa-solid fa-arrow-right-long text-[.65rem] text-[#333] mx-0.5"></i> Exit
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Status</th>
                        <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Result</th>
                        <th scope="col" class="px-4 py-3 text-right text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">P/L</th>
                        <th scope="col" class="px-4 py-3 text-right text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Time</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1a1a1a]">
                    @foreach($trades as $trade)
                        <tr data-trade-id="{{ $trade->id }}"
                            class="hover:bg-[#161616] transition-colors cursor-pointer"
                            onclick="window.location='{{ route('user.trades.show', $trade->id) }}'"
                            role="link"
                            tabindex="0"
                            aria-label="View trade {{ $trade->asset_name }}">
                            {{-- Asset --}}
                            <td class="px-4 py-3">
                                @include('user.trades.partials.asset-cell', ['trade' => $trade])
                            </td>
                            {{-- Type / Demo --}}
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1">
                                    <span class="inline-flex items-center px-1.5 py-0.5 text-[10px] font-semibold rounded-[6px] {{ ($trade->trade_type ?? 'binary') === 'binary' ? 'bg-[rgba(0,212,156,.1)] text-acc' : 'bg-[rgba(74,108,247,.1)] text-blue2' }}">
                                        {{ ucfirst($trade->trade_type ?? 'binary') }}
                                    </span>
                                    @if($trade->is_demo)
                                        <span class="inline-flex items-center px-1.5 py-0.5 text-[10px] font-semibold rounded-[6px] bg-[rgba(245,197,66,.08)] text-[#f5c542]">DEMO</span>
                                    @endif
                                </div>
                            </td>
                            {{-- Direction --}}
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-1 text-[.75rem] font-semibold uppercase {{ $trade->action === 'buy' ? 'text-grn' : 'text-red2' }}">
                                    <i class="fa-solid {{ $trade->action === 'buy' ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }} text-[.7rem]"></i>
                                    {{ $trade->action }}
                                </span>
                            </td>
                            {{-- Amount --}}
                            <td class="px-4 py-3 text-white font-medium font-sora text-[.88rem]">@money($trade->amount)</td>
                            {{-- Leverage --}}
                            <td class="px-4 py-3">
                                <span class="px-1.5 py-0.5 text-[.72rem] font-medium rounded-[6px] bg-[#1a1a1a] text-[#aaa]">{{ $trade->leverage }}x</span>
                            </td>
                            {{-- Entry → Exit --}}
                            <td class="px-4 py-3 text-[.82rem]">
                                @php
                                    $entryStr = $trade->entry_price ? \App\Helpers\CurrencyHelper::formatForUser($trade->entry_price) : '—';
                                    $exitStr = $trade->exit_price ? \App\Helpers\CurrencyHelper::formatForUser($trade->exit_price) : '—';
                                    $priceGain = $trade->exit_price && $trade->entry_price
                                        ? ($trade->action === 'buy'
                                            ? $trade->exit_price >= $trade->entry_price
                                            : $trade->exit_price <= $trade->entry_price)
                                        : null;
                                @endphp
                                <span class="font-sora text-[#aaa]">{{ $entryStr }}</span>
                                <i class="fa-solid fa-arrow-right-long text-[.65rem] text-[#333] mx-0.5"></i>
                                <span class="font-sora {{ $priceGain === true ? 'text-grn' : ($priceGain === false ? 'text-red2' : 'text-[#aaa]') }}">{{ $exitStr }}</span>
                            </td>
                            {{-- Status --}}
                            <td class="px-4 py-3 trade-status">
                                @if($trade->status === 'closed')
                                    <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-medium rounded-full bg-[#1a1a1a] text-[#444]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#444] mr-1.5" aria-hidden="true"></span>
                                        Closed
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-medium rounded-full bg-[rgba(0,212,156,.1)] text-acc">
                                        <span class="w-1.5 h-1.5 rounded-full bg-acc mr-1.5 animate-pulse" aria-hidden="true"></span>
                                        Open
                                    </span>
                                @endif
                            </td>
                            {{-- Result --}}
                            <td class="px-4 py-3 trade-result">
                                @if($trade->result === 'WIN')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-medium rounded-full bg-[rgba(0,212,124,.1)] text-grn">
                                        <i class="fa-solid fa-arrow-trend-up text-[9px]"></i>
                                        WIN
                                    </span>
                                @elseif($trade->result === 'LOSS')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-medium rounded-full bg-[rgba(255,69,96,.1)] text-red2">
                                        <i class="fa-solid fa-arrow-trend-down text-[9px]"></i>
                                        LOSS
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-medium rounded-full bg-[rgba(245,197,66,.08)] text-[#f5c542]">
                                        <i class="fa-solid fa-clock text-[9px]"></i>
                                        PENDING
                                    </span>
                                @endif
                            </td>
                            {{-- P/L --}}
                            <td class="px-4 py-3 text-right trade-profit">
                                @include('user.trades.partials.pnl-display', ['value' => $trade->profit_loss])
                            </td>
                            {{-- Time --}}
                            <td class="px-4 py-3 text-right text-[.72rem]">
                                @if($trade->status === 'closed')
                                    <span class="text-[#444]" title="{{ \Carbon\Carbon::parse($trade->created_at)->format('Y-m-d H:i:s') }}">
                                        {{ \Carbon\Carbon::parse($trade->created_at)->diffForHumans() }}
                                    </span>
                                    @if($trade->settled_by)
                                        <span class="block text-[10px] text-[#333] mt-0.5">by {{ ucfirst($trade->settled_by) }}</span>
                                    @endif
                                @elseif(($trade->trade_type ?? 'binary') === 'spot')
                                    @if($trade->close_requested_at)
                                        <span class="text-[#f5c542] font-medium">Close Pending</span>
                                    @else
                                        <span class="text-[#333] italic">No expiry</span>
                                    @endif
                                @elseif($trade->expires_at)
                                    <span class="countdown-timer text-[#f5c542] font-sora font-medium" data-expiry="{{ \Carbon\Carbon::parse($trade->expires_at)->timestamp }}" aria-live="polite"></span>
                                @else
                                    <span class="text-[#444]">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Mobile Cards (hidden on desktop) --}}
    <div class="md:hidden space-y-[9px]">
        @foreach($trades as $trade)
            @include('user.trades.partials.trade-card-mobile', ['trade' => $trade])
        @endforeach
    </div>
@else
    @include('user.trades.partials.empty-state', [
        'icon' => 'chart-bar',
        'title' => 'No trades found',
        'message' => request()->hasAny(['type', 'status', 'demo', 'search'])
            ? 'No trades match your current filters. Try adjusting or clearing your filters.'
            : 'You haven\'t placed any trades yet. Start trading to see your history here.',
        'actionUrl' => request()->hasAny(['type', 'status', 'demo', 'search'])
            ? route('user.trades.history')
            : route('trade'),
        'actionLabel' => request()->hasAny(['type', 'status', 'demo', 'search'])
            ? 'Clear Filters'
            : 'Place a Trade',
    ])
@endif
