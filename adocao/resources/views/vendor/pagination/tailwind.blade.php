@if ($paginator->hasPages())
<nav class="flex items-center justify-between border-t border-gray-200 px-4 sm:px-0">
    <div class="flex w-0 flex-1">
        @if ($paginator->onFirstPage())
            <span class="inline-flex items-center border-t-2 border-transparent pt-4 pr-1 text-sm font-medium text-gray-400">
                Anterior
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="inline-flex items-center border-t-2 border-transparent pt-4 pr-1 text-sm font-medium text-orange-500 hover:border-orange-300 hover:text-orange-700">
                Anterior
            </a>
        @endif
    </div>
    <div class="hidden md:-mt-px md:flex">
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="inline-flex items-center border-t-2 border-transparent pt-4 px-4 text-sm font-medium text-gray-500">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="inline-flex items-center border-t-2 border-orange-500 pt-4 px-4 text-sm font-medium text-orange-600">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="inline-flex items-center border-t-2 border-transparent pt-4 px-4 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach
    </div>
    <div class="flex w-0 flex-1 justify-end">
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="inline-flex items-center border-t-2 border-transparent pt-4 pl-1 text-sm font-medium text-orange-500 hover:border-orange-300 hover:text-orange-700">
                Próximo
            </a>
        @else
            <span class="inline-flex items-center border-t-2 border-transparent pt-4 pl-1 text-sm font-medium text-gray-400">
                Próximo
            </span>
        @endif
    </div>
</nav>
@endif
