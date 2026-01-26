<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'subject' => $this->subject,
            'message' => $this->message,
            'status' => $this->status,
            'created_at' => $this->created_at->toDateTimeString(),
            'response_at' => $this->response_at?->toDateTimeString(),
            'customer' => [
                'name' => $this->customer->name,
                'phone' => $this->customer->phone,
                'email' => $this->customer->email,
            ],
            'files' => $this->getMedia('files')->map(function ($media) {
                return [
                    'url' => $media->getUrl(),
                    'name' => $media->file_name,
                ];
            }),
        ];
    }
}
