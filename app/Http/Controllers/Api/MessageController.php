<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message;
use App\Events\MessageSent;


class MessageController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'sender_id' => 'required|exists:users,id',
            'receiver_id' => 'required|exists:users,id',
            'ciphertext' => 'required|string',
            'iv' => 'nullable|string',
        ]);
        $msg = Message::create([
            'sender_id' => $request->sender_id,
            'receiver_id' => $request->receiver_id,
            'ciphertext' => $request->ciphertext,
            'iv' => $request->iv,
        ]);

        // Broadcast event (so receiver's client can listen)
        broadcast(new MessageSent($msg))->toOthers(); // requires Broadcast setup

        return response()->json(['status' => 'ok','message' => $msg]);
    }

    // fetch messages for authenticated user (simple)
    public function inbox(Request $request)
    {
        $user = $request->user();
        $msgs = Message::where('receiver_id', $user->id)->latest()->get();
        return response()->json($msgs);
    }
}
