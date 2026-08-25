<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use App\Models\Order;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class UserPaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'userPayments';

    protected static ?string $recordTitleAttribute = 'id';

    public static function getTitle($ownerRecord, string $pageClass): string
    {
        return __('order.payments');
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label(__('ID')),

                Tables\Columns\TextColumn::make('order_number')
                    ->label(__('order.order_number'))
                    ->getStateUsing(function ($record) {
                        $order = Order::where('user_id', $record->user_id)
                            ->where('serviceable_id', $record->serviceable_id)
                            ->where('serviceable_type', $record->serviceable_type)
                            ->first();
                        return $order?->order_number ?? '-';
                    })
                    ->copyable()
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('serviceable.name')
                    ->label(__('order.service_name'))
                    ->formatStateUsing(fn($state, $record) =>
                        $record->serviceable?->getTranslation('name', app()->getLocale()) ?? '-'
                    ),

                Tables\Columns\TextColumn::make('amount')
                    ->label(__('order.amount'))
                    ->money('sar')
                    ->color('success'),

                Tables\Columns\TextColumn::make('status')
                    ->label(__('user_payment.status'))
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'completed' => 'success',
                        'pending' => 'warning',
                        'failed' => 'danger',
                        default => 'secondary',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('user_payment.paid_at'))
                    ->dateTime('Y-m-d H:i'),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
