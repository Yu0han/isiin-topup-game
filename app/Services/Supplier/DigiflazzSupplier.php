<?php

namespace App\Services\Supplier;

use App\Models\Game;
use App\Models\Order;
use Illuminate\Support\Facades\Http;

/**
 * Integrasi Digiflazz (prabayar). Aktifkan dengan SUPPLIER_DRIVER=digiflazz.
 * Dengan DIGIFLAZZ_TESTING=true, transaksi dikirim dalam mode testing (tidak memotong saldo).
 * Dokumentasi: https://developer.digiflazz.com/api/buyer/transaction
 */
class DigiflazzSupplier implements Supplier
{
    public function __construct(private readonly array $config) {}

    public function checkNickname(Game $game, string $accountId, ?string $zoneId): ?string
    {
        // Digiflazz tidak menyediakan cek nickname untuk semua game.
        return null;
    }

    public function topup(Order $order): SupplierResult
    {
        $username = $this->config['username'];

        $response = Http::post('https://api.digiflazz.com/v1/transaction', array_filter([
            'username' => $username,
            'buyer_sku_code' => $order->product->sku,
            'customer_no' => $order->account_id.($order->zone_id ?? ''),
            'ref_id' => $order->invoice,
            'sign' => md5($username.$this->config['api_key'].$order->invoice),
            'testing' => $this->config['testing'] ?: null,
        ]));

        $data = $response->json('data', []);

        return new SupplierResult(
            status: match ($data['status'] ?? null) {
                'Sukses' => 'success',
                'Pending' => 'pending',
                default => 'failed',
            },
            reference: $data['sn'] ?? null,
            note: $data['message'] ?? 'Tidak ada respons dari supplier.',
        );
    }
}
