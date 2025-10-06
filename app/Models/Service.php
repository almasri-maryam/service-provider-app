<?php

namespace App\Models;

use App\Enums\RoleUserEnum;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ["name" , "description" , "price" , "provider_id" , "category_id" , "status"];


    public function provider(){
        return $this->belongsTo(User::class , "provider_id")   
        ->where("role" , RoleUserEnum::Provider);
    }

    public function category(){
        return $this->belongsTo(Category::class , "category_id");
    }
      protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function favoritedByUsers()
    {
        return $this->belongsToMany(User::class, 'favorites', 'service_id', 'user_id');
    }
}
