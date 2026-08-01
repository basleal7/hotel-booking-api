<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class HotelSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Skyline Grand Hotel',
                'address' => '123 Bole Road',
                'city' => 'Addis Ababa',
                'description' => 'A modern hotel in the heart of the city with rooftop views.',
                'phone' => '+251911000001',
                'email' => 'info@skylinegrand.com',
                'rating' => 4.5,
                'image' => 'https://picsum.photos/400/300?1',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Blue Nile Resort',
                'address' => '45 Lakeside Ave',
                'city' => 'Bahir Dar',
                'description' => 'Lakeside resort known for its peaceful gardens and boat tours.',
                'phone' => '+251911000002',
                'email' => 'info@bluenile.com',
                'rating' => 4.2,
                'image' => 'https://picsum.photos/400/300?2',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Rift Valley Lodge',
                'address' => '9 Lake View Rd',
                'city' => 'Hawassa',
                'description' => 'A cozy lodge close to the lake, popular with weekend travelers.',
                'phone' => '+251911000003',
                'email' => 'info@riftvalley.com',
                'rating' => 4.0,
                'image' => 'https://picsum.photos/400/300?3',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Lalibela Rock View',
                'address' => '2 Church St',
                'city' => 'Lalibela',
                'description' => 'Walking distance from the rock-hewn churches, stunning valley views.',
                'phone' => '+251911000004',
                'email' => 'info@lalibelarock.com',
                'rating' => 4.8,
                'image' => 'https://picsum.photos/400/300?9',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('hotels')->insertBatch($data);
    }
}