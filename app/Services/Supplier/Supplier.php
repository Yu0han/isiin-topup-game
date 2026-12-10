<?php

namespace App\Services\Supplier;

use App\Models\Game;
use App\Models\Order;

interface Supplier
{
    /** Cari nickname akun game. null kalau supplier tidak mendukung atau akun tidak ditemukan. */
    public function checkNickname(Game $game, string $accountId, ?string $zoneId): ?string;

    /** Kirim pesanan ke supplier. */
    public function topup(Order $order): SupplierResult;
}
