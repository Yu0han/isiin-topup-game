<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = ['code', 'name', 'group', 'fee_flat', 'fee_percent', 'is_active', 'sort'];

    protected function casts(): array
    {
        return [
            'fee_flat' => 'integer',
            'fee_percent' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function feeFor(int $amount): int
    {
        return (int) ceil($amount * $this->fee_percent / 100) + $this->fee_flat;
    }

    public function groupLabel(): string
    {
        return match ($this->group) {
            'qris' => 'Semua e-wallet & m-banking',
            'ewallet' => 'E-wallet',
            'va' => 'Transfer bank',
            default => ucfirst($this->group),
        };
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort');
    }
}
