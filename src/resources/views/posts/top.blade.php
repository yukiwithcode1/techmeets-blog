{{-- 人気の記事。かかった時間は、自分の Mac の中だけで見せる --}}
<div class="border rounded bg-white p-3 mb-3">
    <strong>🏆 人気の記事</strong>
    @if (app()->isLocal())
        <span class="badge text-bg-warning">⏱ {{ $topTime }} ミリ秒</span>
    @endif
    <ol class="mb-0 mt-2">
        @foreach ($topPosts as $top)
            <li><a href="/posts/{{ $top['id'] }}">{{ $top['title'] }}</a> <span class="text-danger">♥ {{ $top['likes_count'] }}</span></li>
        @endforeach
    </ol>
</div>
