@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between gap-3">
        @if ($paginator->onFirstPage())
            <span
                class="inline-flex items-center rounded-lg border border-gray-200 dark:border-slate-700 px-4 py-2 text-sm text-gray-400 dark:text-gray-500">
                Previous
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                class="inline-flex items-center rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-200 hover:border-blue-400 dark:hover:border-blue-500 transition-colors">
                Previous
            </a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                class="inline-flex items-center rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-200 hover:border-blue-400 dark:hover:border-blue-500 transition-colors">
                Next
            </a>
        @else
            <span
                class="inline-flex items-center rounded-lg border border-gray-200 dark:border-slate-700 px-4 py-2 text-sm text-gray-400 dark:text-gray-500">
                Next
            </span>
        @endif
    </nav>
@endif
