<?php

namespace App\Providers;

use App\Services\Payment\PaymentGateway;
use App\Services\Payment\SimulatedPaymentGateway;
use App\Services\Payment\TripayPaymentGateway;
use App\Services\Supplier\DigiflazzSupplier;
use App\Services\Supplier\SimulatedSupplier;
use App\Services\Supplier\Supplier;
use App\Support\Rupiah;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PaymentGateway::class, fn () => match (config('topup.payment_driver')) {
            'tripay' => new TripayPaymentGateway(config('topup.tripay')),
            default => new SimulatedPaymentGateway,
        });

        $this->app->singleton(Supplier::class, fn () => match (config('topup.supplier_driver')) {
            'digiflazz' => new DigiflazzSupplier(config('topup.digiflazz')),
            default => new SimulatedSupplier,
        });
    }

    public function boot(): void
    {
        Blade::directive('rupiah', fn (string $expression) => '<?php echo e('.Rupiah::class."::format({$expression})); ?>");
    }
}
