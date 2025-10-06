<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Http\Services\Client\FavoriteService;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
 
    protected $fevorateServise ;

    public function __construct(FavoriteService $favoriteService){
        $this->fevorateServise = $favoriteService ;
    }

    public function index(){
        $fav = $this->fevorateServise->getAllFavoriteServices();
        return $this->success( $fav , " favorite order fetched successfully" );
    }

    public function store(Request $request)
    {
        $attr = $request->validate([
            'service_id' => 'required|exists:services,id',
        ]);

        $fav = $this->fevorateServise->addFavoriteService($attr['service_id']);

        return $this->success($fav, "Service added to favorites successfully");
    }

    public function destroy(Request $request){
        $attr = $request->validate([
            'service_id' => 'required|exists:services,id',
        ]);

        $fav = $this->fevorateServise->removeFavoriteService($attr["service_id"]);
        return $this->success($fav, " FavoriteService deleted successfully");
    }
 
}

