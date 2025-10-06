<?php

namespace App\Http\Services\Provider;

use App\Exceptions\GeneralException;
use App\Models\Service;
use GuzzleHttp\Promise\Create;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use phpDocumentor\Reflection\Types\Nullable;

class ServiceService
{
    /**
     * TODO: Get my services without pagination
     *
     * @return Collection
     */
    public function getMyServicesList(): Collection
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
     * TODO: Create a new service
     *
     * @param array $data
     * @return Service
     */
    public function createService(array $data): Service
    {
       $service = Service::create([
        "name" => $data["name"],
        "description" => $data["description"] ?? null,
        "price" => $data["price"] ?? null,
        "provider_id" => Auth::id(),
        "category_id" => $data["category_id"],
        "status" => $data["status"],
       ]);
       return $service ;
    }


    
    public function updateservice(int $id, array $data): service
    {
        // TODO: Implement method to update service

        $service = Service::find($id);

        try{
            $service ->update([
                "name" => $data["name"],
                "description" => $data["description"]?? Null,
                "price" => $data["price"] ?? null,
            ]);

        } catch (\Exception $e) {
            throw new GeneralException("Failed to update service: " . $e->getMessage(), 500);
        }
        return $service;
    }
    
    public function deleteService(int $id): bool
    {
            // TODO: Implement method to delete Service

        $Service = Service::find($id);

        if ($Service) {
            return $Service->delete(); 
        }
        return false;
     }


}
