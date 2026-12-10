<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

/**
 * Data contoh untuk demo. Harga hanya ilustrasi, bukan harga resmi.
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            ['Mobile Legends', 'ML', '#3B2A8C', 'Diamond', 'mobile', 'User ID', 'Zone ID', 'User ID dan Zone ID ada di profil game, di bawah nama akun.', [
                ['5 Diamond', 1500], ['12 Diamond', 3500], ['28 Diamond', 8000], ['59 Diamond', 16500],
                ['86 Diamond', 24000], ['172 Diamond', 47500], ['257 Diamond', 71000], ['Weekly Diamond Pass', 28000],
            ]],
            ['Free Fire', 'FF', '#8C3A1E', 'Diamond', 'mobile', 'Player ID', null, 'Player ID ada di halaman profil game.', [
                ['5 Diamond', 1000], ['50 Diamond', 7500], ['70 Diamond', 10000], ['140 Diamond', 19500],
                ['355 Diamond', 48500], ['720 Diamond', 97000], ['Membership Mingguan', 29000],
            ]],
            ['PUBG Mobile', 'PM', '#6B5A1E', 'UC', 'mobile', 'Character ID', null, 'Character ID ada di halaman profil game.', [
                ['60 UC', 14500], ['325 UC', 72000], ['660 UC', 143000], ['1800 UC', 355000],
            ]],
            ['Honor of Kings', 'HK', '#7A2A4F', 'Token', 'mobile', 'Player ID', null, 'Player ID ada di halaman profil game.', [
                ['16 Token', 3000], ['80 Token', 15000], ['240 Token', 44000], ['400 Token', 73000],
            ]],
            ['Genshin Impact', 'GI', '#1E5A6B', 'Genesis Crystal', 'both', 'UID', 'Server', 'UID ada di pojok kanan bawah menu Paimon. Server: Asia, America, Europe, atau TW/HK/MO.', [
                ['60 Genesis Crystal', 15000], ['330 Genesis Crystal', 75000], ['1090 Genesis Crystal', 230000], ['Blessing of the Welkin Moon', 75000],
            ]],
            ['Roblox', 'RB', '#3A3A46', 'Robux', 'both', 'Username', null, 'Masukkan username Roblox (bukan display name).', [
                ['80 Robux', 15000], ['400 Robux', 72000], ['800 Robux', 142000],
            ]],
            ['Valorant', 'VL', '#8C2A33', 'Valorant Points', 'pc', 'Riot ID', null, 'Contoh Riot ID: NamaKamu#1234.', [
                ['125 VP', 15000], ['420 VP', 50000], ['700 VP', 80000], ['1375 VP', 155000],
            ]],
            ['Steam Wallet', 'ST', '#1E3A6B', 'Saldo Steam', 'pc', 'Email akun', null, 'Kode voucher dikirim ke email dan WhatsApp setelah pembayaran.', [
                ['Rp 12.000', 13500], ['Rp 45.000', 49500], ['Rp 90.000', 98000], ['Rp 250.000', 270000],
            ]],
        ];

        foreach ($games as $i => [$name, $ini, $color, $item, $platform, $accLabel, $zoneLabel, $hint, $products]) {
            $game = Game::updateOrCreate(['slug' => str($name)->slug()], [
                'name' => $name, 'initials' => $ini, 'color' => $color, 'item_name' => $item,
                'platform' => $platform, 'account_label' => $accLabel, 'zone_label' => $zoneLabel,
                'account_hint' => $hint, 'sort' => $i,
            ]);

            foreach ($products as $j => [$pName, $price]) {
                $game->products()->updateOrCreate(['sku' => $ini.str($pName)->slug('')->upper()->limit(12, '')], [
                    'name' => $pName,
                    'price' => $price,
                    'cost_price' => (int) round($price * 0.94),
                    'sort' => $j,
                ]);
            }
        }

        $methods = [
            ['QRIS', 'QRIS', 'qris', 0, 0.7],
            ['DANA', 'DANA', 'ewallet', 0, 1.5],
            ['OVO', 'OVO', 'ewallet', 0, 2],
            ['SHOPEEPAY', 'ShopeePay', 'ewallet', 0, 2],
            ['BCAVA', 'BCA Virtual Account', 'va', 4000, 0],
            ['BRIVA', 'BRI Virtual Account', 'va', 3500, 0],
            ['MANDIRIVA', 'Mandiri Virtual Account', 'va', 3500, 0],
        ];

        foreach ($methods as $i => [$code, $name, $group, $flat, $pct]) {
            PaymentMethod::updateOrCreate(['code' => $code], [
                'name' => $name, 'group' => $group, 'fee_flat' => $flat, 'fee_percent' => $pct, 'sort' => $i,
            ]);
        }
    }
}
