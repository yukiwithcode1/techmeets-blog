@extends('layouts.blog')

@section('content')
    <h1>商品の一覧</h1>
    <a href="/products/create" class="btn btn-success mb-3">商品を登録する</a>
    <table class="table table-bordered bg-white">
        <tr>
            <th>商品名</th>
            <th>値段</th>
            <th>在庫数</th>
            <th>カテゴリ</th>
        </tr>
        @foreach ($products as $product)
            <tr>
                <td><a href="/products/{{ $product->id }}">{{ $product->name }}</a></td>
                <td>{{ $product->price }}円</td>
                <td>{{ $product->stock }}</td>
                <td>{{ $product->category }}</td>
            </tr>
        @endforeach
    </table>
@endsection