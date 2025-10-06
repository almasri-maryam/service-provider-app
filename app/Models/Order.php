<?php

namespace App\Models;

use App\Enums\RoleUserEnum;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ["note" , "status" , "provider_id" , "client_id" , "service_id", "status_id"];


    public function provider(){
        return $this->belongsTo(User::class , "provider_id")
            ->where("role" , RoleUserEnum::Provider);
    }

    public function client(){
        return $this->belongsTo(User::class , "client_id")
            ->where("role" , RoleUserEnum::Client);
    }

     public function service() {
        return $this->belongsTo(Service::class, 'service_id');
    }

    

}
