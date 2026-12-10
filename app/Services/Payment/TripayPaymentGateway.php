<?php

namespace App\Services\Payment;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Integrasi Tripay (closed payment). Aktifkan dengan PAYMENT_DRIVER=tripay dan isi kredensial
 * sandbox di .env. Dokumentasi: https://tripay.co.id/developer
 */
class TripayPaymentGateway implements PaymentGateway
{
    public function __construct(private readonly array $config) {}

    public function createTransaction(Order $order): PaymentResult
    {
        $merchantCode = $this->config['merchant_code'];
        $signature = hash_hmac('sha256', $merchantCode.$order->invoice.$order->total, $this->config['private_key']);

        $response = Http::withToken($this->config['api_key'])
            ->asForm()
            ->post($this->baseUrl().'/transaction/create', [
                'method' => $order->paymentMethod->code,
                'merchant_ref' => $order->invoice,
                'amount' => $order->total,
                'customer_name' => 'Pelanggan isiin.gg',
                'customer_email' => 'pelanggan@isiin.test',
                'customer_phone' => $order->whatsapp ?: '080000000000',
                'order_items' => [[
                    'sku' => $order->product->sku,
                    'name' => $order->game->name.' '.$order->product->name,
                    'price' => $order->total,
                    'quantity' => 1,
                ]],
                'callback_url' => route('webhooks.payment'),
                'return_url' => route('orders.show', $order),
                'expired_time' => now()->addMinutes(15)->timestamp,
                'signature' => $signature,
            ]);

        if (! $response->successful() || ! $response->json('success')) {
            throw new RuntimeException('Tripay: '.$response->json('message', 'gagal membuat transaksi'));
        }

        $data = $response->json('data');

        return new PaymentResult(
            reference: $data['reference'],
            payload: array_filter([
                'qr_string' => $data['qr_string'] ?? null,
                'pay_code' => $data['pay_code'] ?? null,
                'checkout_url' => $data['checkout_url'] ?? null,
            ]),
            expiresAt: Carbon::createFromTimestamp($data['expired_time']),
        );
    }

    public function parseCallback(Request $request): ?PaymentCallback
    {
        $expected = hash_hmac('sha256', $request->getContent(), $this->config['private_key']);

        if (! hash_equals($expected, (string) $request->header('X-Callback-Signature'))) {
            return null;
        }

        return new PaymentCallback(
            reference: (string) $request->input('reference'),
            status: match ($request->input('status')) {
                'PAID' => 'paid',
                'EXPIRED' => 'expired',
                default => 'failed',
            },
        );
    }

    public function isSimulated(): bool
    {
        return false;
    }

    private function baseUrl(): string
    {
        return $this->config['sandbox'] ? 'https://tripay.co.id/api-sandbox' : 'https://tripay.co.id/api';
    }
}
