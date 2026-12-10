<?php

namespace App\Services\Supplier;

use App\Models\Game;
use App\Models\Order;
use Illuminate\Support\Str;

/**
 * Supplier palsu untuk demo.
 * - Nickname dibuat dari ID akun.
 * - ID akun yang berakhiran 0000 selalu gagal, supaya alur "gagal" juga bisa dicoba.
 */
class SimulatedSupplier implements Supplier
{
    public function checkNickname(Game $game, string $accountId, ?string $zoneId): ?string
    {
        if (str_ends_with($accountId, '0000')) {
            return null;
        }

        return 'Player'.Str::upper(substr(md5($game->slug.$accountId.$zoneId), 0, 5));
    }

    public function topup(Order $order): SupplierResult
    {
        if (str_ends_with($order->account_id, '0000')) {
            return new SupplierResult('failed', note: 'Akun tujuan tidak ditemukan (simulasi).');
        }

        return new SupplierResult(
            status: 'success',
            reference: 'SN'.now()->format('ymdHis').random_int(1000, 9999),
            note: $order->product->name.' berhasil dikirim (simulasi).',
        );
    }
}
