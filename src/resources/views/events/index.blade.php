@extends('layouts.blog')

@section('content')
    <h1>イベントの一覧</h1>
    <table class="table table-bordered bg-white">
        <tr>
            <th>イベント名</th>
            <th>開催日</th>
            <th>場所</th>
        </tr>
        @foreach ($events as $event)
            <tr>
                <td><a href="/events/{{ $event->id }}">{{ $event->name }}</a></td>
                <td>{{ $event->event_date }}</td>
                <td>{{ $event->place }}</td>
            </tr>
        @endforeach
    </table>
@endsection