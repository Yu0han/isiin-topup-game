<?php

namespace App\Services\Supplier;

final readonly class SupplierResult
{
    public function __construct(
        public string $status, // success, pending, failed
        public ?string $reference = null,
        public ?string $note = null,
    ) {}
}
