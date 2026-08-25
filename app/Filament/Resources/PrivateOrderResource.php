<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PrivateOrderResource\Pages;
use App\Models\PrivateOrder;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class PrivateOrderResource extends Resource
{
    protected static ?string $model = PrivateOrder::class;
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?int $navigationSort = 5;

    public static function getNavigationGroup(): ?string
    {
        return __('order.orders');
    }

    public static function getLabel(): ?string
    {
        return __('private_order.private_orders');
    }

    public static function getPluralLabel(): string
    {
        return __('private_order.private_orders');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label(__('user.name'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.email')
                    ->label(__('user.email'))
                    ->copyable()
                    ->copyMessage(__('user.email_copied'))
                    ->copyMessageDuration(1500)
                    ->formatStateUsing(fn($state) => $state ?: '-')
                    ->tooltip(fn($state) => $state)
                    ->icon('heroicon-o-envelope')
                    ->color('info'),

                Tables\Columns\TextColumn::make('user.phone')
                    ->label(__('user.phone'))
                    ->searchable()
                    ->formatStateUsing(fn($state) =>
                    $state
                        ? ('+'.$state)
                        : '-'
                    )
                    ->url(fn($record) =>
                    $record->user->phone
                        ? 'https://wa.me/' . preg_replace('/\D/', '', $record->user->phone)
                        : null,
                        shouldOpenInNewTab: true
                    )
                    ->color('success')
                    ->icon('heroicon-o-phone'),

                Tables\Columns\TextColumn::make('contant')
                    ->label(__('private_order.content'))
                    ->limit(60)
                    ->tooltip(fn($state) => $state)
                    ->searchable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPrivateOrders::route('/'),

        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }


    public static function canEdit(Model $record): bool
    {
        return false;
    }
}
