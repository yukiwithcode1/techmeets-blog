@extends('layouts.blog')

@section('content')
    <div class="text-center py-5">
        <p class="display-1">🎉</p>
        <h1>応援ありがとうございました</h1>
        <p class="fs-4">「{{ $support->post->title }}」に {{ number_format($support->amount) }}円</p>
        <a href="/posts/{{ $support->post_id }}" class="btn btn-primary">記事にもどる</a>
    </div>
@endsection
