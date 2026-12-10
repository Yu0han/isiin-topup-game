<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use App\Services\Payment\PaymentGateway;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function __invoke(Request $request, PaymentGateway $gateway, OrderService $orders): JsonResponse
    {
        $callback = $gateway->parseCallback($request);

        if (! $callback) {
            return response()->json(['success' => false, 'message' => 'Tanda tangan tidak valid'], 403);
        }

        $order = Order::where('payment_reference', $callback->reference)->first();

        if (! $order) {
            return response()->json(['success' => false, 'message' => 'Pesanan tidak ditemukan'], 404);
        }

        match ($callback->status) {
            'paid' => $orders->markPaid($order),
            'expired' => $orders->markExpired($order),
            default => null,
        };

        return response()->json(['success' => true]);
    }
}
