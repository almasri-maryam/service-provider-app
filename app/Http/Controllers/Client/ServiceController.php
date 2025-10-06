<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceResource;
use App\Http\Services\Client\ServiceService;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    protected $serviceService;

    public function __construct(ServiceService $serviceService)
    {
        $this->serviceService = $serviceService;
    }

    /**
     * TODO: Get active services for clients
     * Simple list of active services
     */
   public function index(Request $request)
{
    $params = $request->only([
        'search',
        'category_id',
        'order_by',
        'order_direction',
        'per_page'
    ]);

    $services = $this->serviceService->getAllServicesForApi($params);

    return $this->success(ServiceResource::collection($services), "Services fetched successfully");
}


    /**
     * TODO: Get active service by ID for clients
     */
    public function show($id)
    {
        // TODO: Implement API endpoint to get single active service for clients
        $service= $this->serviceService->getActiveServiceById($id);
        return $this->success(new ServiceResource($service), 'Service retrieved successfully.');
    }

    /**
     * TODO: Get active services by category
     * Simple list - may need to implement filtering in controller
     */
    public function byCategory(Request $request, $categoryId)
    {
        // TODO: Implement API endpoint to get active services by category for clients
        $services = $this->serviceService->getAllActiveServicesList()
        ->where('category_id', $categoryId);   
        return $this->success(['data' => $services], 'Services retrieved successfully.');
    }

    /**
     * TODO: Get active services by provider
     * Simple list - may need to implement filtering in controller
     */
    public function byProvider(Request $request, $providerId)
    {
        // TODO: Implement API endpoint to get active services by provider for clients
        // May need to filter $this->serviceService->getAllActiveServicesList() by provider
        $service = $this->serviceService->getAllActiveServicesList()
        ->where("provider_id" , $providerId ) ;
        return $this->success(['data' => $service], 'Services retrieved successfully.');
    }
}
