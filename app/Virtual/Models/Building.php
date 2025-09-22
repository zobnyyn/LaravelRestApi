<?php

namespace App\Virtual\Models;

/**
 * @OA\Schema(
 *     title="Здание",
 *     description="Модель здания",
 *     @OA\Xml(name="Building")
 * )
 */
class Building
{
    /**
     * @OA\Property(
     *     title="ID",
     *     description="ID здания",
     *     format="int64",
     *     example=1
     * )
     *
     * @var integer
     */
    private $id;

    /**
     * @OA\Property(
     *     title="Адрес",
     *     description="Адрес здания",
     *     example="ул. Ленина, 123"
     * )
     *
     * @var string
     */
    private $address;

    /**
     * @OA\Property(
     *     title="Широта",
     *     description="Географическая широта",
     *     format="float",
     *     example=55.7539
     * )
     *
     * @var float
     */
    private $latitude;

    /**
     * @OA\Property(
     *     title="Долгота",
     *     description="Географическая долгота",
     *     format="float",
     *     example=37.6208
     * )
     *
     * @var float
     */
    private $longitude;

    /**
     * @OA\Property(
     *     title="Дата создания",
     *     description="Дата создания записи",
     *     example="2025-09-22T12:00:00.000000Z",
     *     format="datetime",
     *     type="string"
     * )
     *
     * @var \DateTime
     */
    private $created_at;

    /**
     * @OA\Property(
     *     title="Дата обновления",
     *     description="Дата последнего обновления записи",
     *     example="2025-09-22T12:00:00.000000Z",
     *     format="datetime",
     *     type="string"
     * )
     *
     * @var \DateTime
     */
    private $updated_at;
}
