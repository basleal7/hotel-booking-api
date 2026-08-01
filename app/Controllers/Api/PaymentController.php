<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\PaymentModel;
use App\Models\BookingModel;
use App\Models\NotificationModel;
use CodeIgniter\API\ResponseTrait;

class PaymentController extends BaseController
{
    use ResponseTrait;

    public function create()
    {
        $data = $this->request->getJSON(true);

        $bookingModel = new BookingModel();
        $booking = $bookingModel->find($data['booking_id']);

        if (!$booking) {
            return $this->failNotFound('Booking not found');
        }

        // Demo/simulated payment — always succeeds instantly
        $paymentModel = new PaymentModel();
        $paymentModel->insert([
            'booking_id'     => $data['booking_id'],
            'payment_method' => $data['payment_method'],
            'amount'         => $booking['total_price'],
            'payment_status' => 'paid',
            'payment_date'   => date('Y-m-d H:i:s'),
        ]);

        // Mark the booking as confirmed/paid too
        $bookingModel->update($data['booking_id'], ['status' => 'confirmed']);

        // Notify the user
        $notificationModel = new NotificationModel();
        $notificationModel->insert([
            'user_id'    => $this->request->user->sub,
            'title'      => 'Payment Successful',
            'message'    => "Your payment for booking {$booking['booking_number']} was successful.",
            'status'     => 'unread',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->respondCreated([
            'success' => true,
            'message' => 'Payment successful',
            'data' => [
                'booking_number' => $booking['booking_number'],
                'amount' => $booking['total_price'],
                'payment_method' => $data['payment_method'],
            ],
        ]);
    }
}