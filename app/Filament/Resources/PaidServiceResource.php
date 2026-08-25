<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaidServiceResource\Pages;
use App\Models\PaidService;
use App\Models\Package;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class PaidServiceResource extends Resource
{
    protected static ?string $model = PaidService::class;
    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?int $navigationSort = 2;
    public static function getNavigationGroup(): ?string
    {
        return __('paid_services.services');
    }

    public static function getModelLabel(): string
    {
        return __('paid_services.paid_service');
    }

    public static function getPluralModelLabel(): string
    {
        return __('paid_services.paid_services');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(__('paid_services.service_data'))
                    ->schema([
                        Forms\Components\Select::make('package_id')
                            ->label(__('paid_services.package'))
                            ->relationship(
                                name: 'package',
                                titleAttribute: 'name',
                                modifyQueryUsing: function ($query, callable $get) {
                                    $query->where('type', 'paid');
                                }
                            )
                            ->required(fn ($get) => $get('type') === 'paid')
                            ->searchable()
                            ->required()
                            ->preload(),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('name.ar')
                                    ->label(__('paid_services.service_name_ar'))
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('name.en')
                                    ->label(__('paid_services.service_name_en'))
                                    ->required()
                                    ->maxLength(255),
                            ]),

                        Forms\Components\FileUpload::make('image')
                            ->directory('images/paid-services')
                            ->disk('public')
                            ->label(__('paid_services.service_image'))
                            ->image()
                            ->required()
                            ->maxSize(2048)
                            ->imageEditor()
                            ->imagePreviewHeight('150'),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('price')
                                    ->label(__('paid_services.price'))
                                    ->numeric()
                                    ->required()
                                    ->suffix(' ' . __('paid_services.price_currency')),
                            ]),

                        Forms\Components\Textarea::make('description.ar')
                            ->label(__('paid_services.description_ar'))
                            ->rows(3),

                        Forms\Components\Textarea::make('description.en')
                            ->label(__('paid_services.description_en'))
                            ->rows(3),

                    ])
            ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('img')
                    ->label(__('paid_services.image'))
                    ->circular()
                    ->size(60),

                Tables\Columns\TextColumn::make('name')
                    ->label(__('paid_services.name'))
                    ->formatStateUsing(fn (PaidService $record) => $record->getTranslation('name', app()->getLocale()))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('package.name')
                    ->label(__('paid_services.package'))
                    ->sortable()
                    ->formatStateUsing(fn ($record) => $record->package?->getTranslation('name', app()->getLocale())),
                Tables\Columns\IconColumn::make('status')
                    ->label(__('package.status'))
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\Action::make('toggleStatus')
                    ->label(fn (PaidService $record) => $record->status ? __('package.deactivate') : __('package.activate'))
                    ->icon(fn (PaidService $record) => $record->status ? 'heroicon-o-eye-slash' : 'heroicon-o-eye')
                    ->color(fn (PaidService $record) => $record->status ? 'warning' : 'success')
                    ->action(function (PaidService $record) {
                        $record->update(['status' => !$record->status]);
                    }),

                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPaidServices::route('/'),
            'create' => Pages\CreatePaidService::route('/create'),
            'edit' => Pages\EditPaidService::route('/{record}/edit'),
        ];
    }
}
