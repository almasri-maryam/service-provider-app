<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Admin\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    
    protected $orderService ;

    public function __construct(OrderService $orderService){
        $this->orderService = $orderService;
    }

    public function index(Request $request){

        $params = $request->only( ['status', 'search', 'order_by', 'order_direction']);

        $orders = $this->orderService->getAllOrderList($params);

        return view('admin.orders.index', [
        'orders' => $orders
         ]);
    }

    public function show($id)
{
    $order = $this->orderService->getOrderById($id);
    return view('admin.orders.show', compact('order'));
}

public function destroy($id){
    $order = $this->orderService->deleteOrder($id);
    return redirect()->route('orders.index');

}
}
