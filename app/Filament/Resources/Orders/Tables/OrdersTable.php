<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\OrderStatus;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->poll('10s')
            ->columns([
                TextColumn::make('invoice')->label('Invoice')->searchable()->copyable()->weight('bold'),
                TextColumn::make('game.name')->label('Game')->searchable(),
                TextColumn::make('product.name')->label('Item'),
                TextColumn::make('account_id')->label('Akun')
                    ->formatStateUsing(fn ($record) => $record->accountLabel())
                    ->description(fn ($record) => $record->nickname)
                    ->searchable(),
                TextColumn::make('paymentMethod.name')->label('Metode'),
                TextColumn::make('total')->label('Total')->money('IDR', locale: 'id')->sortable(),
                TextColumn::make('status')->label('Status')->badge(),
                TextColumn::make('supplier_note')->label('Catatan supplier')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->label('Dibuat')->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(OrderStatus::class),
                SelectFilter::make('game')->relationship('game', 'name'),
            ]);
    }
}
