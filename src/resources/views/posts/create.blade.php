@extends('layouts.blog')

@section('content')
    <h1>記事を書く</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="/posts" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">タイトル</label>
            <input type="text" name="title" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">カテゴリー</label>
            <input type="text" name="category" class="form-control" placeholder="例:日記">
        </div>
        <div class="mb-3">
            <label class="form-label">本文</label>
            <textarea name="content" rows="5" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">画像(なくてもよい。JPG か PNG、5MB まで)</label>
            <input type="file" name="image" class="form-control" accept="image/jpeg,image/png">
        </div>
        <button type="submit" class="btn btn-success">投稿する</button>
    </form>
    <p class="mt-3"><a href="/posts">一覧にもどる</a></p>
@endsection