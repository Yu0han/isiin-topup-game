<?php

namespace App\Services\Payment;

final readonly class PaymentCallback
{
    public function __construct(
        public string $reference,
        public string $status, // paid, expired, failed
    ) {}
}
