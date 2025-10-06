<?php

namespace App\Http\Services\Admin;

use App\Exceptions\GeneralException;
use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;

class ServiceService
{
    /**
     * TODO: Get all services without pagination
     *
     * @return Collection
     */
    public function getAllServicesList(): Collection
    {
        // TODO: Implement method to get all services with relationships
        return Service::with(["provider" , "category"])->get();
    }

    /**
     * TODO: Get service by ID
     *
     * @param int $id
     * @return Service
     */
    public function getServiceById(int $id): Service
    {
        // TODO: Implement method to get service by ID with relationships
        $service = Service::with(["provider" , "category"])->findOrFail($id);
        return $service;  
    }

    /**
     * TODO: Update service status
     *
     * @param int $id
     * @param string $status
     * @return Service
     */

public function updateServiceStatus(int $id, string $status): Service
{
    try {
        $service = Service::findOrFail($id);

        $service->update([
            'status' => $status,
        ]);

        return $service;

    } catch (\Exception $e) {
        throw new GeneralException(
            "Failed to update service status for ID {$id}: " . $e->getMessage(),
            500
        );
    }
}
    
}
