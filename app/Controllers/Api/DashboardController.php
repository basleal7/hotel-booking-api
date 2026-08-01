<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\HotelModel;
use App\Models\RoomModel;
use App\Models\UserModel;
use App\Models\BookingModel;
use CodeIgniter\API\ResponseTrait;

class DashboardController extends BaseController
{
    use ResponseTrait;

    public function summary()
    {
        if ($this->request->user->role !== 'admin') {
            return $this->failForbidden('Admin access only');
        }

        $hotelModel = new HotelModel();
        $roomModel = new RoomModel();
        $userModel = new UserModel();
        $bookingModel = new BookingModel();

        $totalHotels = $hotelModel->countAll();
        $totalRooms = $roomModel->countAll();
        $totalCustomers = $userModel->where('role', 'customer')->countAllResults();
        $totalBookings = $bookingModel->countAll();

        $recentBookings = $bookingModel->orderBy('created_at', 'DESC')->findAll(5);

        return $this->respond([
            'success' => true,
            'data' => [
                'total_hotels' => $totalHotels,
                'total_rooms' => $totalRooms,
                'total_customers' => $totalCustomers,
                'total_bookings' => $totalBookings,
                'recent_bookings' => $recentBookings,
            ],
        ]);
    }
}