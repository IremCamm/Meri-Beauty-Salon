<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class HesapController extends Controller
{
    public function index()
    {
        // Giriş yapan kullanıcının bilgilerini alıyoruz
        $user = Auth::user();

        // Hesap bilgilerini 'user.hesap-bilgileri' sayfasına gönderiyoruz
        return view('user.hesap-bilgileri', compact('user'));
    }

    public function updatePassword(Request $request)
    {
        // Geçerli şifreyi doğrulama
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed', // Minimum 8 karakter ve şifre onay alanı
        ]);

        $user = Auth::user();

        // Mevcut şifrenin doğruluğunu kontrol etme
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mevcut şifre yanlış.']);
        }

        // Yeni şifreyi güncelleme
        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Şifreniz başarıyla güncellendi.');
    }
}
