<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserPaymentResource\Pages;
use App\Models\UserPayment;
use App\Models\Order;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Grid;

class UserPaymentResource extends Resource
{
    protected static ?string $model = UserPayment::class;
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?int $navigationSort = 4;

    public static function getNavigationGroup(): ?string
    {
        return __('order.orders');
    }

    public static function getLabel(): ?string
    {
        return __('order.payments');
    }

    public static function getPluralLabel(): string
    {
        return __('order.payments');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label(__('ID'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('order_number')
                    ->label(__('order.order_number'))
                    ->getStateUsing(function ($record) {
                        $order = Order::where('user_id', $record->user_id)
                            ->where('serviceable_id', $record->serviceable_id)
                            ->where('serviceable_type', $record->serviceable_type)
                            ->first();
                        return $order?->order_number ?? '-';
                    })
                    ->searchable(query: function ($query, string $search) {
                        $query->whereHas('user', function ($q) use ($search) {
                            $q->whereExists(function ($subQuery) use ($search) {
                                $subQuery->selectRaw('1')
                                    ->from('orders')
                                    ->whereColumn('orders.user_id', 'user_payments.user_id')
                                    ->whereColumn('orders.serviceable_id', 'user_payments.serviceable_id')
                                    ->where('orders.order_number', 'like', "%{$search}%");
                            });
                        });
                    })
                    ->copyable()
                    ->copyMessage(__('order.order_number_copied'))
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('serviceable.name')
                    ->label(__('order.service_name'))
                    ->formatStateUsing(fn($state, $record) =>
                        $record->serviceable?->getTranslation('name', app()->getLocale()) ?? '-'
                    ),

                Tables\Columns\TextColumn::make('serviceable.package.name')
                    ->label(__('order.package_name'))
                    ->formatStateUsing(fn($state, $record) =>
                        $record->serviceable?->package?->getTranslation('name', app()->getLocale()) ?? '-'
                    ),

                Tables\Columns\TextColumn::make('user.first_name')
                    ->label(__('user.name'))
                    ->formatStateUsing(fn($state, $record) => $record->user ? $record->user->first_name . ' ' . $record->user->last_name : '-')
                    ->icon('heroicon-o-user')
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('user.phone')
                    ->label(__('user.phone'))
                    ->formatStateUsing(fn($state) => $state ? ('+' . $state) : '-')
                    ->url(fn($record) => $record->user?->phone ? 'https://wa.me/' . preg_replace('/\D/', '', $record->user->phone) : null, shouldOpenInNewTab: true)
                    ->color('success')
                    ->icon('heroicon-o-phone'),

                Tables\Columns\TextColumn::make('amount')
                    ->label(__('order.amount'))
                    ->money('sar')
                    ->color('success')
                    ->weight('bold')
                    ->sortable(),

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
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label(__('user_payment.status'))
                    ->options([
                        'completed' => __('user_payment.completed'),
                        'pending' => __('user_payment.pending'),
                        'failed' => __('user_payment.failed'),
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make(__('user_payment.payment_details'))
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('id')
                                    ->label(__('ID')),

                                TextEntry::make('order_number')
                                    ->label(__('order.order_number'))
                                    ->getStateUsing(function ($record) {
                                        $order = Order::where('user_id', $record->user_id)
                                            ->where('serviceable_id', $record->serviceable_id)
                                            ->where('serviceable_type', $record->serviceable_type)
                                            ->first();
                                        return $order?->order_number ?? '-';
                                    })
                                    ->badge()
                                    ->color('primary')
                                    ->copyable(),

                                TextEntry::make('amount')
                                    ->label(__('order.amount'))
                                    ->money('sar')
                                    ->color('success'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextEntry::make('serviceable.name')
                                    ->label(__('order.service_name'))
                                    ->formatStateUsing(fn($state, $record) =>
                                        $record->serviceable?->getTranslation('name', app()->getLocale()) ?? '-'
                                    ),

                                TextEntry::make('serviceable.package.name')
                                    ->label(__('order.package_name'))
                                    ->formatStateUsing(fn($state, $record) =>
                                        $record->serviceable?->package?->getTranslation('name', app()->getLocale()) ?? '-'
                                    ),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextEntry::make('status')
                                    ->label(__('user_payment.status'))
                                    ->badge()
                                    ->color(fn($state) => match ($state) {
                                        'completed' => 'success',
                                        'pending' => 'warning',
                                        'failed' => 'danger',
                                        default => 'secondary',
                                    }),

                                TextEntry::make('created_at')
                                    ->label(__('user_payment.paid_at'))
                                    ->dateTime('Y-m-d H:i'),
                            ]),
                    ]),

                Section::make(__('user_payment.user_info'))
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('user.first_name')
                                    ->label(__('user.name'))
                                    ->formatStateUsing(fn($state, $record) => $record->user ? $record->user->first_name . ' ' . $record->user->last_name : '-'),

                                TextEntry::make('user.email')
                                    ->label(__('user.email'))
                                    ->copyable(),

                                TextEntry::make('user.phone')
                                    ->label(__('user.phone'))
                                    ->formatStateUsing(fn($state) => $state ? ('+' . $state) : '-')
                                    ->url(fn($record) => $record->user?->phone ? 'https://wa.me/' . preg_replace('/\D/', '', $record->user->phone) : null)
                                    ->color('success'),
                            ]),
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUserPayments::route('/'),
            'view' => Pages\ViewUserPayment::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
