<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'note'        => $this->note,
            'status'      => $this->status,
            'client_id'   => $this->client_id,
            "client"      => $this->whenLoaded("client" , function(){
                return [
                    'name'  => $this->client->name,
                ];
            }),
            'provider_id' => $this->provider_id,
            'provider' => $this->whenLoaded('provider', function () {
                return [
                    'name' => $this->provider->name,
                ];
            }),
            'service_id'  => $this->service_id,
            'service'     => $this->whenLoaded("service" , function() {
                return [
                    'name'  => $this->service->name,
                ];
            } ),
            'created_at'  => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'  => $this->updated_at?->format('Y-m-d H:i:s'),

            
        ];
    }
}
