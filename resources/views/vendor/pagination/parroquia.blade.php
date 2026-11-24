@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Paginación" class="flex flex-col items-center justify-between gap-3 text-sm sm:flex-row">
        <p class="text-cafe-medio">
            Mostrando <span class="font-semibold">{{ $paginator->firstItem() }}</span> a <span class="font-semibold">{{ $paginator->lastItem() }}</span>
            de <span class="font-semibold">{{ $paginator->total() }}</span>
        </p>
        <ul class="flex flex-wrap items-center gap-1">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="rounded-md px-3 py-1.5 text-cafe-claro/60">‹ Anterior</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-md px-3 py-1.5 text-cafe hover:bg-beige">‹ Anterior</a>
                @endif
            </li>
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="px-2 text-cafe-claro">{{ $element }}</span></li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="rounded-md bg-cafe px-3 py-1.5 font-semibold text-crema">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="rounded-md px-3 py-1.5 text-cafe hover:bg-beige" aria-label="Ir a la página {{ $page }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-md px-3 py-1.5 text-cafe hover:bg-beige">Siguiente ›</a>
                @else
                    <span class="rounded-md px-3 py-1.5 text-cafe-claro/60">Siguiente ›</span>
                @endif
            </li>
        </ul>
    </nav>
@endif
