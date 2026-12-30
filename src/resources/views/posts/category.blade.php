{{-- カテゴリーの札(色は Post.php の categoryColor で決める) --}}
<span class="badge fs-6 fw-semibold" style="background-color: {{ $post->categoryColor() }}">{{ $post->category }}</span>
