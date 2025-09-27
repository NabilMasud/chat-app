<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    // Save public key for authenticated user
    public function storePublicKey(Request $request)
    {
        $request->validate(['public_key' => 'required|string']);
        $user = $request->user(); // using Sanctum or other auth
        $user->public_key = $request->public_key;
        $user->save();
        return response()->json(['status' => 'ok']);
    }

    // Get a user's public key
    public function getPublicKey($id)
    {
        $user = User::findOrFail($id);
        return response()->json(['public_key' => $user->public_key]);
    }
}
