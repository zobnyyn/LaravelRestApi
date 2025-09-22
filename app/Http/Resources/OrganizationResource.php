<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrganizationResource extends JsonResource
{
    /**
     * Преобразование ресурса в массив для JSON-ответа.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'building_id' => $this->building_id !== null ? (int) $this->building_id : null,

            // Вложенные ресурсы (подключаются только если relation загружена)
            'building' => $this->whenLoaded('building', function () {
                return new BuildingResource($this->building);
            }),

            'phones' => PhoneResource::collection($this->whenLoaded('phones')),
            'activities' => ActivityResource::collection($this->whenLoaded('activities')),

            'created_at' => $this->created_at ? $this->created_at->toDateTimeString() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toDateTimeString() : null,
        ];
    }
}

