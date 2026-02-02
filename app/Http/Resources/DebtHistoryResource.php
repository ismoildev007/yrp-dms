<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DebtHistoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'customer_id' => $this->customer_id,
            'previous_amount' => $this->previous_amount,
            'new_amount' => $this->new_amount,
            'change_amount' => $this->change_amount,
            'formatted_change' => $this->formatted_change,
            'action_type' => $this->action_type->value,
            'action_label' => $this->action_type->label(),
            'action_color' => $this->action_type->color(),
            'description' => $this->description,
            'is_payment' => $this->isPayment(),
            'changed_by' => $this->whenLoaded('admin', fn() => [
                'id' => $this->admin->id,
                'name' => $this->admin->name,
            ]),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
