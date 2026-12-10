<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\PaymentMethod;
use Illuminate\View\View;

class GameController extends Controller
{
    public function show(Game $game): View
    {
        abort_unless($game->is_active, 404);

        return view('games.show', [
            'game' => $game,
            'products' => $game->products()->where('is_active', true)->get(['id', 'name', 'price'])->toArray(),
            'methods' => PaymentMethod::active()->get()->map(fn (PaymentMethod $m) => [
                'id' => $m->id,
                'name' => $m->name,
                'group' => $m->groupLabel(),
                'fee_flat' => $m->fee_flat,
                'fee_percent' => $m->fee_percent,
            ])->all(),
        ]);
    }
}
