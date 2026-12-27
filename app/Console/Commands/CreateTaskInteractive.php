<?php

namespace App\Console\Commands;

use App\Events\TaskCreated;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateTaskInteractive extends Command
{
    protected $signature = 'tasks:create-interactive';

    protected $description = 'Інтерактивне створення нової задачі';

    public function handle(): int
    {
        $defaultProjectId = Project::query()->value('id');
        $defaultUserId = User::query()->value('id');

        $title = $this->ask('Введіть назву задачі');
        $description = $this->ask('Введіть опис задачі (необов’язково)');
        $projectId = $this->ask('Введіть ID проєкту', $defaultProjectId ? (string) $defaultProjectId : null);
        $authorId = $this->ask('Введіть ID автора', $defaultUserId ? (string) $defaultUserId : null);
        $dueDate = $this->ask('Введіть дедлайн (YYYY-MM-DD, необов’язково)');
        $assignedTo = $this->ask('Введіть ID виконавця (необов’язково)');
        $status = $this->choice('Оберіть статус задачі', ['new', 'in_progress', 'done'], 0);

        $data = [
            'title' => trim((string) $title),
            'description' => $description !== null && trim($description) !== '' ? trim($description) : null,
            'project_id' => $projectId !== null && trim((string) $projectId) !== '' ? trim((string) $projectId) : null,
            'author_id' => $authorId !== null && trim((string) $authorId) !== '' ? trim((string) $authorId) : null,
            'assigned_to' => $assignedTo !== null && trim((string) $assignedTo) !== '' ? trim((string) $assignedTo) : null,
            'due_date' => $dueDate !== null && trim($dueDate) !== '' ? trim($dueDate) : null,
            'status' => $status,
        ];

        $validator = Validator::make($data, [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'author_id' => ['required', 'integer', 'exists:users,id'],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
            'due_date' => ['nullable', 'date'],
            'status' => ['required', 'in:new,in_progress,done'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $validated = $validator->validated();

        $this->table(
            ['Поле', 'Значення'],
            [
                ['Назва', $validated['title']],
                ['Опис', $validated['description'] ?? '—'],
                ['ID проєкту', $validated['project_id']],
                ['ID автора', $validated['author_id']],
                ['ID виконавця', $validated['assigned_to'] ?? '—'],
                ['Дедлайн', $validated['due_date'] ?? '—'],
                ['Статус', $validated['status']],
            ]
        );

        if (! $this->confirm('Зберегти цю задачу?', true)) {
            $this->warn('Створення задачі скасовано.');

            return self::SUCCESS;
        }

        $task = Task::create($validated);

        // TaskObserver сработает автоматически, а TaskCreated вызываем явно
        TaskCreated::dispatch($task);

        $this->info("Задачу успішно створено! ID: {$task->id}");

        return self::SUCCESS;
    }
}