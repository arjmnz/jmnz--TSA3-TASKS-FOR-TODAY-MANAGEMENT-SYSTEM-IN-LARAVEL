<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $today = today();
        $tasks = [
            ['Review Laravel migrations', 'completed', -1],
            ['Prepare database schema', 'completed', -1],
            ['Review class notes', 'pending', 0],
            ['Complete Laravel assessment', 'in progress', 0],
            ['Test the task list page', 'pending', 0],
            ['Update project documentation', 'pending', 1],
            ['Prepare project demonstration', 'pending', 1],
            ['Review submission requirements', 'pending', 1],
        ];

        foreach ($tasks as [$title, $status, $offset]) {
            Task::updateOrCreate(['title' => $title], [
                'status' => $status,
                'task_date' => $today->copy()->addDays($offset)->toDateString(),
            ]);
        }
    }
}
