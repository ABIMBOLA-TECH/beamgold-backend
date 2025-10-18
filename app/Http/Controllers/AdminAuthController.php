<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function login(Request $request)
    {
        // ✅ Validate input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // ✅ Attempt login using 'admin' guard
        if (!Auth::guard('admin')->attempt($credentials)) {
            return response()->json(['message' => 'Invalid admin credentials'], 401);
        }

        // ✅ Get authenticated admin
        $admin = Auth::guard('admin')->user();

        /** @var \App\Models\Admin $admin */
        // ✅ Generate token
        $token = $admin->createToken('admin-token')->plainTextToken;

        // ✅ Return token and admin info
        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'user' => $admin,
        ]);
    }
}

