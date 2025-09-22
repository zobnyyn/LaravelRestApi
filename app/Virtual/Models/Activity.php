<?php

namespace App\Virtual\Models;

/**
 * @OA\Schema(
 *     title="Вид деятельности",
 *     description="Модель вида деятельности",
 *     @OA\Xml(name="Activity")
 * )
 */
class Activity
{
    /**
     * @OA\Property(
     *     title="ID",
     *     description="ID вида деятельности",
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
     *     description="Название вида деятельности",
     *     example="Розничная торговля"
     * )
     *
     * @var string
     */
    private $name;

    /**
     * @OA\Property(
     *     title="ID родителя",
     *     description="ID родительского вида деятельности",
     *     format="int64",
     *     example=null,
     *     nullable=true
     * )
     *
     * @var integer|null
     */
    private $parent_id;

    /**
     * @OA\Property(
     *     title="Уровень",
     *     description="Уровень в иерархии (1-3)",
     *     format="int32",
     *     example=1
     * )
     *
     * @var integer
     */
    private $level;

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
