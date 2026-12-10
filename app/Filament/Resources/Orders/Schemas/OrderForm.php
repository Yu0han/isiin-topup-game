<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\OrderStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('invoice')
                    ->required(),
                Select::make('game_id')
                    ->relationship('game', 'name')
                    ->required(),
                Select::make('product_id')
                    ->relationship('product', 'name')
                    ->required(),
                Select::make('payment_method_id')
                    ->relationship('paymentMethod', 'name')
                    ->required(),
                TextInput::make('account_id')
                    ->required(),
                TextInput::make('zone_id'),
                TextInput::make('nickname'),
                TextInput::make('whatsapp'),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('fee')
                    ->required()
                    ->numeric(),
                TextInput::make('total')
                    ->required()
                    ->numeric(),
                Select::make('status')
                    ->options(OrderStatus::class)
                    ->default('pending')
                    ->required(),
                TextInput::make('payment_reference'),
                Textarea::make('payment_payload')
                    ->columnSpanFull(),
                TextInput::make('supplier_reference'),
                TextInput::make('supplier_note'),
                DateTimePicker::make('expires_at'),
                DateTimePicker::make('paid_at'),
                DateTimePicker::make('completed_at'),
            ]);
    }
}
