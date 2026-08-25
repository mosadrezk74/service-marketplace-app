<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactUsResource\Pages;
use App\Models\ContactUs;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ContactUsResource extends Resource
{
    protected static ?string $model = ContactUs::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?int $navigationSort = 6;
    public static function getNavigationGroup(): ?string
    {
        return __('contact.contact_us.navigation_group');
    }

    public static function getLabel(): ?string
    {
        return  __('contact.contact_us.single_label');
    }

    public static function getPluralLabel(): string
    {
        return __('contact.contact_us.navigation_label');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('contact.contact_us.fields.name'))
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-o-user')
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('email')
                    ->label(__('contact.contact_us.fields.email'))
                    ->searchable()
                    ->copyable()
                    ->copyMessage(__('user.email_copied'))
                    ->icon('heroicon-o-envelope')
                    ->color('info'),

                Tables\Columns\TextColumn::make('phone')
                    ->label(__('contact.contact_us.fields.phone'))
                    ->searchable()
                    ->formatStateUsing(fn($state) =>
                    $state
                        ? ('+' . $state)
                        : '-'
                    )
                    ->url(fn($record) =>
                    $record->phone
                        ? 'https://wa.me/' . preg_replace('/\D/', '', $record->phone)
                        : null,
                        shouldOpenInNewTab: true
                    )
                    ->color('success')
                    ->icon('heroicon-o-phone'),

                Tables\Columns\TextColumn::make('message')
                    ->label(__('contact.contact_us.fields.message'))
                    ->limit(50)
                    ->tooltip(fn($record) => $record->message),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('contact.contact_us.fields.created_at'))
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\ViewAction::make()->label(__('contact.contact_us.actions.view')),
                Tables\Actions\DeleteAction::make()->label(__('contact.contact_us.actions.delete')),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactUs::route('/'),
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
