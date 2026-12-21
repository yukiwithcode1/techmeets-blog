@extends('layouts.app')

@section('content')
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
    <p class="mt-3"><a href="/events">一覧にもどる</a></p>
@endsection