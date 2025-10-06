<?php

namespace App\Http\Services\Client;

use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;

class ServiceService
{
    /**
     * TODO: Get all active services without pagination
     *
     * @return Collection
     */
    public function getAllActiveServicesList(): Collection
    {

        return Service::with(["provider" , "category"])
        ->where('status', 'active')
        ->get() ;
    }

    /**
     * TODO: Get service by ID (only active services)
     *
     * @param int $id
     * @return Service
     */
    public function getActiveServiceById(int $id): Service
    {
        return Service::with(["provider" , "category"])
        ->where('status', 'active')
        ->findOrFail($id);
    }

    public function getAllServicesForApi(array $params = [])
    {

        
      $services = Service::with(['provider', 'category'])
        ->where('status', 'active');

        if (!empty($params['search'])) {
            $services->where('name', 'like', '%' . $params['search'] . '%');
        }

        if (!empty($params['category'])) {
            $services->where('name', $params['name']);
        }

        $orderBy = $params['order_by'] ?? 'name';
        $orderDirection = $params['order_direction'] ?? 'asc';

        if (in_array($orderBy, ['name', 'price'])) {
            $services->orderBy($orderBy, $orderDirection);
        }

        $perPage = $params['per_page'] ?? 10;

        return $services->paginate($perPage);
    }

 }
