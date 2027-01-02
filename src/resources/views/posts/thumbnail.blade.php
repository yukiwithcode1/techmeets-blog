{{-- 一覧の小さい写真。上の3件はすぐ読む、4件目からは見える所まで来てから読む --}}
@if ($post->image_path)
    <img src="{{ $post->imageUrl() }}" alt="" width="64" height="48" class="rounded" style="object-fit: cover" loading="{{ $loop->index < 3 ? 'eager' : 'lazy' }}">
@endif
