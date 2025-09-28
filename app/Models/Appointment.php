<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'staff_id',
        'appointment_date',
        'status',
        'total_price',
        'final_price',
        'service_id',
        'package_id',
        'user_id',
        'notes'
    ];

    protected $casts = [
        'appointment_date' => 'datetime',
        'total_price' => 'decimal:2',
        'final_price' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(AppointmentService::class);
    }

    public function appointmentServices(): HasMany
    {
        return $this->hasMany(AppointmentService::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function getPaymentTotalPaidAttribute()
    {
        return $this->payments->sum('paid_amount');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class); // Bir randevu bir hizmete sahiptir.
    }

    // Package ilişkilendirmesi
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class); // Bir randevu bir pakete sahiptir.
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($appointment) {
            Payment::create([
                'customer_id' => $appointment->customer_id,
                'appointment_id' => $appointment->id,
                'amount' => $appointment->final_price, // İndirim varsa indirimli fiyat
                'paid_amount' => 0, // Başlangıçta ödeme yapılmamış
                'remaining_amount' => $appointment->final_price,
                'payment_method' => 'cash',
                'status' => 'pending',
            ]);
        });
    }
}
