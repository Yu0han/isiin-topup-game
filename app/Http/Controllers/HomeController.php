<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\PaymentMethod;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'games' => Game::active()->withMin(['products' => fn ($q) => $q->where('is_active', true)], 'price')->get(),
            'paymentNames' => PaymentMethod::active()->pluck('name')->all(),
        ]);
    }
}
