<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackagePriceHistory extends Model
{
    use HasFactory;

    protected $fillable = ['package_id', 'original_price', 'discounted_price', 'changed_at'];

    public $timestamps = false;

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
