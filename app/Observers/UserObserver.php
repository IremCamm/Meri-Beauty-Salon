<?php

namespace App\Observers;

use App\Models\User;
use App\Models\Staff;

class UserObserver
{
    public function updated(User $user)
    {
        // Eğer rol değiştiyse ve yeni rol staff ise
        if ($user->isDirty('role') && $user->role === 'staff') {
            // Staff tablosunda bu email ile kayıt var mı kontrol et
            $staff = Staff::where('email', $user->email)->first();
            
            // Eğer yoksa yeni kayıt oluştur
            if (!$staff) {
                Staff::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'user_id' => $user->id,
                    'role' => 'Personel',
                    'phone' => $user->phone ?? ''
                ]);
            }
        }
    }
} 