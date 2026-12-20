@extends('layouts.app')

@section('content')
    <h1>記事の一覧</h1>
    <a href="/posts/create" class="btn btn-success mb-3">記事を書く</a>
    @foreach ($posts as $post)
        <h2><a href="/posts/{{ $post->id }}">{{ $post->title }}</a></h2>
        <p>{{ $post->content }}</p>
    @endforeach
@endsection