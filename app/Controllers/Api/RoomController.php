<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\RoomModel;
use CodeIgniter\API\ResponseTrait;

class RoomController extends BaseController
{
    use ResponseTrait;

    public function index()
    {
        $roomModel = new RoomModel();

        // Optional filter: /api/rooms?hotel_id=1
        $hotelId = $this->request->getGet('hotel_id');

        if ($hotelId) {
            $rooms = $roomModel->where('hotel_id', $hotelId)->findAll();
        } else {
            $rooms = $roomModel->findAll();
        }

        return $this->respond([
            'success' => true,
            'data' => $rooms,
        ]);
    }

    public function show($id = null)
    {
        $roomModel = new RoomModel();
        $room = $roomModel->find($id);

        if (!$room) {
            return $this->failNotFound('Room not found');
        }

        return $this->respond([
            'success' => true,
            'data' => $room,
        ]);
    }
    public function create()
{
    if ($this->request->user->role !== 'admin') {
        return $this->failForbidden('Only admins can add rooms');
    }

    $data = $this->request->getJSON(true);

    $roomModel = new RoomModel();
    $roomModel->insert([
        'hotel_id'    => $data['hotel_id'],
        'room_number' => $data['room_number'],
        'room_type'   => $data['room_type'],
        'capacity'    => $data['capacity'] ?? 1,
        'price'       => $data['price'],
        'status'      => 'available',
        'description' => $data['description'] ?? null,
    ]);

    return $this->respondCreated([
        'success' => true,
        'message' => 'Room added successfully',
        'data' => ['id' => $roomModel->getInsertID()],
    ]);
}

public function delete($id = null)
{
    if ($this->request->user->role !== 'admin') {
        return $this->failForbidden('Only admins can delete rooms');
    }

    $roomModel = new RoomModel();
    $room = $roomModel->find($id);

    if (!$room) {
        return $this->failNotFound('Room not found');
    }

    $roomModel->delete($id);

    return $this->respondDeleted([
        'success' => true,
        'message' => 'Room deleted successfully',
    ]);
}
}