@if ($paginator->hasPages())
<nav role="navigation" aria-label="Paginación" class="pagination-container">
    <ul class="pagination">
        {{-- Enlace Anterior --}}
        @if ($paginator->onFirstPage())
            <li class="page-item disabled" aria-disabled="true" aria-label="Página anterior">
                <span aria-hidden="true">&laquo;</span>
            </li>
        @else
            <li class="page-item">
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Página anterior">&laquo;</a>
            </li>
        @endif
        {{-- Enlaces de página --}}
        @foreach ($elements as $element)
            {{-- "..." cuando hay salto --}}
            @if (is_string($element))
                <li class="page-item disabled" aria-disabled="true"><span>{{ $element }}</span></li>
            @endif
            {{-- Array de páginas --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li class="page-item active" aria-current="page"><span>{{ $page }}</span></li>
                    @else
                        <li class="page-item"><a href="{{ $url }}">{{ $page }}</a></li>
                    @endif
                @endforeach
            @endif
        @endforeach
        {{-- Enlace Siguiente --}}
        @if ($paginator->hasMorePages())
            <li class="page-item">
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Página siguiente">&raquo;</a>
            </li>
        @else
            <li class="page-item disabled" aria-disabled="true" aria-label="Página siguiente">
                <span aria-hidden="true">&raquo;</span>
            </li>
        @endif
    </ul>
</nav>
@endif
