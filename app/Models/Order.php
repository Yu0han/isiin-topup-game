<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'invoice', 'game_id', 'product_id', 'payment_method_id', 'account_id', 'zone_id',
        'nickname', 'whatsapp', 'price', 'fee', 'total', 'status', 'payment_reference',
        'payment_payload', 'supplier_reference', 'supplier_note', 'expires_at', 'paid_at', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'payment_payload' => 'array',
            'expires_at' => 'datetime',
            'paid_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'invoice';
    }

    public static function newInvoice(): string
    {
        return 'INV-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function accountLabel(): string
    {
        return $this->zone_id ? "{$this->account_id} ({$this->zone_id})" : $this->account_id;
    }
}
