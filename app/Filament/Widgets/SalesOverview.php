<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Support\Rupiah;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class SalesOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '15s';

    protected function getStats(): array
    {
        $today = Order::whereDate('created_at', today());
        $success = Order::where('status', OrderStatus::Success);

        $profit = (clone $success)
            ->join('products', 'products.id', '=', 'orders.product_id')
            ->sum(DB::raw('orders.price - products.cost_price'));

        return [
            Stat::make('Pesanan hari ini', (clone $today)->count()),
            Stat::make('Pendapatan (berhasil)', Rupiah::format((clone $success)->sum('orders.price'))),
            Stat::make('Estimasi laba', Rupiah::format((int) $profit)),
            Stat::make('Menunggu bayar', Order::where('status', OrderStatus::Pending)->count()),
        ];
    }
}
