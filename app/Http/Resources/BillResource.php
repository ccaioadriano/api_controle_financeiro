<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BillResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'value_to_pay' => $this->value_to_pay,
            'expiration_date' => $this->expiration_date?->toIso8601String(),
            'is_paid' => $this->is_paid,
            'status' => $this->status,
            'overdue_at' => (!$this->is_paid && $this->expiration_date?->isPast())
                ? $this->expiration_date->diffForHumans(now())
                : null,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
