@if ($paginator->hasPages())
<nav class="pagination">
    @if ($paginator->onFirstPage())
        <span class="disabled"><span>&laquo; Sebelumnya</span></span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}">&laquo; Sebelumnya</a>
    @endif

    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}">Selanjutnya &raquo;</a>
    @else
        <span class="disabled"><span>Selanjutnya &raquo;</span></span>
    @endif
</nav>
@endif
