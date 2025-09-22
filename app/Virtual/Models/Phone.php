<?php

namespace App\Virtual\Models;

/**
 * @OA\Schema(
 *     title="Телефон",
 *     description="Модель телефона организации",
 *     @OA\Xml(name="Phone")
 * )
 */
class Phone
{
    /**
     * @OA\Property(
     *     title="ID",
     *     description="ID телефона",
     *     format="int64",
     *     example=1
     * )
     *
     * @var integer
     */
    private $id;

    /**
     * @OA\Property(
     *     title="Номер",
     *     description="Номер телефона",
     *     example="+7 (999) 123-45-67"
     * )
     *
     * @var string
     */
    private $number;

    /**
     * @OA\Property(
     *     title="ID организации",
     *     description="ID организации, которой принадлежит телефон",
     *     format="int64",
     *     example=1
     * )
     *
     * @var integer
     */
    private $organization_id;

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
