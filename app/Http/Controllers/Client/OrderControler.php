<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\OrderStoreRequest;
use App\Http\Resources\OrderResource;
use App\Http\Services\Client\OrderService;
use Illuminate\Http\Request;

class OrderControler extends Controller
{
    
    protected $orderService;

    public function __construct(OrderService $orderService){
        $this->orderService = $orderService ;
    }


    public function index(){
        $orders = $this->orderService->getMyOrderList();
        return $this->success(OrderResource::collection($orders) , " order fetched successfully");
    }

    public function store(OrderStoreRequest $orderStoreRequest ){
        $attr = $orderStoreRequest->validated();
        $order = $this->orderService->createOrder($attr);
        return $this->success(new OrderResource($order) , "order created successfully");
    }

    public function orderStatus($id){
        $order_status = $this->orderService->getOrderStatus($id);
        return new OrderResource($order_status);
    }

    public function destroy($id) {
        $order = $this->orderService->deleteOrder($id) ;
        return $order ;

    }
    
}
