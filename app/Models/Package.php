<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Package extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'staff_id', 'duration', 'original_price', 'discounted_price'];

    protected $casts = [
        'original_price' => 'decimal:2',
        'discounted_price' => 'decimal:2',
    ];

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'package_services');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
    public function staff()
    {
        return $this->belongsToMany(Staff::class, 'package_staff');
    }
    public function priceHistories()
    {
        return $this->hasMany(PackagePriceHistory::class);
    }

    public function latestPriceHistory()
    {
        return $this->hasOne(PackagePriceHistory::class)->latestOfMany('changed_at');
    }

    public function getOriginalPriceAttribute()
    {
        return $this->latestPriceHistory->first()?->new_original_price ?? 0;
    }

    public function getDiscountedPriceAttribute()
    {
        return $this->latestPriceHistory->first()?->new_discounted_price ?? 0;
    }

    public function showPackages()
    {
        // Paketler ve en son fiyat geçmişlerini al
        $packages = Package::with(['priceHistories' => function($query) {
            $query->latest('changed_at');
        }])->get();

        // 'packages' view'ine veri gönder
        return view('layouts', ['packages' => $packages]);
    }

    public function calculateDuration()
    {
        $totalDuration = 0;
        foreach ($this->services as $service) {
            $totalDuration += (int) $service->duration;
        }
        return $totalDuration;
    }

}
