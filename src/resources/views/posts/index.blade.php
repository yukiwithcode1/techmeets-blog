@extends('layouts.blog')

@section('content')
    <h1>🌅 記事一覧</h1>

    <p><a href="/posts/create" class="btn btn-success">記事を書く</a></p>

    @includeWhen($topPosts !== [], "posts.top")
    @include("posts.search")
    @include("posts.category-filter")

    <table class="table">
        <thead>
            <tr>
                <th>写真</th>
                <th>タイトル</th>
                <th>書いた人</th>
                <th>カテゴリー</th>
                <th>いいね</th>
                <th>コメント</th>
                <th>投稿日</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $post)
                <tr>
                    <td>@include("posts.thumbnail")</td>
                    <td><a href="/posts/{{ $post->id }}">{{ $post->title }}</a></td>
                    <td>{{ $post->user?->name ?? "名前なし" }}</td>
                    <td>@include("posts.category")</td>
                    <td class="text-danger">♥ {{ $post->likes_count }}</td>
                    <td>💬 {{ $post->comments_count }}</td>
                    <td>{{ $post->created_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $posts->links('posts.pagination') }}
@endsection