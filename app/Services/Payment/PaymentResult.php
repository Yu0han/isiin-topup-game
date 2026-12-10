<?php

namespace App\Services\Payment;

use Carbon\CarbonInterface;

final readonly class PaymentResult
{
    /**
     * @param  array{qr_string?: string, pay_code?: string, checkout_url?: string}  $payload
     */
    public function __construct(
        public string $reference,
        public array $payload,
        public CarbonInterface $expiresAt,
    ) {}
}
