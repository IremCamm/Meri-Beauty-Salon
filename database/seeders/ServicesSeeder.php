<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServicePriceHistory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $servicesData = [
            [
                'name' => 'Protez Tırnak',
                'description' => 'Tırnaklarınıza estetik ve dayanıklılık kazandırın.',
                'staff_id' => 6,
                'duration' => 90,
                'price' => 950,
            ],
            [
                'name' => 'Kalıcı Makyaj',
                'description' => 'Doğal ve kalıcı güzellik için profesyonel uygulamalar.',
                'staff_id' => 5,
                'duration' => 30,
                'price' => 1200,
            ],
            [
                'name' => 'Masaj',
                'description' => 'Günün yorgunluğunu atın, rahatlayın.',
                'staff_id' => 4,
                'duration' => 30,
                'price' => 600,
            ],
            [
                'name' => 'Lazer Epilasyon',
                'description' => 'Pürüzsüz ve kalıcı sonuçlar için profesyonel lazer epilasyon hizmeti.',
                'staff_id' => 2,
                'duration' => 30,
                'price' => 1000,
            ],
            [
                'name' => 'Cilt Bakımı',
                'description' => 'Cildinizin sağlıklı ve parlak görünmesini sağlayan profesyonel bakım.',
                'staff_id' => 3,
                'duration' => 60,
                'price' => 1200,
            ],
            [
                'name' => 'Saç Bakımı',
                'description' => 'Saçlarınıza hak ettiği bakımı yaparak güçlendirin ve besleyin.',
                'staff_id' => 1,
                'duration' => 60,
                'price' => 750,
            ],
        ];

        foreach ($servicesData as $data) {
            // Service oluştur
            $service = Service::create([
                'name' => $data['name'],
                'description' => $data['description'],
                'staff_id' => $data['staff_id'],
                'duration' => $data['duration'],
                'price' => $data['price'], // Güncel fiyat services tablosuna da yazılıyor
            ]);

            // İlk fiyat geçmişe yazılıyor
            ServicePriceHistory::create([
                'service_id' => $service->id,
                'price' => $data['price'],
            ]);
        }
    }
}
