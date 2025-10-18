<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order; // ✅ Import the Order model

class DashboardController extends Controller
{
    /**
     * Return authenticated user's profile.
     */
    public function profile(Request $request)
    {
        return response()->json($request->user());
    }

    /**
     * Return authenticated user's orders list.
     */
    public function orders(Request $request)
    {
        return response()->json(
            $request->user()->orders()->with('items')->latest()->get()
        );
    }

    /**
     * Return authenticated user's wishlist.
     */
    public function wishlist(Request $request)
    {
        return response()->json($request->user()->wishlist);
    }

   /**
 * Display a specific order belonging to the authenticated user.
 *
 * @param \App\Models\Order $order
 * @return \Illuminate\Http\JsonResponse
 */
public function show(Order $order)
{
    if ($order->user_id !== auth()->id()) {
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    return response()->json($order->load('items'));
}

}
