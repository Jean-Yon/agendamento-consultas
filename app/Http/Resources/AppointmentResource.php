<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'date'         => $this->date->format('Y-m-d'),
            'time'         => $this->time,
            'status'       => $this->status,
            'professional' => new ProfessionalResource($this->whenLoaded('professional')),
        ];
    }
}
