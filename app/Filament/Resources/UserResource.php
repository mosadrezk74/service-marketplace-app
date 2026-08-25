<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\Grid;
use Illuminate\Database\Eloquent\Model;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string
    {
        return __('user.users');
    }

    public static function getLabel(): ?string
    {
        return __('user.user');
    }

    public static function getPluralLabel(): string
    {
        return __('user.users');
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count() ?: null;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label(__('ID'))
                    ->sortable(),

                Tables\Columns\ImageColumn::make('img')
                    ->label(__('user.image'))
                    ->circular()
                    ->defaultImageUrl(asset('images/default_profile.png')),

                Tables\Columns\TextColumn::make('first_name')
                    ->label(__('user.name'))
                    ->formatStateUsing(fn($state, $record) => $record->first_name . ' ' . $record->last_name)
                    ->searchable(['first_name', 'last_name'])
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('email')
                    ->label(__('user.email'))
                    ->searchable()
                    ->copyable()
                    ->copyMessage(__('user.email_copied'))
                    ->icon('heroicon-o-envelope')
                    ->color('info'),

                Tables\Columns\TextColumn::make('phone')
                    ->label(__('user.phone'))
                    ->searchable()
                    ->formatStateUsing(fn($state) => $state ? ('+' . $state) : '-')
                    ->url(fn($record) => $record->phone ? 'https://wa.me/' . preg_replace('/\D/', '', $record->phone) : null, shouldOpenInNewTab: true)
                    ->color('success')
                    ->icon('heroicon-o-phone'),

                Tables\Columns\TextColumn::make('activity')
                    ->label(__('user.activity'))
                    ->badge()
                    ->color('primary'),

                Tables\Columns\IconColumn::make('is_verified_email')
                    ->label(__('user.verified'))
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('orders_count')
                    ->label(__('user.orders_count'))
                    ->counts('orders')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('user.registered_at'))
                    ->dateTime('Y-m-d')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_verified_email')
                    ->label(__('user.verified'))
                    ->boolean()
                    ->trueLabel(__('user.verified_yes'))
                    ->falseLabel(__('user.verified_no')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make(__('user.basic_info'))
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                ImageEntry::make('img')
                                    ->label(__('user.image'))
                                    ->circular()
                                    ->defaultImageUrl(asset('images/default_profile.png')),

                                TextEntry::make('first_name')
                                    ->label(__('user.first_name')),

                                TextEntry::make('last_name')
                                    ->label(__('user.last_name')),

                                TextEntry::make('id')
                                    ->label(__('ID'))
                                    ->badge()
                                    ->color('primary'),
                            ]),

                        Grid::make(3)
                            ->schema([
                                TextEntry::make('email')
                                    ->label(__('user.email'))
                                    ->copyable()
                                    ->icon('heroicon-o-envelope'),

                                TextEntry::make('phone')
                                    ->label(__('user.phone'))
                                    ->formatStateUsing(fn($state) => $state ? ('+' . $state) : '-')
                                    ->url(fn($record) => $record->phone ? 'https://wa.me/' . preg_replace('/\D/', '', $record->phone) : null)
                                    ->icon('heroicon-o-phone')
                                    ->color('success'),

                                TextEntry::make('activity')
                                    ->label(__('user.activity'))
                                    ->badge()
                                    ->color('primary'),
                            ]),

                        Grid::make(3)
                            ->schema([
                                TextEntry::make('address')
                                    ->label(__('user.address'))
                                    ->icon('heroicon-o-map-pin'),

                                TextEntry::make('lang')
                                    ->label(__('user.language'))
                                    ->badge()
                                    ->formatStateUsing(fn($state) => $state === 'ar' ? 'العربية' : 'English'),

                                TextEntry::make('is_verified_email')
                                    ->label(__('user.verified'))
                                    ->badge()
                                    ->color(fn($state) => $state ? 'success' : 'danger')
                                    ->formatStateUsing(fn($state) => $state ? __('user.verified_yes') : __('user.verified_no')),
                            ]),
                    ]),

                Section::make(__('user.statistics'))
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                TextEntry::make('orders_count')
                                    ->label(__('user.orders_count'))
                                    ->state(fn($record) => $record->orders?->count() ?? 0)
                                    ->badge()
                                    ->color('info'),

                                TextEntry::make('payments_count')
                                    ->label(__('user.payments_count'))
                                    ->state(fn($record) => $record->userPayments?->count() ?? 0)
                                    ->badge()
                                    ->color('success'),

                                TextEntry::make('created_at')
                                    ->label(__('user.registered_at'))
                                    ->dateTime('Y-m-d H:i'),

                                TextEntry::make('last_active_at')
                                    ->label(__('user.last_active'))
                                    ->dateTime('Y-m-d H:i')
                                    ->placeholder(__('user.never')),
                            ]),
                    ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\OrdersRelationManager::class,
            RelationManagers\UserPaymentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'view' => Pages\ViewUser::route('/{record}'),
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

    public static function canDelete(Model $record): bool
    {
        return false;
    }
}
