<?php

namespace App\Virtual\Models;

/**
 * @OA\Schema(
 *     title="Организация",
 *     description="Модель организации",
 *     @OA\Xml(name="Organization")
 * )
 */
class Organization
{
    /**
     * @OA\Property(
     *     title="ID",
     *     description="ID организации",
     *     format="int64",
     *     example=1
     * )
     *
     * @var integer
     */
    private $id;

    /**
     * @OA\Property(
     *     title="Название",
     *     description="Название организации",
     *     example="ООО Ромашка"
     * )
     *
     * @var string
     */
    private $name;

    /**
     * @OA\Property(
     *     title="ID здания",
     *     description="ID здания, в котором находится организация",
     *     format="int64",
     *     example=1
     * )
     *
     * @var integer
     */
    private $building_id;

    /**
     * @OA\Property(
     *     title="Здание",
     *     description="Информация о здании организации"
     * )
     *
     * @var \App\Virtual\Models\Building
     */
    private $building;

    /**
     * @OA\Property(
     *     title="Телефоны",
     *     description="Список телефонов организации",
     *     type="array",
     *     @OA\Items(ref="#/components/schemas/Phone")
     * )
     *
     * @var array
     */
    private $phones;

    /**
     * @OA\Property(
     *     title="Виды деятельности",
     *     description="Список видов деятельности организации",
     *     type="array",
     *     @OA\Items(ref="#/components/schemas/Activity")
     * )
     *
     * @var array
     */
    private $activities;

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
