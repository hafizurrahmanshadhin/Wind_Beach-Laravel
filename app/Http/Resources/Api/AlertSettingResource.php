<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class AlertSettingResource extends JsonResource {
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request) {
        return [
            'id'             => $this->id,
            'name'           => $this->favorite->name ?? null,
            'wind_direction' => $this->wind_direction,
            'wind_speed_min' => $this->wind_speed_min,
        ];
    }
}
