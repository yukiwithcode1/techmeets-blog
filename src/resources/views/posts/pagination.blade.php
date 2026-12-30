{{-- 記事一覧の下:何件目を見ているかと、ページの番号 --}}
@if ($paginator->hasPages())
    <nav class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <p class="small text-muted mb-0">
            全{{ $paginator->total() }}件中 {{ $paginator->firstItem() }}〜{{ $paginator->lastItem() }}件目を表示
        </p>

        <ul class="pagination mb-0">
            <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $paginator->previousPageUrl() ?? '#' }}">前へ</a>
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>
                @else
                    @foreach ($element as $page => $url)
                        <li class="page-item {{ $page == $paginator->currentPage() ? 'active' : '' }}">
                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li class="page-item {{ $paginator->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $paginator->nextPageUrl() ?? '#' }}">次へ</a>
            </li>
        </ul>
    </nav>
@endif
