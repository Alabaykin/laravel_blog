@props(['pages'])

@if ($pages->hasPages())
    <nav class="pagination" aria-label="Страницы">
        @if ($pages->previousPageUrl())
            <a class="button secondary" href="{{ $pages->previousPageUrl() }}">← Назад</a>
        @endif
        <span>{{ $pages->currentPage() }} / {{ $pages->lastPage() }}</span>
        @if ($pages->nextPageUrl())
            <a class="button secondary" href="{{ $pages->nextPageUrl() }}">Далее →</a>
        @endif
    </nav>
@endif
