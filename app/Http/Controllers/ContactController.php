<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    /**
     * Construct metodu ile middleware eklenerek sadece giriş yapmış kullanıcıların erişebilmesi sağlandı.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * İletişim formu sayfasını gösterir.
     */
    public function index()
    {
        return view('user.iletisim');
    }

    /**
     * İletişim formundan gelen mesajları kaydeder.
     */
    public function store(Request $request)
    {

        $data = $request->validate([
            'content' => 'required|string', // "message" yerine "content" kullanılıyor
        ]);


        $user = Auth::user();


        Message::create([
            'user_id' => $user->id,

            'content' => $data['content'],
        ]);

        return back()->with('success', 'Mesajınız başarıyla gönderildi!');
    }

    private function middleware(string $string)
    {
    }
}
