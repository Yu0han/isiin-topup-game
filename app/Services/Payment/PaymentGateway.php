<?php

namespace App\Services\Payment;

use App\Models\Order;
use Illuminate\Http\Request;

interface PaymentGateway
{
    /** Buat tagihan di payment gateway untuk pesanan ini. */
    public function createTransaction(Order $order): PaymentResult;

    /**
     * Validasi callback/webhook dari payment gateway.
     * Kembalikan null kalau tanda tangan tidak valid.
     */
    public function parseCallback(Request $request): ?PaymentCallback;

    /** true kalau gateway ini hanya simulasi (tombol "Simulasikan pembayaran" ditampilkan). */
    public function isSimulated(): bool;
}
