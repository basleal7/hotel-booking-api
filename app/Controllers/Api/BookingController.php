<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\RoomModel;
use CodeIgniter\API\ResponseTrait;

class BookingController extends BaseController
{
    use ResponseTrait;

    public function create()
    {
        $data = $this->request->getJSON(true);
        $userId = $this->request->user->sub; // set by JwtAuth filter

        $roomModel = new RoomModel();
        $room = $roomModel->find($data['room_id']);

        if (!$room) {
            return $this->failNotFound('Room not found');
        }

        // Calculate total price based on number of nights
        $checkIn = new \DateTime($data['check_in']);
        $checkOut = new \DateTime($data['check_out']);
        $nights = $checkOut->diff($checkIn)->days;

        if ($nights < 1) {
            return $this->fail('Check-out must be after check-in', 400);
        }

        $totalPrice = $nights * $room['price'];
        $bookingNumber = 'BK' . strtoupper(bin2hex(random_bytes(4)));

        $bookingModel = new BookingModel();
        $bookingModel->insert([
            'booking_number' => $bookingNumber,
            'user_id'        => $userId,
            'hotel_id'       => $data['hotel_id'],
            'room_id'        => $data['room_id'],
            'check_in'       => $data['check_in'],
            'check_out'      => $data['check_out'],
            'guests'         => $data['guests'] ?? 1,
            'total_price'    => $totalPrice,
            'status'         => 'confirmed',
        ]);

        $bookingId = $bookingModel->getInsertID();

        return $this->respondCreated([
            'success' => true,
            'data' => [
                'id' => $bookingId,
                'booking_number' => $bookingNumber,
                'total_price' => $totalPrice,
                'nights' => $nights,
            ],
        ]);
    }

    public function index()
{
    $bookingModel = new BookingModel();

    if ($this->request->user->role === 'admin') {
        // Admins see every booking
        $bookings = $bookingModel->findAll();
    } else {
        // Customers only see their own
        $userId = $this->request->user->sub;
        $bookings = $bookingModel->where('user_id', $userId)->findAll();
    }

    return $this->respond([
        'success' => true,
        'data' => $bookings,
    ]);
}
public function updateStatus($id = null)
{
    if ($this->request->user->role !== 'admin') {
        return $this->failForbidden('Only admins can update booking status');
    }

    $data = $this->request->getJSON(true);

    $bookingModel = new BookingModel();
    $booking = $bookingModel->find($id);

    if (!$booking) {
        return $this->failNotFound('Booking not found');
    }

    $bookingModel->update($id, ['status' => $data['status']]);

    return $this->respond([
        'success' => true,
        'message' => 'Booking status updated',
    ]);
}
}