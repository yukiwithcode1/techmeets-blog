@extends('layouts.blog')

@section('content')
    <h1>タスク一覧</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="/tasks" class="d-flex gap-2 mb-4">
        @csrf
        <input type="text" name="title" class="form-control" placeholder="やることを書く">
        <button type="submit" class="btn btn-success text-nowrap">追加</button>
    </form>

    @if ($tasks->isEmpty())
        <p>タスクはまだありません</p>
    @endif

    <ul class="list-group">
        @foreach ($tasks as $task)
            <li class="list-group-item d-flex align-items-center gap-2">
                @if ($task->is_done)
                    <span class="flex-grow-1 text-decoration-line-through" style="text-decoration-thickness: 2px;">{{ $task->title }}</span>
                @else
                    <span class="flex-grow-1">{{ $task->title }}</span>
                @endif

                <form method="POST" action="/tasks/{{ $task->id }}">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-primary btn-sm">{{ $task->is_done ? '未完了に戻す' : '完了' }}</button>
                </form>

                <form method="POST" action="/tasks/{{ $task->id }}" onsubmit="return confirm('このタスクを消しますか?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">削除</button>
                </form>
            </li>
        @endforeach
    </ul>
@endsection