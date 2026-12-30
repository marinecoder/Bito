{{-- Portfolio Tab: NFTs --}}

{{-- Stats --}}
<div class="grid grid-cols-2 gap-[9px] mb-[9px]">
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">NFTs Owned</div>
        <div class="font-sora font-bold text-[1.2rem] text-white">{{ $ownedNfts->count() }}</div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Estimated Value</div>
        <div class="font-sora font-bold text-[1.2rem] text-blue2">@money($totalNftValue)</div>
    </div>
    <div class="col-span-2 bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Listed for Sale</div>
        <div class="font-sora font-bold text-[1.2rem] text-grn">{{ $ownedNfts->where('status', 'listed')->count() }}</div>
    </div>
</div>

@if($ownedNfts->count() > 0)
    <div class="grid grid-cols-2 gap-[9px]">
        @foreach($ownedNfts as $nft)
            <a href="{{ route('user.nfts.show', $nft->id) }}" class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden active:opacity-80 transition-opacity">
                <div class="aspect-square bg-[#1a1a1a] overflow-hidden">
                    @if($nft->image)
                        <img src="{{ asset('storage/app/public/' . $nft->image) }}" alt="{{ $nft->name }}" class="w-full h-full object-cover" loading="lazy">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fa-solid fa-gem text-[#333] text-[1.5rem]"></i>
                        </div>
                    @endif
                </div>
                <div class="p-[10px]">
                    <div class="flex items-start justify-between gap-1 mb-1.5">
                        <span class="text-[.8rem] font-medium text-white truncate">{{ $nft->name }}</span>
                        <span class="px-1.5 py-0.5 text-[.6rem] font-semibold rounded-full shrink-0 {{ $nft->status === 'listed' ? 'bg-[rgba(0,212,124,.1)] text-grn' : 'bg-[#1a1a1a] text-[#444]' }}">
                            {{ ucfirst($nft->status) }}
                        </span>
                    </div>
                    <div class="font-sora font-semibold text-[.88rem] text-white">@money($nft->price)</div>
                    @if($nft->category)<div class="text-[.68rem] text-[#444] mt-0.5">{{ $nft->category }}</div>@endif
                </div>
            </a>
        @endforeach
    </div>
@else
    @include('user.trades.partials.empty-state', [
        'icon' => 'gem',
        'title' => 'No NFTs in collection',
        'message' => 'You don\'t own any NFTs yet. Browse the gallery or mint your own.',
        'actionUrl' => route('nft.gallery'),
        'actionLabel' => 'Browse Gallery',
    ])
@endif
