<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        // Giriş yapan kullanıcıya ait mesajları al
        $messages = Message::where('user_id', auth()->id())->get();

        return view('user.mesajlarim', compact('messages'));
    }

}
