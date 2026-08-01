<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\NotificationModel;
use CodeIgniter\API\ResponseTrait;

class NotificationController extends BaseController
{
    use ResponseTrait;

    public function index()
    {
        $userId = $this->request->user->sub;

        $notificationModel = new NotificationModel();
        $notifications = $notificationModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return $this->respond([
            'success' => true,
            'data' => $notifications,
        ]);
    }

    public function markRead($id = null)
    {
        $userId = $this->request->user->sub;

        $notificationModel = new NotificationModel();
        $notification = $notificationModel->find($id);

        if (!$notification || $notification['user_id'] != $userId) {
            return $this->failNotFound('Notification not found');
        }

        $notificationModel->update($id, ['status' => 'read']);

        return $this->respond(['success' => true]);
    }
}