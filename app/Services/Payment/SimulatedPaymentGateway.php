<?php

namespace App\Services\Payment;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Gateway palsu untuk demo: membuat kode QR / nomor VA acak tanpa memanggil API apa pun.
 * Pembayaran "diterima" lewat tombol simulasi di halaman status pesanan.
 */
class SimulatedPaymentGateway implements PaymentGateway
{
    public function createTransaction(Order $order): PaymentResult
    {
        $method = $order->paymentMethod;

        $payload = match ($method->group) {
            'qris' => ['qr_string' => '00020101021226'.Str::upper(Str::random(40)).$order->total],
            'va' => ['pay_code' => '8808'.random_int(100000000000, 999999999999)],
            default => ['checkout_url' => route('orders.show', $order)],
        };

        return new PaymentResult(
            reference: 'SIM-'.Str::upper(Str::random(10)),
            payload: $payload,
            expiresAt: now()->addMinutes(15),
        );
    }

    public function parseCallback(Request $request): ?PaymentCallback
    {
        // Callback simulasi hanya bisa datang dari dalam aplikasi (lihat OrderController::simulatePayment).
        return null;
    }

    public function isSimulated(): bool
    {
        return true;
    }
}
