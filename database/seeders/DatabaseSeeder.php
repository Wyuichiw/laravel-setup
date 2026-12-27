<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Создаём 3 тестовых пользователей
        $users = User::factory(3)->create();
        $statuses = ['new', 'in_progress', 'done'];

        // 2. Для каждого пользователя — 2 проекта
        foreach ($users as $user) {
            $projects = Project::factory(2)->create([
                'user_id' => $user->id,
            ]);

            // 3. Для каждого проекта — 5 задач со статусами new, in_progress, done
            foreach ($projects as $project) {
                for ($i = 0; $i < 5; $i++) {
                    $task = Task::factory()->create([
                        'project_id' => $project->id,
                        'author_id' => $user->id,
                        'assigned_to' => $users->random()->id,
                        'status' => $statuses[$i % count($statuses)],
                    ]);

                    // 4. По 2–3 комментария от разных пользователей
                    $commentCount = rand(2, 3);
                    $commenters = $users->shuffle()->take($commentCount);

                    foreach ($commenters as $commenter) {
                        Comment::factory()->create([
                            'task_id' => $task->id,
                            'user_id' => $commenter->id,
                        ]);
                    }
                }
            }
        }
    }
}