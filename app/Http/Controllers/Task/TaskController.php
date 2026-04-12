<?php

namespace App\Http\Controllers\Task;

use App\Enums\TaskStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Task\ChangeTaskRequest;
use App\Http\Requests\Task\CreateTaskRequest;
use App\Http\Requests\Task\ShowTasksRequest;
use App\Models\Task;
use App\Services\TaskService;
use App\Traits\ResponseApi;
use \Illuminate\Http\Request;

class TaskController extends Controller
{
    use ResponseApi;

    public function index(ShowTasksRequest $request)
    {
        try {
            $credentials = $request->validated();

            $order    = $credentials["order"]   ?? "";
            $filters  = $credentials["filters"] ?? [];
            $query    = $credentials["query"]  ?? "";

            list($tasks, $statuses) = TaskService::getTasKAndStatuses($order, $filters, $query);

            return view("modules.tasks", compact("tasks", "statuses", "query"));
        } catch (\Throwable $exception) {
            return $this->error($exception->getMessage());
        }
    }

    public function store(CreateTaskRequest $request)
    {
        try {
            Task::create(
                $request->validated()
            );

            return $this->success("Задача создана");
        } catch (\Throwable $exception) {
            return $this->error($exception->getMessage());
        }
    }

    public function show(Task $task)
    {
        $statuses = TaskStatus::onlyValue();

        try {
            return view("modules.task", compact("task", "statuses"));
        }
        catch (\Throwable $exception) {
            return $this->error($exception->getMessage());
        }
    }

    public function update(ChangeTaskRequest $request, Task $task)
    {
        // Добавить задержку обновления. Сначала должен выполниться скрипт, потом только сохраняюся данные
        try {
            $task->update(
                $request->validated()
            );

            return $this->success("Данные в задаче обновлены");
        }
        catch (\Throwable $exception) {
            return $this->error($exception->getMessage());
        }
    }

    public function destroy(Task $task)
    {
        try {
            $task->delete();

            return $this->success("Задача удалена");
        } catch (\Throwable $exception) {
            return $this->error($exception->getMessage());
        }
    }

    public function search(Request $request)
    {
        return Task::search($request->get("search"))->get();
    }
}
