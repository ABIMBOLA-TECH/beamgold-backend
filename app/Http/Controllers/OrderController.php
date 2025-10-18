<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Product;
use App\Models\Wallet;
use App\Models\Transaction;

class OrderController extends Controller
{
    /**
     * Store a new order
     */
    public function store(Request $request)
    {
        $user = $request->user();
        $useWallet = $request->boolean('use_wallet');

        $validated = $request->validate([
            'cart' => 'required|array|min:1',
            'shipping.name' => 'required|string|max:255',
            'shipping.phone' => 'required|string|max:20',
            'shipping.address' => 'required|string|max:255',
            'shipping.state' => 'required|string|max:100',
            'total' => 'required|numeric|min:1',
            'payment_method' => 'required|string|in:paystack,wallet,transfer'
        ]);

        Log::info('Validated cart:', $validated['cart']);

        $shipping = $validated['shipping'];
        $total = $validated['total'];

        if ($useWallet) {
            $wallet = Wallet::firstOrCreate(['user_id' => $user->id]);

            if ($wallet->balance < $total) {
                return response()->json(['error' => 'Insufficient wallet balance'], 422);
            }

            $wallet->decrement('balance', $total);

            Transaction::create([
                'user_id' => $user->id,
                'reference' => 'wallet-' . uniqid(),
                'amount' => $total,
                'status' => 'success',
                'type' => 'payment'
            ]);

            $paymentStatus = 'paid';
        } else {
            $paymentStatus = 'pending';
        }

        $order = Order::create([
            'user_id' => $user->id,
            'shipping_name' => $shipping['name'],
            'shipping_phone' => $shipping['phone'],
            'shipping_address' => $shipping['address'],
            'shipping_state' => $shipping['state'],
            'payment_method' => $validated['payment_method'],
            'status' => $paymentStatus,
            'total' => $total
        ]);

        foreach ($validated['cart'] as $item) {
            $product = Product::find($item['id']);
            if (!$product) {
                return response()->json(['error' => 'Invalid product ID: ' . $item['id']], 422);
            }

            $order->items()->create([
                'product_name' => $item['name'],
                'qty' => $item['qty'],
                'price' => $item['price'],
                'product_id' => $item['id']
            ]);
        }

        Log::info('Order created with total:', ['total' => $total]);

        return response()->json([
            'message' => 'Order placed successfully',
            'order_id' => $order->id
        ]);
    }

    /**
     * Verify Paystack payment and update order status + reduce stock
     */
    public function verifyPayment(Request $request)
    {
        $reference = $request->reference;
        $orderId = $request->order_id;

        $response = Http::withToken(env('PAYSTACK_SECRET_KEY'))
            ->get("https://api.paystack.co/transaction/verify/{$reference}");

        if ($response->successful() && $response['data']['status'] === 'success') {
            $order = Order::with('items')->find($orderId);
            if (!$order) {
                return response()->json(['message' => 'Order not found'], 404);
            }

            try {
                DB::transaction(function () use ($order, $reference) {
                    foreach ($order->items as $item) {
                        $product = Product::lockForUpdate()->find($item->product_id);
                        if ($product && $product->stock >= $item->qty) {
                            $product->stock -= $item->qty;
                            $product->save();
                        } else {
                            throw new \Exception('Insufficient stock for ' . ($product->name ?? 'Unknown product'));
                        }
                    }

                    $order->status = 'paid';
                    $order->payment_reference = $reference;
                    $order->save();
                });

                return response()->json([
                    'message' => 'Payment verified and stock updated',
                    'updated_stock' => $order->items->map(function ($item) {
                        return [
                            'product_id' => $item->product_id,
                            'remaining_stock' => Product::find($item->product_id)?->stock
                        ];
                    })
                ]);
            } catch (\Exception $e) {
                Log::error('Stock update failed:', ['error' => $e->getMessage()]);
                return response()->json(['message' => $e->getMessage()], 400);
            }
        }

        return response()->json(['message' => 'Payment failed'], 400);
    }
}
