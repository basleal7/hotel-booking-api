<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\HotelModel;
use CodeIgniter\API\ResponseTrait;

class HotelController extends BaseController
{
    use ResponseTrait;

    public function index()
    {
        $hotelModel = new HotelModel();
        $hotels = $hotelModel->findAll();

        return $this->respond([
            'success' => true,
            'data' => $hotels,
        ]);
    }

    public function show($id = null)
    {
        $hotelModel = new HotelModel();
        $hotel = $hotelModel->find($id);

        if (!$hotel) {
            return $this->failNotFound('Hotel not found');
        }

        return $this->respond([
            'success' => true,
            'data' => $hotel,
        ]);
    }
    public function create()
{
    // Only admins can add hotels
    if ($this->request->user->role !== 'admin') {
        return $this->failForbidden('Only admins can add hotels');
    }

    $data = $this->request->getJSON(true);

    $hotelModel = new HotelModel();
    $hotelModel->insert([
        'name'        => $data['name'],
        'address'     => $data['address'],
        'city'        => $data['city'],
        'description' => $data['description'] ?? null,
        'phone'       => $data['phone'] ?? null,
        'email'       => $data['email'] ?? null,
        'rating'      => $data['rating'] ?? 0,
        'image'       => $data['image'] ?? null,
    ]);

    return $this->respondCreated([
        'success' => true,
        'message' => 'Hotel added successfully',
        'data' => ['id' => $hotelModel->getInsertID()],
    ]);
}
public function delete($id = null)
{
    if ($this->request->user->role !== 'admin') {
        return $this->failForbidden('Only admins can delete hotels');
    }

    $hotelModel = new HotelModel();
    $hotel = $hotelModel->find($id);

    if (!$hotel) {
        return $this->failNotFound('Hotel not found');
    }

    $hotelModel->delete($id);

    return $this->respondDeleted([
        'success' => true,
        'message' => 'Hotel deleted successfully',
    ]);
}
}
