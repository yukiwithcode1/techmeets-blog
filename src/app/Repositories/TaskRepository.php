<?php

namespace App\Repositories;

use App\Models\Task;

class TaskRepository
{
    // その人のタスクを新しい順に
    public function getByUser(int $userId)
    {
        return Task::where('user_id', $userId)->latest()->get();
    }

    // その人のタスクの中から番号で1件(他人のタスクなら404)
    public function findForUser(int $id, int $userId)
    {
        return Task::where('id', $id)->where('user_id', $userId)->firstOrFail();
    }

    // 新しいタスクをしまう
    public function create(array $data)
    {
        $task = new Task();
        $task->title = $data['title'];
        $task->user_id = $data['user_id'];
        $task->save();
        return $task;
    }

    // 完了/未完了を切り替える
    public function toggle(Task $task)
    {
        $task->is_done = ! $task->is_done;
        $task->save();
        return $task;
    }

    // タスクを消す
    public function delete(Task $task)
    {
        return $task->delete();
    }
}
