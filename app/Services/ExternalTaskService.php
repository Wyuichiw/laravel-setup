<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class ExternalTaskService
{
    private string $baseUrl = 'https://jsonplaceholder.typicode.com';

    public function getExternalTasks(): array
    {
        $url = "{$this->baseUrl}/todos";

        try {
            $response = Http::timeout(5)->get($url);

            if ($response->successful()) {
                $json = $response->json();
                $data = is_array($json) ? $json : [];

                Log::info('[ExternalTaskService] Fetched external tasks', [
                    'url' => $url,
                    'status' => $response->status(),
                    'count' => count($data),
                ]);

                return [
                    'success' => true,
                    'status' => $response->status(),
                    'data' => $data,
                ];
            }

            if ($response->failed()) {
                Log::error('[ExternalTaskService] Failed to fetch external tasks', [
                    'url' => $url,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return [
                    'success' => false,
                    'status' => $response->status(),
                    'error' => 'Не вдалося отримати список зовнішніх задач.',
                ];
            }
        } catch (ConnectionException $e) {
            Log::error('[ExternalTaskService] Connection error while fetching external tasks', [
                'url' => $url,
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 504,
                'error' => 'Помилка підключення або таймаут зовнішнього API.',
            ];
        } catch (Throwable $e) {
            Log::error('[ExternalTaskService] Unexpected error while fetching external tasks', [
                'url' => $url,
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 502,
                'error' => 'Внутрішня помилка під час звернення до зовнішнього API.',
            ];
        }

        return [
            'success' => false,
            'status' => 502,
            'error' => 'Неочікувана відповідь від зовнішнього API.',
        ];
    }

    public function getExternalTaskById(int|string $id): array
    {
        $url = "{$this->baseUrl}/todos/{$id}";

        try {
            $response = Http::timeout(5)->get($url);

            if ($response->successful()) {
                $data = $response->json();

                Log::info('[ExternalTaskService] Fetched external task by ID', [
                    'url' => $url,
                    'task_id' => $id,
                    'status' => $response->status(),
                ]);

                return [
                    'success' => true,
                    'status' => $response->status(),
                    'data' => $data,
                ];
            }

            if ($response->failed()) {
                Log::error('[ExternalTaskService] Failed to fetch external task by ID', [
                    'url' => $url,
                    'task_id' => $id,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return [
                    'success' => false,
                    'status' => $response->status(),
                    'error' => $response->status() === 404
                        ? "Зовнішню задачу з ID {$id} не знайдено."
                        : "Не вдалося отримати зовнішню задачу з ID {$id}.",
                ];
            }
        } catch (ConnectionException $e) {
            Log::error('[ExternalTaskService] Connection error while fetching external task by ID', [
                'url' => $url,
                'task_id' => $id,
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 504,
                'error' => 'Помилка підключення або таймаут зовнішнього API.',
            ];
        } catch (Throwable $e) {
            Log::error('[ExternalTaskService] Unexpected error while fetching external task by ID', [
                'url' => $url,
                'task_id' => $id,
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 502,
                'error' => 'Внутрішня помилка під час звернення до зовнішнього API.',
            ];
        }

        return [
            'success' => false,
            'status' => 502,
            'error' => 'Неочікувана відповідь від зовнішнього API.',
        ];
    }

    public function sendTaskData(array $data): array
    {
        $url = "{$this->baseUrl}/todos";

        $payload = [
            'title' => $data['title'],
            'completed' => (bool) $data['completed'],
            'userId' => (int) $data['userId'],
        ];

        try {
            $response = Http::timeout(5)->post($url, $payload);

            if ($response->successful()) {
                $responseData = $response->json();

                Log::info('[ExternalTaskService] Sent task data to external API', [
                    'url' => $url,
                    'status' => $response->status(),
                    'payload' => $payload,
                    'response_id' => is_array($responseData) ? ($responseData['id'] ?? null) : null,
                ]);

                return [
                    'success' => true,
                    'status' => $response->status(),
                    'data' => $responseData,
                ];
            }

            if ($response->failed()) {
                Log::error('[ExternalTaskService] Failed to send task data to external API', [
                    'url' => $url,
                    'status' => $response->status(),
                    'payload' => $payload,
                    'body' => $response->body(),
                ]);

                return [
                    'success' => false,
                    'status' => $response->status(),
                    'error' => 'Не вдалося експортувати задачу на зовнішній сервер.',
                ];
            }
        } catch (ConnectionException $e) {
            Log::error('[ExternalTaskService] Connection error while sending task data', [
                'url' => $url,
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 504,
                'error' => 'Помилка підключення або таймаут зовнішнього API.',
            ];
        } catch (Throwable $e) {
            Log::error('[ExternalTaskService] Unexpected error while sending task data', [
                'url' => $url,
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 502,
                'error' => 'Внутрішня помилка під час звернення до зовнішнього API.',
            ];
        }

        return [
            'success' => false,
            'status' => 502,
            'error' => 'Неочікувана відповідь від зовнішнього API.',
        ];
    }
}