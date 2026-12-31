<?php

namespace App\Services;

use App\Models\Task;
use App\Repositories\TaskRepository;
use Illuminate\Support\Facades\Log;

class TaskService
{
    // 「タスクの倉庫番をください」(DI)
    public function __construct(
        private TaskRepository $taskRepository
    ) {
    }

    // タスクを追加する段取り
    public function addTask(array $data)
    {
        $task = $this->taskRepository->create($data);
        Log::info('タスクを追加しました', ['task_id' => $task->id]);
        return $task;
    }

    // 完了/未完了を切り替える段取り
    public function toggleTask(Task $task)
    {
        $task = $this->taskRepository->toggle($task);
        Log::info('タスクの完了を切り替えました', ['task_id' => $task->id]);
        return $task;
    }

    // タスクを消す段取り
    public function deleteTask(Task $task)
    {
        $taskId = $task->id;
        $this->taskRepository->delete($task);
        Log::info('タスクを削除しました', ['task_id' => $taskId]);
    }
}
