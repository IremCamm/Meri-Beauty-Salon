<?php

namespace Database\Seeders;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $staffData = [
            [
                'name' => 'Dr. Doğa Arel',
                'role' => 'Dermatolog',
                'phone' => '555-1234567',
                'email' => 'dogarel@example.com',
            ],
            [
                'name' => 'Sena Şener',
                'role' => 'Epilasyon Uzmanı',
                'phone' => '555-2345678',
                'email' => 'senasener@example.com',
            ],
            [
                'name' => 'Dr. Elif Kaya',
                'role' => 'Cilt Bakımı Uzmanı',
                'phone' => '555-3456789',
                'email' => 'elifkaya@example.com',
            ],
            [
                'name' => 'Uzm. Mina Çelik',
                'role' => 'Masaj Terapisti',
                'phone' => '555-4567890',
                'email' => 'minacelik@example.com',
            ],
            [
                'name' => 'Zeynep Karaca',
                'role' => 'Kalıcı Makyaj Uzmanı',
                'phone' => '555-5678901',
                'email' => 'zeynepkaraca@example.com',
            ],
            [
                'name' => 'Bengisu Serin',
                'role' => 'Protez Tırnak Uzmanı',
                'phone' => '555-6789012',
                'email' => 'bengisuserin@example.com',
            ],
        ];

        foreach ($staffData as $staff) {
            // Kullanıcı oluştur
            $user = User::create([
                'name' => $staff['name'],
                'email' => $staff['email'],
                'password' => Hash::make('password123'), // Varsayılan şifre
                'role' => 'staff',
            ]);

            // Staff tablosuna ekle
            Staff::create([
                'name' => $staff['name'],
                'user_id' => $user->id,
                'role' => $staff['role'],
                'phone' => $staff['phone'],
                'email' => $staff['email'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
