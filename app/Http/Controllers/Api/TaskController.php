<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with('category')->get()->map(function (Task $task) {
            return [
                'id' => $task->id,
                'title' => $task->title,
                'priority' => $task->priority,
                'priority_label' => $task->priority_label,
                'category' => $task->category ? [
                    'id' => $task->category->id,
                    'name' => $task->category->name,
                ] : null,
            ];
        });

        return response()->json([
            'data' => $tasks,
        ]);
    }

    public function show(string $id)
    {
        if (! ctype_digit($id)) {
            abort(404);
        }

        $task = Task::with('category')->findOrFail((int) $id);

        return response()->json([
            'data' => [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description,
                'priority' => $task->priority,
                'priority_label' => $task->priority_label,
                'category' => $task->category ? [
                    'id' => $task->category->id,
                    'name' => $task->category->name,
                ] : null,
            ],
        ]);
    }
}