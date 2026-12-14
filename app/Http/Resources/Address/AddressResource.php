<?php

namespace App\Http\Resources\Address;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AddressResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'address' => $this->address,
            'id' => $this->id,
            'capacity' => $this->capacity,
            'examsExists' => false,// $this->examsExists ?? null,
            'isActive' => $this->is_active,
            'region' => $this->region,
            'city' => $this->city,
            'street' => $this->street,
            'house' => $this->house,
            'building' => $this->building,
            'floor' => $this->floor,
            'room_type' => $this->room_type,
            'room' => $this->room,

        ];
    }
}
