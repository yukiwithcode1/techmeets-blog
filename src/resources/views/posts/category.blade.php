{{-- カテゴリーの札(色は Post.php の categoryColor で決める)。押すと、その種類の記事だけが出る --}}
<a href="/posts?category={{ urlencode($post->category) }}" class="badge fs-6 fw-semibold text-decoration-none text-white" style="background-color: {{ $post->categoryColor() }}">{{ $post->category }}</a>
