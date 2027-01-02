{{-- 今、どのカテゴリーだけを見ているか --}}
@if ($category !== "")
    <p>「{{ $category }}」の記事:{{ $posts->total() }}件 <a href="/posts">全部の記事にもどる</a></p>
@endif
