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
            'expiration_date' => $this->expiration_date->format('d-m-Y'),
            'is_paid' => $this->is_paid,
            'status' => $this->status,
            'overdue_at' => $this->when( $this->status === 'overdue', intval($this->expiration_date->diffInDays(now()))),
            'category' => $this->whenNotNull($this->category),
            'notes' => $this->whenNotNull($this->notes),
        ];
    }
}
