@extends('layouts.blog')

@section('content')
    <h1>記事を直す</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="/posts/{{ $post->id }}/update">
        @csrf
        <div class="mb-3">
            <label class="form-label">タイトル</label>
            <input type="text" name="title" class="form-control" value="{{ $post->title }}">
        </div>
        <div class="mb-3">
            <label class="form-label">カテゴリー</label>
            <input type="text" name="category" class="form-control" value="{{ $post->category }}">
        </div>
        <div class="mb-3">
            <label class="form-label">本文</label>
            <textarea name="content" rows="5" class="form-control">{{ $post->content }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">直す</button>
    </form>
    <p class="mt-3"><a href="/posts/{{ $post->id }}">もどる</a></p>
@endsection