<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'   => 'Aarav Shrestha',
                'email'  => 'superadmin@bookstore.com',
                'phone'  => '9841000001',
                'role'   => 'superadmin',
                'status' => 'active',
            ],
            [
                'name'   => 'Bijaya Maharjan',
                'email'  => 'admin@bookstore.com',
                'phone'  => '9841000002',
                'role'   => 'admin',
                'status' => 'active',
            ],
            [
                'name'   => 'Karan Shrestha',
                'email'  => 'karan.shrestha@example.com',
                'phone'  => '9841000003',
                'role'   => 'student',
                'status' => 'active',
            ],
            [
                'name'   => 'Sita Kumari Rai',
                'email'  => 'sita.rai@example.com',
                'phone'  => '9841000004',
                'role'   => 'student',
                'status' => 'active',
            ],
            [
                'name'   => 'Pranjal Adhikari',
                'email'  => 'pranjal.adhikari@example.com',
                'phone'  => '9841000005',
                'role'   => 'student',
                'status' => 'active',
            ],
            [
                'name'   => 'Roshan Maharjan',
                'email'  => 'roshan.maharjan@example.com',
                'phone'  => '9841000006',
                'role'   => 'student',
                'status' => 'active',
            ],
            [
                'name'   => 'Dipesh Tamang',
                'email'  => 'dipesh.tamang@example.com',
                'phone'  => '9841000007',
                'role'   => 'student',
                'status' => 'suspended',
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'password' => 'password', // plain text — hashing disabled temporarily
                ])
            );
        }

        $this->command->info('Users seeded: ' . count($users) . ' users');
    }
}
