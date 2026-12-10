<?php

namespace App\Http\Requests;

use App\Models\Game;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var Game $game */
        $game = $this->route('game');

        return [
            'account_id' => ['required', 'string', 'max:64'],
            'zone_id' => [Rule::requiredIf($game->needsZone()), 'nullable', 'string', 'max:32'],
            'product_id' => ['required', Rule::exists('products', 'id')->where('game_id', $game->id)->where('is_active', true)],
            'payment_method_id' => ['required', Rule::exists('payment_methods', 'id')->where('is_active', true)],
            'whatsapp' => ['nullable', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
        ];
    }

    public function attributes(): array
    {
        $game = $this->route('game');

        return [
            'account_id' => $game->account_label,
            'zone_id' => $game->zone_label ?? 'Zone ID',
            'product_id' => 'nominal',
            'payment_method_id' => 'metode pembayaran',
            'whatsapp' => 'nomor WhatsApp',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'exists' => ':attribute tidak tersedia.',
            'whatsapp.regex' => 'Format nomor WhatsApp tidak valid. Contoh: 081234567890.',
        ];
    }
}
