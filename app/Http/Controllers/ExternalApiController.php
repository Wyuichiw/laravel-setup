<?php

namespace App\Http\Controllers;

use App\Services\ExternalTaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExternalApiController extends Controller
{
    public function index(ExternalTaskService $externalTaskService): JsonResponse
    {
        $result = $externalTaskService->getExternalTasks();

        if (! $result['success']) {
            return response()->json([
                'message' => $result['error'],
            ], $result['status']);
        }

        return response()->json([
            'count' => count($result['data']),
            'data' => $result['data'],
        ], $result['status']);
    }

    public function show(ExternalTaskService $externalTaskService, int $id): JsonResponse
    {
        $result = $externalTaskService->getExternalTaskById($id);

        if (! $result['success']) {
            return response()->json([
                'message' => $result['error'],
            ], $result['status']);
        }

        return response()->json([
            'data' => $result['data'],
        ], $result['status']);
    }

    public function store(Request $request, ExternalTaskService $externalTaskService): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'completed' => ['required', 'boolean'],
            'userId' => ['required', 'integer', 'min:1'],
        ]);

        $result = $externalTaskService->sendTaskData($validated);

        if (! $result['success']) {
            return response()->json([
                'message' => $result['error'],
            ], $result['status']);
        }

        return response()->json([
            'message' => 'Задачу успішно експортовано на зовнішній сервер.',
            'data' => $result['data'],
        ], $result['status']);
    }
}