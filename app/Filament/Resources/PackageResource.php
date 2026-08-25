<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PackageResource\Pages;
use App\Models\Package;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class PackageResource extends Resource
{
    protected static ?string $model = Package::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string
    {
        return __('package.navigation');
    }

    public static function getLabel(): ?string
    {
        return __('package.singular');
    }

    public static function getPluralLabel(): string
    {
        return __('package.plural');
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('img')
                    ->label(__('package.image'))
                    ->defaultImageUrl(asset('images/default_package.png'))
                    ->square()
                    ->size(60),

                Tables\Columns\TextColumn::make('name')
                    ->label(__('package.name'))
                    ->formatStateUsing(fn (Package $record) => $record->getTranslation('name', app()->getLocale()))
                    ->searchable(query: function ($query, $search) {
                        $query->where('name->en', 'like', "%{$search}%")
                            ->orWhere('name->ar', 'like', "%{$search}%");
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('discount')
                    ->label(__('package.discount'))
                    ->formatStateUsing(fn ($state) => "{$state}%")
                    ->sortable()
                    ->color('success'),

                Tables\Columns\IconColumn::make('status')
                    ->label(__('package.status'))
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('package.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label(__('package.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\Filter::make('active')
                    ->label(__('package.active_packages'))
                    ->query(fn ($query) => $query->where('status', true)),

                Tables\Filters\Filter::make('inactive')
                    ->label(__('package.inactive_packages'))
                    ->query(fn ($query) => $query->where('status', false)),

                Tables\Filters\SelectFilter::make('discount_range')
                    ->label(__('package.discount_range'))
                    ->options([
                        '0-10' => '0% - 10%',
                        '11-20' => '11% - 20%',
                        '21-30' => '21% - 30%',
                        '31-100' => '31%+',
                    ])
                    ->query(function ($query, $data) {
                        if ($data['value']) {
                            [$min, $max] = explode('-', $data['value']);
                            $query->whereBetween('discount', [$min, $max]);
                        }
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('toggleStatus')
                    ->label(fn (Package $record) => $record->status ? __('package.deactivate') : __('package.activate'))
                    ->icon(fn (Package $record) => $record->status ? 'heroicon-o-eye-slash' : 'heroicon-o-eye')
                    ->color(fn (Package $record) => $record->status ? 'warning' : 'success')
                    ->action(function (Package $record) {
                        $record->update(['status' => !$record->status]);
                    }),

                Tables\Actions\Action::make('editDiscount')
                    ->label(__('package.edit_discount'))
                    ->icon('heroicon-o-pencil')
                    ->color('primary')
                    ->form([
                        Forms\Components\TextInput::make('discount')
                            ->label(__('package.discount'))
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->suffix('%')
                            ->required(),
                    ])
                    ->action(function (Package $record, array $data) {
                        $record->update(['discount' => $data['discount']]);
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label(__('package.delete_selected')),

                    Tables\Actions\BulkAction::make('activate')
                        ->label(__('package.activate_selected'))
                        ->icon('heroicon-o-eye')
                        ->action(function ($records) {
                            $records->each->update(['status' => true]);
                        }),

                    Tables\Actions\BulkAction::make('deactivate')
                        ->label(__('package.deactivate_selected'))
                        ->icon('heroicon-o-eye-slash')
                        ->action(function ($records) {
                            $records->each->update(['status' => false]);
                        }),
                ]),
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label(__('package.create_package')),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPackages::route('/'),
//            'create' => Pages\CreatePackage::route('/create'),
//            'edit' => Pages\EditPackage::route('/{record}/edit'),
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

    public static function canDeleteAny(): bool
    {
        return false;
    }
}
