<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = ['customer_id', 'appointment_id', 'amount','paid_amount','remaining_amount', 'payment_method', 'status'];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function updatePayment($amount)
    {
        $amount = (float) $amount;

        if ($amount <= 0 || $amount > $this->remaining_amount) {
            return false;
        }

        $this->paid_amount += $amount;
        $this->remaining_amount = $this->amount - $this->paid_amount;

        if ($this->remaining_amount <= 0) {
            $this->status = 'completed';
            $this->remaining_amount = 0;
        }

        $this->save();
    }

}
