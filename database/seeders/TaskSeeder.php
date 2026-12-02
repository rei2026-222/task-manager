<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $category = Category::first();

        if (! $user) {
            return;
        }

        Task::create([
            'user_id' => $user->id,
            'category_id' => $category?->id,
            'title' => 'テストタスク',
            'description' => 'API確認用のタスクです',
            'priority' => 1,
        ]);
    }
}