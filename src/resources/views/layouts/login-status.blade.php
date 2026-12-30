{{-- 青い帯の右側:ログインしているかどうか --}}
<div class="d-flex align-items-center gap-2 text-white">
    @auth
        <span>🟢 {{ auth()->user()->name }}さん ログイン中</span>
        <form method="POST" action="/logout" class="m-0">
            @csrf
            <button type="submit" name="from" value="blog" class="btn btn-outline-light btn-sm">ログアウト</button>
        </form>
    @else
        <span>⚪ ログインしていません</span>
        <a href="/login?from=blog" class="btn btn-light btn-sm">ログイン</a>
    @endauth
</div>
