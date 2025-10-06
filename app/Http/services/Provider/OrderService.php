<?php

namespace App\Http\Services\Provider;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderService
{
    public function getProviderOrders(array $params = [])
{
    $orders = Order::with(['client', 'service'])
        ->where('provider_id', Auth::id())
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

}


