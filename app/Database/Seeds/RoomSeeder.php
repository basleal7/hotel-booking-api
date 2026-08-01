<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run()
    {
        $data = [];

        // Hotel IDs 1-4 from your existing hotels table
        $hotels = [1, 2, 3, 4];
        $roomTypes = [
            ['type' => 'Standard', 'capacity' => 2, 'price' => 45.00],
            ['type' => 'Deluxe', 'capacity' => 3, 'price' => 75.00],
            ['type' => 'Suite', 'capacity' => 4, 'price' => 120.00],
        ];

        foreach ($hotels as $hotelId) {
            foreach ($roomTypes as $index => $room) {
                $data[] = [
                    'hotel_id'    => $hotelId,
                    'room_number' => ($hotelId * 100) + $index + 1,
                    'room_type'   => $room['type'],
                    'capacity'    => $room['capacity'],
                    'price'       => $room['price'],
                    'status'      => 'available',
                    'description' => "A comfortable {$room['type']} room fitting up to {$room['capacity']} guests.",
                    'created_at'  => date('Y-m-d H:i:s'),
                ];
            }
        }

        $this->db->table('rooms')->insertBatch($data);
    }
}