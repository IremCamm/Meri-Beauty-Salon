<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('packages')->insert([
            [
                'name' => 'Temel Güzellik Paketi',
                'description' => 'Cilt Bakımı, Saç Bakımı, Protez Tırnak',
                'original_price' => 2900,
                'discounted_price' => 2500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lüks Güzellik Paketi',
                'description' => 'Cilt Bakımı, Saç Bakımı, Masaj, Protez Tırnak',
                'original_price' => 3500,
                'discounted_price' => 3000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'VIP Güzellik Paketi',
                'description' => 'Lazer Epilasyon, Kalıcı Makyaj, Cilt Bakımı, Masaj, Saç Bakımı',
                'original_price' => 4750,
                'discounted_price' => 4200,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lazer Epilasyon Paketi',
                'description' => 'Tüm vücut lazer epilasyon + ek seans hediyeli',
                'original_price' => 5500,
                'discounted_price' => 5000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cilt Bakımı ve Peeling Paketi',
                'description' => 'Derinlemesine temizlik + maske + nem terapisi',
                'original_price' => 1800,
                'discounted_price' => 1500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Saç Bakım & Keratin Paketi',
                'description' => 'Saç botoksu + keratin bakım + yağ terapisi',
                'original_price' => 1000,
                'discounted_price' => 800,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
