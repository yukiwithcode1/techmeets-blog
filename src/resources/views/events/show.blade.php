@extends('layouts.blog')

@section('content')
    @if (session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif
    <h1>{{ $event->name }}</h1>
    <table class="table table-bordered bg-white">
        <tr>
            <th>開催日</th>
            <td>{{ $event->event_date }}</td>
        </tr>
        <tr>
            <th>場所</th>
            <td>{{ $event->place }}</td>
        </tr>
        <tr>
            <th>説明</th>
            <td>{{ $event->description }}</td>
        </tr>
    </table>

    <h2 class="mt-4">このイベントを予約する</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="/events/{{ $event->id }}/reserve">
        @csrf
        <div class="mb-3">
            <label class="form-label">名前</label>
            <input type="text" name="name" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">メール</label>
            <input type="email" name="email" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">人数</label>
            <input type="number" name="people" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">日時</label>
            <input type="datetime-local" name="reserved_at" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">予約する</button>
    </form>

    <p class="mt-3"><a href="/events">一覧にもどる</a></p>
@endsection