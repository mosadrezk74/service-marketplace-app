<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerServiceMessageResource\Pages;
use App\Models\CustomerService;
use Filament\Forms;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CustomerServiceMessageResource extends Resource
{
    protected static ?string $model = CustomerService::class;
    protected static ?int $navigationSort = 5;

    public static function getNavigationGroup(): ?string
    {
        return __('customer_service.nav_message');
    }
    public static function getLabel(): ?string
    {
        return __('customer_service.messages');
    }

    public static function getPluralLabel(): ?string
    {
        return __('customer_service.messages');
    }



    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Message Details')
                    ->columnSpanFull()
                    ->tabs([
                        Forms\Components\Tabs\Tab::make(__('customer_service.message_data'))
                            ->icon('heroicon-o-chat-bubble-left')
                            ->schema([
                                Section::make(__('customer_service.message_data'))
                                    ->schema([
                                        Textarea::make('message')
                                            ->label(__('customer_service.message'))
                                            ->disabled()
                                            ->rows(4)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Forms\Components\Tabs\Tab::make(__('customer_service.admin_reply'))
                            ->schema([
                                Section::make(__('customer_service.admin_reply'))
                                    ->schema([
                                        Textarea::make('replay')
                                            ->label(__('customer_service.employee_reply'))
                                            ->required()
                                            ->rows(4)
                                            ->placeholder('اكتب رد الموظف هنا...')
                                            ->columnSpanFull(),

                                        Select::make('status')
                                            ->label(__('customer_service.status'))
                                            ->options([
                                                'pending'     => __('customer_service.pending'),
                                                'in_progress' => __('customer_service.in_progress'),
                                                'resolved'    => __('customer_service.resolved'),
                                                'refused'     => __('customer_service.refused'),
                                            ])
                                            ->required()
                                            ->native(false),

                                        Hidden::make('employee_id')->default(fn() => auth()->id()),
                                    ]),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label(__('customer_service.user'))
                    ->sortable()
                    ->searchable()
                    ->icon('heroicon-o-user')
                    ->weight('bold')
                    ->description(fn($record) => $record->user?->email),

                TextColumn::make('user.phone')
                    ->label(__('user.phone'))
                    ->searchable()
                    ->formatStateUsing(fn($state) =>
                    $state
                        ? ('+' . $state)
                        : '-'
                    )
                    ->url(fn($record) =>
                    $record->user?->phone
                        ? 'https://wa.me/' . preg_replace('/\D/', '', $record->user->phone)
                        : null,
                        shouldOpenInNewTab: true
                    )
                    ->color('success')
                    ->icon('heroicon-o-phone'),


                TextColumn::make('message')
                    ->label(__('customer_service.message'))
                    ->limit(30)
                    ->searchable()
                    ->tooltip(fn($record) => $record->message),

                TextColumn::make('status')
                    ->label(__('customer_service.status'))
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pending'     => 'gray',
                        'in_progress' => 'warning',
                        'resolved'    => 'success',
                        'refused'     => 'danger',
                        default       => 'gray',
                    })
                    ->formatStateUsing(fn($state) => __("customer_service.{$state}")),

                TextColumn::make('replay')
                    ->label(__('customer_service.replay'))
                    ->limit(25)
                    ->wrap()
                    ->formatStateUsing(fn($state) => $state ?: __('customer_service.not_replied'))
                    ->color(fn($state) => $state ? 'success' : 'danger')
                    ->tooltip(fn($record) => $record->replay),

                TextColumn::make('created_at')
                    ->label(__('customer_service.created'))
                    ->since()
                    ->sortable()
                    ->description(fn($record) => $record->created_at->format('Y-m-d')),
            ])
            ->filters([
                TernaryFilter::make('has_reply')
                    ->label(__('customer_service.replay'))
                    ->placeholder(__('customer_service.all_replies'))
                    ->trueLabel(__('customer_service.replied'))
                    ->falseLabel(__('customer_service.not_replied'))
                    ->queries(
                        true: fn(Builder $query) => $query->whereNotNull('replay'),
                        false: fn(Builder $query) => $query->whereNull('replay'),
                    ),

                SelectFilter::make('status')
                    ->label(__('customer_service.status'))
                    ->options([
                        'pending'     => __('customer_service.pending'),
                        'in_progress' => __('customer_service.in_progress'),
                        'resolved'    => __('customer_service.resolved'),
                        'refused'     => __('customer_service.refused'),
                    ])
                    ->placeholder(__('customer_service.all')),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label(__('customer_service.reply')),

                Tables\Actions\ViewAction::make()
                    ->icon('heroicon-o-eye'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->orderByDesc('created_at');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCustomerServiceMessages::route('/'),
            'create' => Pages\CreateCustomerServiceMessage::route('/create'),
            'edit' => Pages\EditCustomerServiceMessage::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
