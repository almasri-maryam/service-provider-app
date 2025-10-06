<?php

namespace App\Http\Controllers\global;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceResource;
use App\Http\Services\Client\ServiceService;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    protected $serviceService ;

    public function __construct(ServiceService $serviceService){
        $this->serviceService = $serviceService ;
    }

    public function index(Request $request)
    {
        $services = $this->serviceService->getAllServicesForApi($request->only(["parent_id" , "search" , "order_by" , "order_direction"]));
    return $this->success(ServiceResource::collection($services) , "services fetched successfully")    ;
    }
}
