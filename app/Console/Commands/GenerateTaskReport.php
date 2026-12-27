<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class GenerateTaskReport extends Command
{
    protected $signature = 'tasks:report {--project_id=}';

    protected $description = 'Генерує звіт по задачах у вигляді таблиці';

    public function handle(): int
    {
        $projectId = $this->option('project_id');

        $query = Task::query()->orderBy('id');

        if ($projectId !== null && $projectId !== '') {
            if (! ctype_digit((string) $projectId)) {
                $this->warn("Некоректний ID проєкту: {$projectId}.");

                return self::SUCCESS;
            }

            $query->where('project_id', (int) $projectId);
        }

        $tasks = $query->get();

        if ($tasks->isEmpty()) {
            $this->warn(
                $projectId !== null && $projectId !== ''
                    ? "Задачі для проєкту з ID {$projectId} не знайдено."
                    : 'У базі даних немає жодної задачі.'
            );

            return self::SUCCESS;
        }

        $this->info("Знайдено задач: {$tasks->count()}");

        $rows = $tasks->map(fn (Task $task) => [
            $task->id,
            $task->title,
            $task->status,
            $task->due_date?->format('Y-m-d H:i') ?? '—',
        ])->all();

        $this->table(
            ['ID', 'Назва', 'Статус', 'Дедлайн'],
            $rows
        );

        return self::SUCCESS;
    }
}