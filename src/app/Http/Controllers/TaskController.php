<?php

namespace App\Http\Controllers;

use App\Repositories\TaskRepository;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // 倉庫番と段取り係をください(DI)
    public function __construct(
        private TaskRepository $taskRepository,
        private TaskService $taskService
    ) {
    }

    // 一覧:自分のタスクだけ
    public function index()
    {
        $tasks = $this->taskRepository->getByUser(auth()->id());
        return view('tasks.index', ['tasks' => $tasks]);
    }

    // 追加
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
        ], [
            'title.required' => 'やることを入れてください',
        ]);
        $validated['user_id'] = auth()->id();
        $this->taskService->addTask($validated);
        return redirect('/tasks');
    }

    // 完了の切り替え:自分のタスクの中から探す
    public function update($id)
    {
        $task = $this->taskRepository->findForUser($id, auth()->id());
        $this->taskService->toggleTask($task);
        return redirect('/tasks');
    }

    // 削除:自分のタスクの中から探す
    public function destroy($id)
    {
        $task = $this->taskRepository->findForUser($id, auth()->id());
        $this->taskService->deleteTask($task);
        return redirect('/tasks');
    }
}
