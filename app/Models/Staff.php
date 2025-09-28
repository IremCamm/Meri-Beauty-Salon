<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Staff extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'role', 'phone', 'email', 'user_id'];

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
    public function packages()
    {
        return $this->belongsToMany(Package::class, 'package_staff');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
