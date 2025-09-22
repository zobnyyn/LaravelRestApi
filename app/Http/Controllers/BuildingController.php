<?php

namespace App\Http\Controllers;

use App\Models\Building;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Buildings",
 *     description="API эндпоинты для работы со зданиями"
 * )
 */
class BuildingController extends ApiController
{
    /**
     * Получение списка всех зданий
     *
     * @OA\Get(
     *     path="/api/buildings",
     *     summary="Получить список всех зданий",
     *     description="Возвращает список всех зданий в базе данных",
     *     operationId="buildingIndex",
     *     tags={"Buildings"},
     *     security={{"ApiKeyAuth": {}}},
     *     @OA\Response(
     *         response=200,
     *         description="Список зданий",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Buildings retrieved successfully"),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(ref="#/components/schemas/Building")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Не авторизован - отсутствует или недействительный API ключ",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Не удалось пройти аутентификацию")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Ошибка сервера",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Server Error")
     *         )
     *     )
     * )
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            $buildings = Building::all();

            return $this->success($buildings, 'Buildings retrieved successfully');
        } catch (\Throwable $e) {
            return $this->handleException($e);
        }
    }
}
