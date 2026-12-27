@extends('layouts.blog')

@section('content')
    <h1>予約の一覧</h1>
    <table class="table table-bordered bg-white">
        <tr>
            <th>イベント</th>
            <th>名前</th>
            <th>メール</th>
            <th>人数</th>
            <th>日時</th>
            <th>操作</th>
        </tr>
        @foreach ($reservations as $reservation)
            <tr>
                <td>{{ \App\Models\Event::find($reservation->event_id)->name }}</td>
                <td>{{ $reservation->name }}</td>
                <td>{{ $reservation->email }}</td>
                <td>{{ $reservation->people }}人</td>
                <td>{{ $reservation->reserved_at }}</td>
                <td>
                    <form method="POST" action="/reservations/{{ $reservation->id }}/cancel" onsubmit="return confirm('この予約をキャンセルしますか?')">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">キャンセル</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
    <p class="mt-3"><a href="/events">イベント一覧へ</a></p>
@endsection