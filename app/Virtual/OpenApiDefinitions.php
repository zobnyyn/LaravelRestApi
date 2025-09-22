<?php

namespace App\Virtual;

/**
 * @OA\Info(
 *     title="API Организаций",
 *     version="1.0.0",
 *     description="API для управления организациями, зданиями, видами деятельности и поиска организаций по различным критериям",
 *     @OA\Contact(
 *         email="admin@example.com",
 *         name="Служба поддержки"
 *     )
 * )
 *
 * @OA\Server(
 *     description="Сервер API",
 *     url=L5_SWAGGER_CONST_HOST
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="ApiKeyAuth",
 *     type="apiKey",
 *     in="header",
 *     name="X-API-KEY",
 *     description="Введите API ключ для авторизации"
 * )
 *
 * @OA\Tag(
 *     name="Organizations",
 *     description="Операции с организациями"
 * )
 *
 * @OA\Tag(
 *     name="Buildings",
 *     description="Операции со зданиями"
 * )
 *
 * @OA\Tag(
 *     name="Activities",
 *     description="Операции с видами деятельности"
 * )
 *
 * @OA\Tag(
 *     name="Search",
 *     description="Поиск организаций по различным критериям"
 * )
 */
class OpenApiDefinitions
{
    // Это виртуальный класс, который используется только для аннотаций OpenAPI
}
