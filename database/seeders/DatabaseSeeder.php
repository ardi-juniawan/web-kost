<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Room;
use App\Models\BankAccount;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Users
        User::factory()->create([
            'name' => 'Admin Kost',
            'email' => 'admin@kost.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Penyewa 1',
            'email' => 'penyewa@example.com',
            'whatsapp' => '081234567890',
            'password' => bcrypt('password'),
            'role' => 'tenant',
            'payment_day' => 5,
        ]);

        // Rooms based on your image
        Room::create([
            'room_number' => '2',
            'price' => 1000000,
            'status' => 'tersedia',
        ]);

        Room::create([
            'room_number' => '3',
            'price' => 1000000,
            'status' => 'tersedia',
        ]);

        Room::create([
            'room_number' => '4',
            'price' => 1000000,
            'status' => 'tersedia',
        ]);

        Room::create([
            'room_number' => '5',
            'price' => 1000000,
            'status' => 'tersedia',
        ]);

        Room::create([
            'room_number' => '6',
            'price' => 1500000,
            'status' => 'tersedia',
        ]);

        // Bank Account
        BankAccount::create([
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'account_holder_name' => 'Bpk. Kost (Admin)',
        ]);
    }
}
