<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\FavoriteModel;
use App\Models\HotelModel;
use CodeIgniter\API\ResponseTrait;

class FavoriteController extends BaseController
{
    use ResponseTrait;

    public function index()
    {
        $userId = $this->request->user->sub;

        $favoriteModel = new FavoriteModel();
        $favorites = $favoriteModel->where('user_id', $userId)->findAll();

        // Fetch full hotel details for each favorited hotel_id
        $hotelModel = new HotelModel();
        $hotels = [];
        foreach ($favorites as $fav) {
            $hotel = $hotelModel->find($fav['hotel_id']);
            if ($hotel) {
                $hotels[] = $hotel;
            }
        }

        return $this->respond([
            'success' => true,
            'data' => $hotels,
        ]);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        $userId = $this->request->user->sub;

        $favoriteModel = new FavoriteModel();

        $existing = $favoriteModel
            ->where('user_id', $userId)
            ->where('hotel_id', $data['hotel_id'])
            ->first();

        if ($existing) {
            return $this->fail('Already in favorites', 400);
        }

        $favoriteModel->insert([
    'user_id' => $userId,
    'hotel_id' => $data['hotel_id'],
    'created_at' => date('Y-m-d H:i:s'),
]);

        return $this->respondCreated([
            'success' => true,
            'message' => 'Added to favorites',
        ]);
    }

    public function delete($hotelId = null)
    {
        $userId = $this->request->user->sub;

        $favoriteModel = new FavoriteModel();
        $favorite = $favoriteModel
            ->where('user_id', $userId)
            ->where('hotel_id', $hotelId)
            ->first();

        if (!$favorite) {
            return $this->failNotFound('Favorite not found');
        }

        $favoriteModel->delete($favorite['id']);

        return $this->respondDeleted([
            'success' => true,
            'message' => 'Removed from favorites',
        ]);
    }
}