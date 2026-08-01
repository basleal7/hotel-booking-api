<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ReviewModel;
use App\Models\HotelModel;
use CodeIgniter\API\ResponseTrait;

class ReviewController extends BaseController
{
    use ResponseTrait;

    public function index($hotelId = null)
    {
        $reviewModel = new ReviewModel();
        $reviews = $reviewModel->where('hotel_id', $hotelId)->orderBy('created_at', 'DESC')->findAll();

        return $this->respond([
            'success' => true,
            'data' => $reviews,
        ]);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);  //yemetawn json read mareg new yezi sra
        $userId = $this->request->user->sub;

        $reviewModel = new ReviewModel();

        // One review per user per hotel
        $existing = $reviewModel
            ->where('user_id', $userId)
            ->where('hotel_id', $data['hotel_id'])
            ->first();

        if ($existing) {
            return $this->fail('You already reviewed this hotel', 400);
        }

        $reviewModel->insert([    //save argew alnew postgres lay malet new
            'user_id'    => $userId,
            'hotel_id'   => $data['hotel_id'],
            'rating'     => $data['rating'],
            'review'     => $data['review'],
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        // Recalculate the hotel's average rating
        $this->updateHotelRating($data['hotel_id']);

        return $this->respondCreated([     //yetesaka  kehone succes bleh mels eyalkut new 
            'success' => true,
            'message' => 'Review added',
        ]);
    }

    public function delete($id = null)
    {
        $userId = $this->request->user->sub;

        $reviewModel = new ReviewModel();
        $review = $reviewModel->find($id);

        if (!$review || $review['user_id'] != $userId) {
            return $this->failNotFound('Review not found');
        }

        $hotelId = $review['hotel_id'];
        $reviewModel->delete($id);
        $this->updateHotelRating($hotelId);

        return $this->respondDeleted(['success' => true]);
    }

    private function updateHotelRating($hotelId)
    {
        $reviewModel = new ReviewModel();
        $reviews = $reviewModel->where('hotel_id', $hotelId)->findAll();

        if (count($reviews) === 0) {
            $avg = 0;
        } else {
            $sum = array_sum(array_column($reviews, 'rating'));
            $avg = round($sum / count($reviews), 1);
        }

        $hotelModel = new HotelModel();
        $hotelModel->update($hotelId, ['rating' => $avg]);
    }
}