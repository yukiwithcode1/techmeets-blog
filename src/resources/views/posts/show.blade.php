@extends('layouts.blog')

@section('content')
    <h1>{{ $post->title }}</h1>
    <p>
        <span class="badge bg-secondary">{{ $post->category }}</span>
    </p>
    @if ($post->image_path)
        <p><img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" class="img-fluid rounded" style="max-height: 480px"></p>
    @endif
    <p>{{ $post->content }}</p>

    @include("posts.like")

    @if (auth()->check() && $post->user_id === auth()->id())
        <a href="/posts/{{ $post->id }}/edit" class="btn btn-primary">直す</a>

        <form method="POST" action="/posts/{{ $post->id }}/delete" class="d-inline" onsubmit="return confirm('本当に消しますか?')">
            @csrf
            <button type="submit" class="btn btn-danger">消す</button>
        </form>
    @endif

    @auth
        <form method="POST" action="{{ route('supports.create', $post->id) }}" class="mt-3">
            @csrf
            @error('payment')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
            <button type="submit" class="btn btn-outline-secondary btn-sm rounded-pill">☕ 応援する(500円)</button>
        </form>
    @endauth

    <p class="mt-3"><a href="/posts">一覧にもどる</a></p>

    <hr>

    <h2 class="h4">コメント({{ $comments->count() }}件)</h2>

    @foreach ($comments as $comment)
        <div class="border rounded p-2 mb-2">
            <p class="mb-1">{{ $comment->body }}</p>
            <small class="text-muted">{{ $comment->user->name }} / {{ $comment->created_at }}</small>

            @if ($comment->user_id === auth()->id())
                <form method="POST" action="/comments/{{ $comment->id }}/delete" class="d-inline" onsubmit="return confirm('このコメントを消しますか?')">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm ms-2">削除</button>
                </form>
            @endif
        </div>
    @endforeach

    @auth
        @if ($errors->has('body'))
            <div class="alert alert-danger">
                @foreach ($errors->get('body') as $error)
                    <p class="mb-0">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="/posts/{{ $post->id }}/comments" class="mt-3">
            @csrf
            <div class="mb-2">
                <textarea name="body" rows="3" class="form-control" placeholder="コメントを書く"></textarea>
            </div>
            <button type="submit" class="btn btn-success">コメントする</button>
        </form>
    @endauth

    @guest
        <p class="mt-3"><a href="/login">ログイン</a>するとコメントを書けます</p>
    @endguest
@endsection