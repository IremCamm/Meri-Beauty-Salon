<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'price', 'staff_id', 'duration', 'image'];

    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(Package::class, 'package_service');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
    public function priceHistories()
    {
        return $this->hasMany(ServicePriceHistory::class);
    }

    public function latestPrice()
    {
        return $this->hasOne(ServicePriceHistory::class)->latest('changed_at');
    }
}
