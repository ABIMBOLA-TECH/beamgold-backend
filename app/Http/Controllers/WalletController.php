<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Models\Wallet;
use App\Models\Transaction;

class WalletController extends Controller
{
    /**
     * Show wallet balance and transaction history (User)
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $wallet = Wallet::firstOrCreate(['user_id' => $user->id]);
        $transactions = Transaction::where('user_id', $user->id)->latest()->get();

        return response()->json([
            'balance' => $wallet->balance,
            'transactions' => $transactions
        ]);
    }

    /**
     * Initiate wallet funding via Paystack (User)
     */
    public function initiateFunding(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
            'payment_method' => 'required|string|in:paystack,transfer'
        ]);

        $user = $request->user();
        $reference = Str::uuid();

        Transaction::create([
            'user_id' => $user->id,
            'reference' => $reference,
            'amount' => $request->amount,
            'status' => 'pending',
            'type' => 'funding',
            'meta' => ['method' => $request->payment_method]
        ]);

        $response = Http::withToken(env('PAYSTACK_SECRET_KEY'))->post('https://api.paystack.co/transaction/initialize', [
            'email' => $user->email,
            'amount' => $request->amount * 100,
            'reference' => $reference,
            'callback_url' => url('/api/confirm-funding')
        ]);

        if (!$response->successful()) {
            Log::error('Paystack init error:', ['response' => $response->json()]);
            return response()->json(['error' => 'Unable to initiate payment'], 500);
        }

        return response()->json([
            'authorization_url' => $response['data']['authorization_url'],
            'reference' => $reference
        ]);
    }

    /**
     * Confirm wallet funding after Paystack payment (User)
     */
    public function confirmFunding(Request $request)
    {
        $reference = $request->reference;
        $transaction = Transaction::where('reference', $reference)->firstOrFail();

        if ($transaction->status === 'pending') {
            $transaction->update(['status' => 'success']);

            $wallet = Wallet::firstOrCreate(['user_id' => $transaction->user_id]);
            $wallet->increment('balance', $transaction->amount);
        }

        return response()->json(['message' => 'Wallet funded successfully']);
    }

    /**
     * Admin: View all wallets (with optional user_id filter)
     */
    public function adminIndex(Request $request)
    {
        $query = Wallet::with('user');

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $wallets = $query->select('id', 'user_id', 'balance', 'updated_at')->latest()->get();

        return response()->json($wallets);
    }

    /**
     * Admin: Manually fund a user's wallet
     */
    public function adminFund(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:100'
        ]);

        $wallet = Wallet::firstOrCreate(['user_id' => $request->user_id]);
        $wallet->increment('balance', $request->amount);

        Transaction::create([
            'user_id' => $request->user_id,
            'reference' => Str::uuid(),
            'amount' => $request->amount,
            'status' => 'success',
            'type' => 'admin_fund',
            'meta' => ['admin_id' => $request->user()->id]
        ]);

        return response()->json(['message' => 'Wallet funded by admin']);
    }

    /**
     * Admin: Reverse a transaction
     */
    public function adminReverse(Request $request)
    {
        $request->validate([
            'reference' => 'required|exists:transactions,reference'
        ]);

        $transaction = Transaction::where('reference', $request->reference)->firstOrFail();

        if ($transaction->status !== 'success') {
            return response()->json(['error' => 'Only successful transactions can be reversed'], 400);
        }

        $wallet = Wallet::where('user_id', $transaction->user_id)->firstOrFail();

        if ($wallet->balance < $transaction->amount) {
            return response()->json(['error' => 'Insufficient balance to reverse'], 400);
        }

        $wallet->decrement('balance', $transaction->amount);
        $transaction->update(['status' => 'reversed']);

        Transaction::create([
            'user_id' => $transaction->user_id,
            'reference' => Str::uuid(),
            'amount' => -$transaction->amount,
            'status' => 'success',
            'type' => 'admin_reverse',
            'meta' => [
                'original_reference' => $transaction->reference,
                'admin_id' => $request->user()->id
            ]
        ]);

        return response()->json(['message' => 'Transaction reversed successfully']);
    }
}
