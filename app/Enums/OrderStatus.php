<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum OrderStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Processing = 'processing';
    case Success = 'success';
    case Failed = 'failed';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu pembayaran',
            self::Paid => 'Dibayar',
            self::Processing => 'Diproses',
            self::Success => 'Berhasil',
            self::Failed => 'Gagal',
            self::Expired => 'Kedaluwarsa',
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'gray',
            self::Paid, self::Processing => 'info',
            self::Success => 'success',
            self::Failed, self::Expired => 'danger',
        };
    }

    /** Posisi di timeline status (0-3). */
    public function step(): int
    {
        return match ($this) {
            self::Pending, self::Expired => 0,
            self::Paid => 1,
            self::Processing, self::Failed => 2,
            self::Success => 3,
        };
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::Success, self::Failed, self::Expired], true);
    }
}
