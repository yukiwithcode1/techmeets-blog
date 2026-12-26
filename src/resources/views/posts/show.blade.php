@extends('layouts.blog')

@section('content')
    <h1>{{ $post->title }}</h1>
    <p>
        <span class="badge bg-secondary">{{ $post->category }}</span>
    </p>
    <p>{{ $post->content }}</p>

    <a href="/posts/{{ $post->id }}/edit" class="btn btn-primary">直す</a>

    <form method="POST" action="/posts/{{ $post->id }}/delete" class="d-inline" onsubmit="return confirm('本当に消しますか?')">
        @csrf
        <button type="submit" class="btn btn-danger">消す</button>
    </form>

    <p class="mt-3"><a href="/posts">一覧にもどる</a></p>
@endsection