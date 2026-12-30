{{-- いいねボタン --}}
<form method="POST" action="/posts/{{ $post->id }}/like" class="mb-3">
    @csrf
    <button type="submit" class="btn btn-outline-danger rounded-pill">
        {{ $post->isLikedBy(auth()->user()) ? '♥' : '♡' }} いいね {{ $post->likes()->count() }}
    </button>
</form>
