{{-- 記事をさがす・並べかえる --}}
<form method="GET" action="/posts" class="row g-2 mb-3">
    <div class="col-12 col-sm">
        <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="記事をさがす" aria-label="記事をさがす">
    </div>
    <div class="col-auto">
        <select name="sort" class="form-select" aria-label="並び順" onchange="this.form.submit()">
            <option value="new" @selected($sort === 'new')>新しい順</option>
            <option value="popular" @selected($sort === 'popular')>人気順</option>
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">さがす</button>
    </div>
</form>

@if ($search !== '')
    <p>「{{ $search }}」の記事:{{ $posts->total() }}件 <a href="/posts">全部の記事にもどる</a></p>
@endif

@if ($posts->isEmpty())
    <p class="text-muted">記事が見つかりませんでした</p>
@endif
