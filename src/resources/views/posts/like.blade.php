{{-- いいねボタン(動きは public/js/like.js) --}}
<form method="POST" action="/posts/{{ $post->id }}/like" class="mb-3 js-like">
    @csrf
    <button type="submit" class="btn btn-outline-danger rounded-pill position-relative">
        <span class="js-heart d-inline-block">{{ $post->isLikedBy(auth()->user()) ? '♥' : '♡' }}</span>
        <span class="js-count">いいね {{ $post->likes()->count() }}</span>
    </button>
</form>
<script src="/js/like.js" defer></script>
