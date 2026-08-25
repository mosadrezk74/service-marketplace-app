<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PushNotificationResource\Pages;
use App\Models\Notification;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PushNotificationResource extends Resource
{
    protected static ?string $model = Notification::class;

    protected static ?int $navigationSort = 400;
    protected static ?string $navigationIcon = 'heroicon-o-bell';

    public static function getNavigationLabel(): string
    {
        return __('push_notification.navigation_label');
    }

    public static function getPluralLabel(): ?string
    {
        return __('push_notification.plural_label');
    }

    public static function getLabel(): ?string
    {
        return __('push_notification.singular_label');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('push_notification.navigation_group');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(__('push_notification.notification_content'))
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('title_ar')
                                    ->label(__('push_notification.title_ar'))
                                    ->maxLength(255)
                                    ->required(),

                                Forms\Components\TextInput::make('title_en')
                                    ->label(__('push_notification.title_en'))
                                    ->maxLength(255)
                                    ->required(),
                            ]),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Textarea::make('body_ar')
                                    ->label(__('push_notification.body_ar'))
                                    ->maxLength(500)
                                    ->rows(3)
                                    ->required(),

                                Forms\Components\Textarea::make('body_en')
                                    ->label(__('push_notification.body_en'))
                                    ->maxLength(500)
                                    ->rows(3)
                                    ->required(),
                            ]),
                    ]),

                Forms\Components\Section::make(__('push_notification.recipient_settings'))
                    ->schema([
                        Forms\Components\Select::make('recipient')
                            ->label(__('push_notification.select_users'))
                            ->options(function () {
                                $users = User::get()->mapWithKeys(function ($user) {
                                    $name = $user->full_name ?? $user->name ?? $user->email ?? __('push_notification.unknown_user') . ' #' . $user->id;
                                    return [$user->id => $name];
                                })->toArray();
                                $users = ['all' => __('push_notification.recipient_all')] + $users;
                                return $users;
                            })
                            ->searchable()
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn($query) => $query->where('type', 'AdminPushNotification'))
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label(__('push_notification.id'))
                    ->sortable()
                    ->limit(8),

                Tables\Columns\TextColumn::make('title')
                    ->label(__('push_notification.title_ar'))
                    ->formatStateUsing(fn($state) => is_array($state) ? ($state['ar'] ?? '-') : $state)
                    ->searchable()
                    ->limit(30)
                    ->weight('medium')
                    ->default('-'),

                Tables\Columns\TextColumn::make('body')
                    ->label(__('push_notification.body_ar'))
                    ->formatStateUsing(fn($state) => is_array($state) ? ($state['ar'] ?? '-') : $state)
                    ->searchable()
                    ->limit(40)
                    ->color('gray')
                    ->default('-'),

                Tables\Columns\TextColumn::make('user.name')
                    ->label(__('push_notification.recipient_type'))
                    ->badge()
                    ->color('info')
                    ->default(__('push_notification.recipient_all')),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('push_notification.sent_at'))
                    ->dateTime()
                    ->sortable()
                    ->since(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([])
            ->emptyStateHeading(__('push_notification.no_notifications'))
            ->emptyStateDescription(__('push_notification.no_notifications_description'))
            ->emptyStateIcon('heroicon-o-bell-slash');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPushNotifications::route('/'),
            'create' => Pages\CreatePushNotification::route('/create'),
            'view' => Pages\ViewPushNotification::route('/{record}'),
        ];
    }
}
