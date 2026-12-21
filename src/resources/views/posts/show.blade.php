@extends('layouts.app')

@section('content')
    <h1>{{ $post->title }}</h1>
    <p>{{ $post->content }}</p>
    <a href="/posts/{{ $post->id }}/edit" class="btn btn-primary">編集する</a>
    <form method="POST" action="/posts/{{ $post->id }}/delete" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-danger">削除する</button>
    </form>
    <p class="mt-3"><a href="/posts">一覧にもどる</a></p>
@endsection