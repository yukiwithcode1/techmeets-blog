@extends('layouts.blog')

@section('content')
    <h1>{{ $product->name }}</h1>
    <table class="table table-bordered bg-white">
        <tr>
            <th>値段</th>
            <td>{{ $product->price }}円</td>
        </tr>
        <tr>
            <th>在庫数</th>
            <td>{{ $product->stock }}</td>
        </tr>
        <tr>
            <th>カテゴリ</th>
            <td>{{ $product->category }}</td>
        </tr>
        <tr>
            <th>説明</th>
            <td>{{ $product->description }}</td>
        </tr>
    </table>
    <a href="/products/{{ $product->id }}/edit" class="btn btn-primary">編集する</a>
    <form method="POST" action="/products/{{ $product->id }}/delete" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-danger">削除する</button>
    </form>
    <p class="mt-3"><a href="/products">一覧にもどる</a></p>
@endsection