<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class OrdersRelationManager extends RelationManager
{
    protected static string $relationship = 'orders';

    protected static ?string $recordTitleAttribute = 'order_number';

    public static function getTitle($ownerRecord, string $pageClass): string
    {
        return __('order.orders');
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->label(__('order.order_number'))
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('serviceable.name')
                    ->label(__('order.service_name'))
                    ->formatStateUsing(fn($state, $record) =>
                        $record->serviceable?->getTranslation('name', app()->getLocale()) ?? '-'
                    ),

                Tables\Columns\TextColumn::make('final_price')
                    ->label(__('order.final_price'))
                    ->money('sar')
                    ->color('success'),

                Tables\Columns\TextColumn::make('status')
                    ->label(__('order.status'))
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'pending' => 'warning',
                        'in_progress' => 'info',
                        'completed' => 'success',
                        default => 'secondary',
                    })
                    ->formatStateUsing(fn($state) => match ($state) {
                        'pending' => __('order.pending'),
                        'in_progress' => __('order.in_progress'),
                        'completed' => __('order.completed'),
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('order.created_at'))
                    ->dateTime('Y-m-d H:i'),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
