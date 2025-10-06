<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Provider\ServiceStoreRequest;
use App\Http\Resources\ServiceResource;
use App\Http\Services\Provider\ServiceService;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    protected $serviceService;

    public function __construct(ServiceService $serviceService)
    {
        $this->serviceService = $serviceService;
    }

    // API Methods

    /**
     * TODO: Get provider's services
     */
    public function index(Request $request)
    {
        // TODO: Implement API endpoint for provider's services
        $services = $this->serviceService->getMyServicesList();
       return $this->success([
        'data' => $services
    ], 'Services retrieved successfully.');
    }

    /**
     * TODO: Get service by ID
     */
    public function show($id)
    {
        // TODO: Implement API endpoint to get single service for provider
        $service = $this->serviceService->getServiceById($id);
        return $this->success(new ServiceResource($service), 'Service retrieved successfully.');
    }

    /**
     * TODO: Create new service
     */
    public function store(ServiceStoreRequest $request)
    {
        // TODO: Implement API endpoint to create service for provider
        $attr = $request->validated();
        $service = $this->serviceService->createService($attr);
        return $this->success(new ServiceResource($service), 'Service created successfully.', 201);
    }

    /**
     * TODO: Update service
     */
    public function update(ServiceStoreRequest $request, $id)
    {
        // TODO: Implement API endpoint to update service for provider
        $attr = $request->validated();
        $service = $this->serviceService->updateservice($id, $attr);
        return $this->success(new ServiceResource($service), 'Service updated successfully.');
    }

    /**
     * TODO: Delete service
     */
    public function destroy($id)
    {
        // TODO: Implement API endpoint to delete service for provider
        $service = $this->serviceService->deleteService($id);
        return $this->success($service, 'Service deleted successfully.');
    }

}
