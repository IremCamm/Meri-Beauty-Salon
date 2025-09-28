<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServicePriceHistory extends Model
{
    use HasFactory;

    protected $fillable = ['service_id', 'price', 'changed_at'];
    public $timestamps = false;


    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public static function latestForService($serviceId)
    {
        return self::where('service_id', $serviceId)
            ->orderByDesc('changed_at')
            ->first();
    }
}
