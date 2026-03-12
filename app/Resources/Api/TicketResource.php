<?php

namespace App\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'customer' => [
                'name' => $this->customer->name,
                'phone' => $this->customer->phone,
                'email' => $this->customer->email,
            ],
            'subject' => $this->subject,
            'message' => $this->message,
            'status' => $this->status,
            'responded_at' => $this->responded_at?->toISOString(),
            'created_at' => $this->created_at->toISOString(),
            'files' => $this->getMedia('ticket_files')->map(fn($m) => $m->getUrl()),
        ];
    }
}
