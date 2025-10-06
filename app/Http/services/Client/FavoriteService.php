<?php 
namespace App\Http\Services\Client;

use App\Exceptions\GeneralException;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FavoriteService
{
    /**
     * Get all favorite services for the authenticated user.
     */
    public function getAllFavoriteServices()
    {
        return Auth::user()->favoriteServices()->get();
    }

    /**
     * Add a service to user's favorites.
     */
    public function addFavoriteService(int $serviceId)
    {
        DB::beginTransaction();
        try {
            $user = Auth::user();

            $service = Service::findOrFail($serviceId);

            if ($user->favoriteServices()->where('service_id', $serviceId)->exists()) {
                throw new GeneralException('This service is already in your favorites.', 400);
            }
            $user->favoriteServices()->attach($serviceId);
            DB::commit();
            return $service;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new GeneralException('Failed to add favorite: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Remove a service from user's favorites.
     */
    public function removeFavoriteService(int $serviceId)
    {
        DB::beginTransaction();
        try {
            $user = Auth::user();

            if (! $user->favoriteServices()->where('service_id', $serviceId)->exists()) {
                throw new GeneralException('This service is not in your favorites.', 404);
            }

            $user->favoriteServices()->detach($serviceId);

            DB::commit();
            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            throw new GeneralException('Failed to remove favorite: ' . $e->getMessage(), 500);
        }
    }
}
