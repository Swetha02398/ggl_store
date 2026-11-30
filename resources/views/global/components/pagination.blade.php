@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-col sm:flex-row items-center justify-between sm:justify-end gap-3 py-2 w-full max-w-full">
        {{-- Mobile Compact View (< sm) --}}
        <div class="flex sm:hidden items-center justify-between w-full gap-2 px-1">
            @if ($paginator->onFirstPage())
                <span class="px-3 py-1.5 text-xs font-semibold text-[#8F998A] bg-[#F8F7F1] border border-[#E5D5A5]/60 rounded-lg cursor-not-allowed select-none flex items-center gap-1" aria-disabled="true">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    <span>{{ __('Prev') }}</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-3 py-1.5 text-xs font-semibold text-[#292D27] hover:text-[#174D35] bg-white border border-[#E5D5A5] hover:bg-[#EEF3ED] hover:border-[#174D35] rounded-lg transition flex items-center gap-1 shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    <span>{{ __('Prev') }}</span>
                </a>
            @endif

            <span class="text-xs font-bold text-[#174D35] px-3 py-1 bg-[#EEF3ED] border border-[#E5D5A5] rounded-lg font-mono">
                {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-3 py-1.5 text-xs font-semibold text-[#292D27] hover:text-[#174D35] bg-white border border-[#E5D5A5] hover:bg-[#EEF3ED] hover:border-[#174D35] rounded-lg transition flex items-center gap-1 shadow-xs">
                    <span>{{ __('Next') }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            @else
                <span class="px-3 py-1.5 text-xs font-semibold text-[#8F998A] bg-[#F8F7F1] border border-[#E5D5A5]/60 rounded-lg cursor-not-allowed select-none flex items-center gap-1" aria-disabled="true">
                    <span>{{ __('Next') }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </span>
            @endif
        </div>

        {{-- Desktop Numbered View (>= sm) --}}
        <div class="hidden sm:inline-flex items-center gap-1.5 shadow-sm">
            {{-- Previous Page Link (Arrow) --}}
            @if ($paginator->onFirstPage())
                <span class="w-8 h-8 flex items-center justify-center text-xs font-semibold text-[#8F998A] bg-[#F8F7F1] border border-[#E5D5A5]/60 rounded-lg cursor-not-allowed select-none" aria-disabled="true" aria-label="Previous">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="w-8 h-8 flex items-center justify-center text-xs font-semibold text-[#292D27] hover:text-[#174D35] bg-white border border-[#E5D5A5] hover:bg-[#EEF3ED] hover:border-[#174D35] rounded-lg transition" aria-label="Previous">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="w-8 h-8 flex items-center justify-center text-xs font-bold text-[#174D35] select-none">{{ $element }}</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="pagination-current-page w-8 h-8 flex items-center justify-center text-xs font-bold text-white bg-[#174D35] border border-[#174D35] rounded-lg shadow-sm select-none">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="pagination-page-link w-8 h-8 flex items-center justify-center text-xs font-semibold text-[#292D27] hover:text-[#174D35] bg-white border border-[#E5D5A5] hover:bg-[#EEF3ED] hover:border-[#174D35] rounded-lg transition">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link (Arrow) --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="w-8 h-8 flex items-center justify-center text-xs font-semibold text-[#292D27] hover:text-[#174D35] bg-white border border-[#E5D5A5] hover:bg-[#EEF3ED] hover:border-[#174D35] rounded-lg transition" aria-label="Next">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            @else
                <span class="w-8 h-8 flex items-center justify-center text-xs font-semibold text-[#8F998A] bg-[#F8F7F1] border border-[#E5D5A5]/60 rounded-lg cursor-not-allowed select-none" aria-disabled="true" aria-label="Next">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </span>
            @endif
        </div>
    </nav>
@endif
