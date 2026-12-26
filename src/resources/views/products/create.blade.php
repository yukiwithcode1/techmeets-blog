@extends('layouts.blog')

@section('content')
    <h1>商品を登録する</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="/products">
        @csrf
        <div class="mb-3">
            <label class="form-label">商品名</label>
            <input type="text" name="name" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">値段(円)</label>
            <input type="number" name="price" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">説明</label>
            <textarea name="description" rows="4" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">在庫数</label>
            <input type="number" name="stock" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">カテゴリ</label>
            <input type="text" name="category" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">登録する</button>
    </form>
    <p class="mt-3"><a href="/products">一覧にもどる</a></p>
@endsection