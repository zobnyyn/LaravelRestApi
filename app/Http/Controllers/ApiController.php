<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Throwable;

class ApiController extends Controller
{
    // ...existing code...

    /**
     * Формат успешного ответа
     *
     * @param mixed $data
     * @param string $message
     * @param int $status
     * @param array $meta
     * @return JsonResponse
     */
    protected function success($data = null, string $message = '', int $status = 200, array $meta = []): JsonResponse
    {
        $payload = [
            'success' => true,
            'message' => $message,
            'data' => $data,
        ];

        if (!empty($meta)) {
            $payload['meta'] = $meta;
        }

        return response()->json($payload, $status);
    }

    /**
     * Формат ответа при создании ресурса
     */
    protected function respondCreated($data = null, string $message = ''): JsonResponse
    {
        return $this->success($data, $message, 201);
    }

    /**
     * Формат ошибки
     *
     * @param string $message
     * @param int $status
     * @param mixed|null $errors
     * @return JsonResponse
     */
    protected function error(string $message = 'Server Error', int $status = 500, $errors = null): JsonResponse
    {
        $payload = [
            'success' => false,
            'message' => $message,
        ];

        if (!is_null($errors)) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status);
    }

    /**
     * Ответ валидационных ошибок (422)
     */
    protected function validationError(array $errors, string $message = 'Validation Error'): JsonResponse
    {
        return $this->error($message, 422, $errors);
    }

    /**
     * Упрощённый метод пагинации
     *
     * @param \Illuminate\Pagination\LengthAwarePaginator|array $paginator
     * @param callable|null $transform
     * @param string $message
     * @return JsonResponse
     */
    protected function paginate($paginator, $transform = null, string $message = ''): JsonResponse
    {
        if ($paginator instanceof LengthAwarePaginator) {
            $collection = $paginator->getCollection();

            if (is_callable($transform)) {
                $collection = $collection->map($transform);
            }

            $meta = [
                'total' => $paginator->total(),
                'per_page' => $paginator->perPage(),
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
            ];

            return $this->success($collection->values(), $message, 200, $meta);
        }

        // fallback для массивов/коллекций
        $data = is_callable($transform) ? collect($paginator)->map($transform) : $paginator;

        return $this->success($data, $message);
    }

    /**
     * Логирование и форматированная обработка исключений для API
     */
    protected function handleException(Throwable $e): JsonResponse
    {
        Log::error($e);

        $message = config('app.debug') ? $e->getMessage() : 'Server Error';

        return $this->error($message, 500);
    }
}

