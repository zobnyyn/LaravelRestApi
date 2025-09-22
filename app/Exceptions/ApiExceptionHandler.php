<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class ApiExceptionHandler
{
    /**
     * Обрабатывает все исключения, возникающие в API-запросах
     *
     * @param  Request  $request
     * @param  Throwable  $exception
     * @return JsonResponse
     */
    public function handle(Request $request, Throwable $exception): JsonResponse
    {
        // Пропускаем обработку в тестовом окружении, если установлен специальный заголовок
        if (App::environment('testing') && $request->hasHeader('X-Skip-Exception-Handling')) {
            throw $exception;
        }

        // Логируем ошибку, если она не является клиентской
        if ($this->shouldLogException($exception)) {
            Log::error($exception);
        }

        // Определяем тип исключения и форматируем соответствующий ответ
        return match(true) {
            // 401 - Ошибка аутентификации
            $exception instanceof AuthenticationException
                => $this->error('Не удалось пройти аутентификацию', Response::HTTP_UNAUTHORIZED),

            // 403 - Доступ запрещен
            $exception instanceof AuthorizationException
                => $this->error('Доступ запрещен', Response::HTTP_FORBIDDEN),

            // 404 - Ресурс не найден
            $exception instanceof ModelNotFoundException
                => $this->notFound(class_basename($exception->getModel())),

            // 404 - Маршрут не найден
            $exception instanceof NotFoundHttpException
                => $this->error('Запрошенный ресурс не найден', Response::HTTP_NOT_FOUND),

            // 405 - Метод не разрешен
            $exception instanceof MethodNotAllowedHttpException
                => $this->error('Метод не разрешен', Response::HTTP_METHOD_NOT_ALLOWED),

            // 422 - Ошибка валидации
            $exception instanceof ValidationException
                => $this->validationError($exception),

            // Ошибки HTTP с кодами статуса
            $exception instanceof HttpException
                => $this->error(
                    $exception->getMessage() ?: 'Ошибка HTTP',
                    $exception->getStatusCode()
                ),

            // Ошибки SQL/БД
            $exception instanceof QueryException
                => $this->databaseError($exception),

            // Общие ошибки сервера
            default => $this->serverError($exception)
        };
    }

    /**
     * Определяет, нужно ли логировать исключение
     */
    protected function shouldLogException(Throwable $exception): bool
    {
        // Не логируем типичные клиентские ошибки
        return !($exception instanceof ValidationException
            || $exception instanceof ModelNotFoundException
            || $exception instanceof NotFoundHttpException
            || ($exception instanceof HttpException && $exception->getStatusCode() < 500));
    }

    /**
     * Форматирование ошибки "Не найдено"
     */
    protected function notFound(string $model): JsonResponse
    {
        $message = "Запись $model не найдена";
        return $this->error($message, Response::HTTP_NOT_FOUND);
    }

    /**
     * Форматирование ошибок валидации
     */
    protected function validationError(ValidationException $exception): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Ошибка валидации данных',
            'errors' => $exception->errors()
        ], Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /**
     * Форматирование ошибок базы данных
     */
    protected function databaseError(QueryException $exception): JsonResponse
    {
        $error = 'Ошибка базы данных';

        // В production не раскрываем детали ошибок БД
        if (config('app.debug')) {
            $error .= ': ' . $exception->getMessage();
        }

        return $this->error($error, Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    /**
     * Форматирование общих ошибок сервера
     */
    protected function serverError(Throwable $exception): JsonResponse
    {
        $message = 'Ошибка сервера';

        // В режиме отладки возвращаем сообщение об ошибке
        if (config('app.debug')) {
            $message = $exception->getMessage() ?: $message;
        }

        return $this->error($message, Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    /**
     * Базовое форматирование ошибки
     */
    protected function error(string $message, int $statusCode, array $errors = null): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
            'status' => $statusCode,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }
}
