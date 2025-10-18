<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function handlePaystack(Request $request)
    {
        $event = $request->input('event');

        if ($event === 'charge.success') {
            $reference = $request->input('data.reference');
            // Find order by reference and mark as paid
            // Send confirmation, update DB, etc.
        }

        return response()->json(['status' => 'received'], 200);
    }
}
