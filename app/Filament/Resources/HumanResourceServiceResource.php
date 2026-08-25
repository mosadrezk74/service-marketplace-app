<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HumanResourceServiceResource\Pages;
use App\Models\HumanResourceService;
use App\Models\Package;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HumanResourceServiceResource extends Resource
{
    protected static ?string $model = HumanResourceService::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?int $navigationSort = 4;

    public static function getNavigationGroup(): ?string
    {
        return __('hr_service.services');
    }

    public static function getModelLabel(): string
    {
        return __('hr_service.hr_service');
    }

    public static function getPluralModelLabel(): string
    {
        return __('hr_service.hr_services');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('package_id')
                ->label(__('hr_service.package'))
                ->relationship('package', 'name', fn ($query) => $query->where('type', 'other'))
                ->required()
                ->searchable()
                ->preload(),

            Forms\Components\Grid::make(2)->schema([
                Forms\Components\TextInput::make('name.ar')->label(__('hr_service.service_name_ar'))->required()->maxLength(255),
                Forms\Components\TextInput::make('name.en')->label(__('hr_service.service_name_en'))->required()->maxLength(255),
            ]),

            Forms\Components\Grid::make(2)->schema([
                Forms\Components\Textarea::make('description.ar')->label(__('hr_service.description_ar'))->required()->rows(3),
                Forms\Components\Textarea::make('description.en')->label(__('hr_service.description_en'))->required()->rows(3),
            ]),

            Forms\Components\FileUpload::make('image')
                ->directory('images/hr-services')
                ->disk('public')
                ->label(__('hr_service.service_image'))
                ->image()
                ->maxSize(2048)
                ->imageEditor()
                ->imagePreviewHeight('150'),

            Forms\Components\Toggle::make('status')
                ->label(__('hr_service.status'))
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('img')->label(__('hr_service.image'))->circular()->size(60),
            Tables\Columns\TextColumn::make('name')
                ->label(__('hr_service.name'))
                ->formatStateUsing(fn(HumanResourceService $record) => $record->getTranslation('name', app()->getLocale()))
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('package.name')
                ->label(__('hr_service.package'))
                ->formatStateUsing(fn($record) => $record->package?->getTranslation('name', app()->getLocale())),
            Tables\Columns\TextColumn::make('created_at')->label(__('hr_service.created_at'))->dateTime(),
            Tables\Columns\IconColumn::make('status')
                ->label(__('package.status'))
                ->boolean()
                ->sortable(),
        ])->filters([])->actions([
            Tables\Actions\Action::make('toggleStatus')
                ->label(fn (HumanResourceService $record) => $record->status ? __('package.deactivate') : __('package.activate'))
                ->icon(fn (HumanResourceService $record) => $record->status ? 'heroicon-o-eye-slash' : 'heroicon-o-eye')
                ->color(fn (HumanResourceService $record) => $record->status ? 'warning' : 'success')
                ->action(function (HumanResourceService $record) {
                    $record->update(['status' => !$record->status]);
                }),
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])->bulkActions([
            Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHumanResourceServices::route('/'),
            'create' => Pages\CreateHumanResourceService::route('/create'),
            'edit' => Pages\EditHumanResourceService::route('/{record}/edit'),
        ];
    }
}
