@extends('layouts.blog')

@section('content')
    <h1>商品を直す</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="/products/{{ $product->id }}/update">
        @csrf
        <div class="mb-3">
            <label class="form-label">商品名</label>
            <input type="text" name="name" class="form-control" value="{{ $product->name }}">
        </div>
        <div class="mb-3">
            <label class="form-label">値段(円)</label>
            <input type="number" name="price" class="form-control" value="{{ $product->price }}">
        </div>
        <div class="mb-3">
            <label class="form-label">説明</label>
            <textarea name="description" rows="4" class="form-control">{{ $product->description }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">在庫数</label>
            <input type="number" name="stock" class="form-control" value="{{ $product->stock }}">
        </div>
        <div class="mb-3">
            <label class="form-label">カテゴリ</label>
            <input type="text" name="category" class="form-control" value="{{ $product->category }}">
        </div>
        <button type="submit" class="btn btn-primary">直す</button>
    </form>
    <p class="mt-3"><a href="/products/{{ $product->id }}">もどる</a></p>
@endsection