<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\MembershipTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;

class MembershipController extends Controller
{
    private function setupMidtrans(): void
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = (bool) config('services.midtrans.is_sanitized');
        Config::$is3ds = (bool) config('services.midtrans.is_3ds');
    }

    public function pay(Request $request)
    {
        $user = auth()->user();

        if ($user->tipe === 'vip') {
            return response()->json([
                'status' => 'already_vip',
                'message' => 'Akun kamu sudah VIP.',
            ], 200);
        }

        $this->setupMidtrans();

        $amount = 89000;

        $transaction = MembershipTransaction::create([
            'user_id' => $user->id,
            'order_id' => 'VIP-'.$user->id.'-'.now()->format('YmdHis'),
            'plan' => 'vip',
            'amount' => $amount,
            'payment_status' => 'pending',
        ]);

        $params = [
            'transaction_details' => [
                'order_id' => $transaction->order_id,
                'gross_amount' => $amount,
            ],

            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
            ],

            'item_details' => [
                [
                    'id' => 'VIP-MEMBER',
                    'price' => $amount,
                    'quantity' => 1,
                    'name' => 'Upgrade VIP Member',
                ],
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            $transaction->update([
                'snap_token' => $snapToken,
            ]);

            return response()->json([
                'status' => 'success',
                'snap_token' => $snapToken,
                'order_id' => $transaction->order_id,
            ]);

        } catch (\Exception $e) {
            $transaction->update([
                'payment_status' => 'failed',
                'midtrans_response' => [
                    'error' => $e->getMessage(),
                ],
            ]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function success(string $orderId)
    {
        $transaction = MembershipTransaction::with('user')
            ->where('order_id', $orderId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return redirect()
            ->route('member.plan')
            ->with('success', 'Pembayaran berhasil. Membership kamu sedang diproses.');
    }

    public function pending(string $orderId)
    {
        $transaction = MembershipTransaction::with('user')
            ->where('order_id', $orderId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return redirect()
            ->route('member.plan')
            ->with('success', 'Pembayaran sedang diproses. Silakan tunggu konfirmasi dari Midtrans.');
    }

    public function notification(Request $request)
    {
        $payload = $request->all();

        $orderId = $payload['order_id'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;

        if (! $orderId || ! $transactionStatus) {
            return response()->json([
                'message' => 'Invalid notification payload.',
            ], 400);
        }

        $membershipTransaction = MembershipTransaction::with('user')
            ->where('order_id', $orderId)
            ->first();

        if (! $membershipTransaction) {
            return response()->json([
                'message' => 'Transaction not found.',
            ], 404);
        }

        DB::transaction(function () use ($membershipTransaction, $payload, $transactionStatus, $fraudStatus) {
            $isPaid = false;

            if ($transactionStatus === 'settlement') {
                $isPaid = true;
            }

            if ($transactionStatus === 'capture') {
                $isPaid = $fraudStatus === 'accept' || $fraudStatus === null;
            }

            if ($isPaid) {
                $membershipTransaction->update([
                    'payment_status' => $transactionStatus,
                    'payment_type' => $payload['payment_type'] ?? null,
                    'transaction_id' => $payload['transaction_id'] ?? null,
                    'midtrans_response' => $payload,
                    'paid_at' => now(),
                ]);

                $membershipTransaction->user->update([
                    'tipe' => 'vip',
                ]);

                return;
            }

            if (in_array($transactionStatus, ['pending', 'expire', 'cancel', 'deny', 'failure'])) {
                $membershipTransaction->update([
                    'payment_status' => $transactionStatus,
                    'payment_type' => $payload['payment_type'] ?? null,
                    'transaction_id' => $payload['transaction_id'] ?? null,
                    'midtrans_response' => $payload,
                ]);
            }
        });

        return response()->json([
            'message' => 'Notification processed.',
        ]);
    }
}
