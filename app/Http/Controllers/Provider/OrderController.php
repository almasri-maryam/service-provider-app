<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Http\Services\Provider\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService){
         $this->orderService = $orderService ;
    }

    public function index(Request $request){

        $params = $request->only(['status', 'search', 'order_by', 'order_direction']);

        $orders = $this->orderService->getProviderOrders($params);

        return $this->success(OrderResource::collection($orders) , "order fetch successfully");

    }
}
