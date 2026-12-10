<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = ['game_id', 'name', 'sku', 'cost_price', 'price', 'is_active', 'sort'];

    protected function casts(): array
    {
        return [
            'cost_price' => 'integer',
            'price' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function margin(): int
    {
        return $this->price - $this->cost_price;
    }
}
