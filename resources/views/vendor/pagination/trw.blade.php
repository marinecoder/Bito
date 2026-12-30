@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between gap-3 flex-wrap">

        {{-- Result summary --}}
        <div class="text-[#555] text-[.72rem]">
            @if ($paginator->total() > 0)
                Showing <span class="text-[#aaa] font-medium">{{ $paginator->firstItem() }}</span>
                to <span class="text-[#aaa] font-medium">{{ $paginator->lastItem() }}</span>
                of <span class="text-[#aaa] font-medium">{{ $paginator->total() }}</span>
            @endif
        </div>

        {{-- Pager pills --}}
        <div class="flex items-center gap-1.5">
            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}"
                      class="inline-flex items-center justify-center h-8 min-w-8 px-2.5 rounded-[8px] bg-[#0d0d0d] border border-[#1e1e1e] text-[#333] text-[.75rem] cursor-not-allowed">
                    <i class="fa-solid fa-chevron-left text-[.7rem]"></i>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('pagination.previous') }}"
                   class="inline-flex items-center justify-center h-8 min-w-8 px-2.5 rounded-[8px] bg-[#111] border border-[#1e1e1e] text-[#aaa] text-[.75rem] hover:border-[#2a2a2a] hover:text-white transition-colors">
                    <i class="fa-solid fa-chevron-left text-[.7rem]"></i>
                </a>
            @endif

            {{-- Page Numbers --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span aria-disabled="true"
                          class="inline-flex items-center justify-center h-8 min-w-8 px-1 text-[#444] text-[.78rem]">{{ $element }}</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="inline-flex items-center justify-center h-8 min-w-8 px-2.5 rounded-[8px] bg-[rgba(74,108,247,.12)] border border-[rgba(74,108,247,.5)] text-blue2 text-[.75rem] font-medium font-sora">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="{{ __('Go to page :page', ['page' => $page]) }}"
                               class="inline-flex items-center justify-center h-8 min-w-8 px-2.5 rounded-[8px] bg-[#111] border border-[#1e1e1e] text-[#aaa] text-[.75rem] font-sora hover:border-[#2a2a2a] hover:text-white transition-colors">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('pagination.next') }}"
                   class="inline-flex items-center justify-center h-8 min-w-8 px-2.5 rounded-[8px] bg-[#111] border border-[#1e1e1e] text-[#aaa] text-[.75rem] hover:border-[#2a2a2a] hover:text-white transition-colors">
                    <i class="fa-solid fa-chevron-right text-[.7rem]"></i>
                </a>
            @else
                <span aria-disabled="true" aria-label="{{ __('pagination.next') }}"
                      class="inline-flex items-center justify-center h-8 min-w-8 px-2.5 rounded-[8px] bg-[#0d0d0d] border border-[#1e1e1e] text-[#333] text-[.75rem] cursor-not-allowed">
                    <i class="fa-solid fa-chevron-right text-[.7rem]"></i>
                </span>
            @endif
        </div>
    </nav>
@endif
