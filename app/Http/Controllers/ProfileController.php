<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class ProfileController extends Controller
{
    // View profile
    public function show(Request $request)
    {
        return response()->json($request->user()->only([
            'name', 'email', 'phone','address', 'dob', 'gender'
        ]));
    }

    // Update profile
    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($request->user()->id)],
            'phone' => ['nullable', 'string'],
            'address' =>['nullable|string|max:255'],
            'dob' => ['nullable', 'date'],
            'gender' => ['nullable', 'in:male,female,other']
        ]);

        $request->user()->update($validated);

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $request->user()
        ], Response::HTTP_ACCEPTED);
    }
}
