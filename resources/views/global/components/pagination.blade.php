@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between py-4">
        <div class="flex justify-between flex-1 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="px-4 py-2 text-xs font-medium text-dark-muted bg-dark-surface/50 border border-gold-500/20 rounded-lg opacity-50 cursor-not-allowed">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="px-4 py-2 text-xs font-medium text-gold-300 bg-dark-surface border border-gold-500/40 rounded-lg hover:border-gold-400">Previous</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="ml-3 px-4 py-2 text-xs font-medium text-gold-300 bg-dark-surface border border-gold-500/40 rounded-lg hover:border-gold-400">Next</a>
            @else
                <span class="ml-3 px-4 py-2 text-xs font-medium text-dark-muted bg-dark-surface/50 border border-gold-500/20 rounded-lg opacity-50 cursor-not-allowed">Next</span>
            @endif
        </div>

        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
                <p class="text-xs text-dark-muted">
                    Showing <span class="font-medium text-gold-400">{{ $paginator->firstItem() }}</span> to <span class="font-medium text-gold-400">{{ $paginator->lastItem() }}</span> of <span class="font-medium text-gold-400">{{ $paginator->total() }}</span> results
                </p>
            </div>

            <div>
                <span class="relative z-0 inline-flex shadow-sm rounded-md space-x-1">
                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span class="px-3 py-1.5 text-xs text-dark-muted border border-transparent">{{ $element }}</span>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span class="px-3.5 py-1.5 text-xs font-semibold text-black bg-gold-gradient rounded-md shadow-gold-glow-sm">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="px-3.5 py-1.5 text-xs font-medium text-dark-muted hover:text-gold-300 bg-dark-surface/80 border border-gold-500/20 hover:border-gold-400 rounded-md transition">{{ $page }}</a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach
                </span>
            </div>
        </div>
    </nav>
@endif
