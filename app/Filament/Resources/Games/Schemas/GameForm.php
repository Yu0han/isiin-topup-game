<?php

namespace App\Filament\Resources\Games\Schemas;

use App\Enums\Platform;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GameForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('initials')
                    ->required(),
                ColorPicker::make('color')
                    ->required()
                    ->default('#3A3A46'),
                TextInput::make('item_name')
                    ->required(),
                Select::make('platform')
                    ->options(Platform::class)
                    ->required(),
                TextInput::make('account_label')
                    ->required()
                    ->default('User ID'),
                TextInput::make('zone_label')
                    ->helperText('Kosongkan kalau game tidak butuh Zone ID / server.'),
                Textarea::make('account_hint')
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->required(),
                TextInput::make('sort')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
