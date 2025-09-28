<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\PackagePriceHistory;
use App\Models\Service;
use Illuminate\Database\Seeder;

class PackageServiceSeeder extends Seeder
{
    public function run(): void
    {
        $basicPackage = Package::create([
            'name' => 'Temel Güzellik Paketi',
            'description' => 'Cilt Bakımı, Saç Bakımı, Protez Tırnak',
            'duration' => 0,
            'original_price' => 2900,
            'discounted_price' => 2500,
        ]);

        $luxuryPackage = Package::create([
            'name' => 'Lüks Güzellik Paketi',
            'description' => 'Cilt Bakımı, Saç Bakımı, Masaj, Protez Tırnak',
            'duration' => 0,
            'original_price' => 3500,
            'discounted_price' => 3000,
        ]);

        $vipPackage = Package::create([
            'name' => 'VIP Güzellik Paketi',
            'description' => 'Lazer Epilasyon, Kalıcı Makyaj, Cilt Bakımı, Masaj, Saç Bakımı',
            'duration' => 0,
            'original_price' => 4750,
            'discounted_price' => 4200,
        ]);

        $laserPackage = Package::create([
            'name' => 'Lazer Epilasyon Paketi',
            'description' => 'Tüm vücut lazer epilasyon + ek seans hediyeli',
            'duration' => 0,
            'original_price' => 5500,
            'discounted_price' => 5000,
        ]);

        $skinCarePackage = Package::create([
            'name' => 'Cilt Bakımı ve Peeling Paketi',
            'description' => 'Derinlemesine temizlik + maske + nem terapisi',
            'duration' => 0,
            'original_price' => 1800,
            'discounted_price' => 1500,
        ]);

        $hairCarePackage = Package::create([
            'name' => 'Saç Bakım & Keratin Paketi',
            'description' => 'Saç botoksu + keratin bakım + yağ terapisi',
            'duration' => 0,
            'original_price' => 1000,
            'discounted_price' => 800,
        ]);

        // Fiyat geçmişi ekle
        $this->addPriceHistory($basicPackage->id, 2900, 2500);
        $this->addPriceHistory($luxuryPackage->id, 3500, 3000);
        $this->addPriceHistory($vipPackage->id, 4750, 4200);
        $this->addPriceHistory($laserPackage->id, 5500, 5000);
        $this->addPriceHistory($skinCarePackage->id, 1800, 1500);
        $this->addPriceHistory($hairCarePackage->id, 1000, 800);

        // Staff ataması yapalım (sadece 1 kişi atanabilir çünkü foreign key var)
        $basicPackage->update(['staff_id' => 3]);
        $luxuryPackage->update(['staff_id' => 3]);
        $vipPackage->update(['staff_id' => 2]);
        $laserPackage->update(['staff_id' => 2]);
        $skinCarePackage->update(['staff_id' => 3]);
        $hairCarePackage->update(['staff_id' => 1]);

        // Hizmetleri bağla ve süreyi güncelle
        $this->attachServicesAndSetDuration($basicPackage, [5, 6, 1]); // Cilt Bakımı, Saç Bakımı, Protez Tırnak
        $this->attachServicesAndSetDuration($luxuryPackage, [5, 6, 3, 1]);
        $this->attachServicesAndSetDuration($vipPackage, [4, 2, 5, 3, 6]);
        $this->attachServicesAndSetDuration($laserPackage, [4]);
        $this->attachServicesAndSetDuration($skinCarePackage, [5]);
        $this->attachServicesAndSetDuration($hairCarePackage, [6]);
    }

    private function addPriceHistory($packageId, $originalPrice, $discountedPrice)
    {
        PackagePriceHistory::create([
            'package_id' => $packageId,
            'original_price' => $originalPrice,
            'discounted_price' => $discountedPrice,
            'changed_at' => now(),
        ]);
    }

    private function attachServicesAndSetDuration(Package $package, array $serviceIds)
    {
        $package->services()->sync($serviceIds);
        $totalDuration = Service::whereIn('id', $serviceIds)->sum('duration');
        $package->update(['duration' => $totalDuration]);
    }
}
