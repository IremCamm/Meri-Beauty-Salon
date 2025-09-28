<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class AdminMessageController extends Controller
{
    public function index(Request $request)
    {
        $query = Message::query();


        if ($request->has('name') && !empty($request->name)) {
            $query->whereHas('user', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->name . '%');
            });
        }

        // Filtreleme: Mesaj
        if ($request->has('message') && !empty($request->message)) {
            $query->where('content', 'like', '%' . $request->message . '%');
        }

        // Filtreleme: Cevap
        if ($request->has('reply') && !empty($request->reply)) {
            $query->where('reply', 'like', '%' . $request->reply . '%');
        }

        // Filtreleme: İşlem
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', 'like', '%' . $request->status . '%');
        }

        // Mesajları al
        $messages = $query->get();

        return view('admin.messages.index', compact('messages'));
    }

    public function reply(Request $request, $id)
    {
        $request->validate([
            'reply' => 'required|string'
        ]);

        $message = Message::findOrFail($id);
        $message->update(['reply' => $request->reply]);

        return redirect()->back()->with('success', 'Mesaj yanıtlandı.');
    }
}
