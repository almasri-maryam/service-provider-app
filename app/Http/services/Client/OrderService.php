<?php 
namespace App\Http\Services\Client;

use App\Exceptions\GeneralException;
use App\Models\Order;
use App\Models\Service;
use GuzzleHttp\Promise\Create;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderService
{

    public function getMyOrderList(){

    return Order::with(['provider', 'service' , 'client'])
            ->where('client_id', Auth::id())
            ->get();
    }

    public function createOrder(array $data){
   
        DB::beginTransaction();
        try {
        $service = Service::with("provider" )->findOrFail($data["service_id"]);

        $order = Order::create([
            "note" => $data["note"] ?? null , 
            "status" => 'pending',
            "service_id" => $service->id,
            "client_id" => Auth::id() ,
            "provider_id" => $service->provider_id,
        ]) ;

        DB::commit();
        return $order;
        } catch(\Exception $e) {
            DB::rollBack();
            throw new GeneralException('Failed to create order: ' . $e->getMessage(), 500);
        }
    }

    public function getOrderStatus($id){
           return Order::with(['provider', 'service'])->findOrFail($id);

    }
    public function deleteOrder(int $id): bool
    {
        $order = Order::findOrFail($id);
        return $order->delete();
    } 
        
}

