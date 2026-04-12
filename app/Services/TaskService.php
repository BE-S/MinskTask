<?php

namespace App\Services;

use App\Enums\Order;
use App\Enums\TaskStatus;
use App\Models\Task;

class TaskService
{
    public static function getTasKAndStatuses(string $order, array $filters, string $search = "")
    {
        $tasks = (new Task())->getListWithSearchAndPaginate(
            order: $order,
            filters: $filters,
            search: $search
        );

        $selectedStatuses = array_flip($filters["status"] ?? []);
        $allStatuses = \array_flip(TaskStatus::onlyValue());

        foreach
        (
            $allStatuses
            as
            $key => $value
        )
        {
            $allStatuses[$key] = isset($selectedStatuses[$key]);
        }

        return [
            $tasks,
            $allStatuses,
        ];
    }
}
