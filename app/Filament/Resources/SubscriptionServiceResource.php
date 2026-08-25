<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SubscriptionServiceResource\Pages;
use App\Models\SubscriptionService;
use App\Models\Package;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SubscriptionServiceResource extends Resource
{
    protected static ?string $model = SubscriptionService::class;
    protected static ?string $navigationIcon = 'heroicon-o-clock';
    protected static ?int $navigationSort = 3;

    public static function getNavigationGroup(): ?string
    {
        return __('service.services');
    }

    public static function getModelLabel(): string
    {
        return __('service.subscription_service');
    }

    public static function getPluralModelLabel(): string
    {
        return __('service.subscription_services');
    }
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make('Tabs')->columnSpanFull()->tabs([
                Forms\Components\Tabs\Tab::make(__('service.basic_data'))->schema([
                    Forms\Components\Select::make('package_id')
                        ->label(__('service.package'))
                        ->relationship('package', 'name', fn ($query) => $query->where('type', 'subscription'))
                        ->required()
                        ->searchable()
                        ->preload(),

                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('name.ar')->label(__('service.service_name_ar'))->required()->maxLength(255),
                        Forms\Components\TextInput::make('name.en')->label(__('service.service_name_en'))->required()->maxLength(255),
                    ]),

                    Forms\Components\FileUpload::make('image')
                        ->directory('images/subscription-services')
                        ->disk('public')
                        ->label(__('service.service_image'))
                        ->image()
                        ->maxSize(2048)
                        ->imageEditor()
                        ->imagePreviewHeight('150'),

                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\CheckboxList::make('period_type')
                            ->label(__('service.period_type'))
                            ->options([
                                'monthly' => __('service.monthly'),
                                'quarterly' => __('service.quarterly'),
                                'semi_annual' => __('service.semi_annual'),
                                'three_quarters' => __('service.three_quarters'),
                                'yearly' => __('service.yearly'),
                            ])->required()
                    ]),
                ]),

                Forms\Components\Tabs\Tab::make(__('service.description'))->schema([
                    Forms\Components\Textarea::make('description.ar')->label(__('service.description_ar'))->rows(3),
                    Forms\Components\Textarea::make('description.en')->label(__('service.description_en'))->rows(3),
                    Forms\Components\Textarea::make('sub_title.ar')->label(__('service.sub_title_ar'))->rows(2),
                    Forms\Components\Textarea::make('sub_title.en')->label(__('service.sub_title_en'))->rows(2),
                ]),

                Forms\Components\Tabs\Tab::make(__('service.features'))->schema([
                    Forms\Components\Repeater::make('features_ar')
                        ->label(__('service.features_ar'))
                        ->schema([Forms\Components\TextInput::make('title')->label(__('service.feature'))])
                        ->columns(1)
                        ->defaultItems(0),

                    Forms\Components\Repeater::make('features_en')
                        ->label(__('service.features_en'))
                        ->schema([Forms\Components\TextInput::make('title')->label(__('service.feature'))])
                        ->columns(1)
                        ->defaultItems(0),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('img')->label(__('service.image'))->circular()->size(60),
            Tables\Columns\TextColumn::make('name')
                ->label(__('service.name'))
                ->formatStateUsing(fn(SubscriptionService $record) => $record->getTranslation('name', app()->getLocale()))
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('package.name')
                ->label(__('service.package'))
                ->formatStateUsing(fn($record) => $record->package?->getTranslation('name', app()->getLocale())),
            Tables\Columns\TextColumn::make('created_at')->label(__('service.created_at'))->dateTime(),
            Tables\Columns\IconColumn::make('status')
                ->label(__('package.status'))
                ->boolean()
                ->sortable(),
        ])->filters([])->actions([
            Tables\Actions\Action::make('toggleStatus')
                ->label(fn (SubscriptionService $record) => $record->status ? __('package.deactivate') : __('package.activate'))
                ->icon(fn (SubscriptionService $record) => $record->status ? 'heroicon-o-eye-slash' : 'heroicon-o-eye')
                ->color(fn (SubscriptionService $record) => $record->status ? 'warning' : 'success')
                ->action(function (SubscriptionService $record) {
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
            'index' => Pages\ListSubscriptionServices::route('/'),
            'create' => Pages\CreateSubscriptionService::route('/create'),
            'edit' => Pages\EditSubscriptionService::route('/{record}/edit'),
        ];
    }
}
