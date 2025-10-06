<?php

namespace App\Http\Services\Admin;

use App\Exceptions\GeneralException;
use App\Models\Category;
use App\Models\Order;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class OrderService
{

    public function getAllOrderList(array $params = [])
{
    $orders = Order::with(['client', 'service' , 'provider'])
        ->when(isset($params['status']) && $params['status'] !== '', function ($q) use ($params) {
            $q->where('status', $params['status']);
        })
        ->when(isset($params['search']) && $params['search'] !== '', function ($q) use ($params) {
            $q->whereHas('client', function ($q2) use ($params) {
                $q2->where('name', 'like', '%' . $params['search'] . '%');
            });
        })
        ->orderBy($params['order_by'] ?? 'created_at', $params['order_direction'] ?? 'desc');

    //dd($orders->toSql(), $orders->getBindings());

    return $orders->paginate(10);
    }

public function getOrderById($id)
    {
        return Order::with(['client', 'service', 'provider'])->findOrFail($id);
    }

    public function deleteOrder($id)
    {
        $order = Order::find($id);

        if ($order) {
            return $order->delete(); 
        }
        return false;  
      }
}