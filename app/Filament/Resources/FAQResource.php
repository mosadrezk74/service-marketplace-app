<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FAQResource\Pages;
use App\Models\FAQ;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FAQResource extends Resource
{
    protected static ?string $model = FAQ::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';
    protected static ?int $navigationSort = 6;

    public static function getNavigationGroup(): ?string
    {
        return __('faq.navigation_group');
    }

    public static function getLabel(): ?string
    {
        return  __('faq.model_label');
    }

    public static function getPluralLabel(): string
    {
        return __('faq.plural_model_label');
    }


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(__('faq.form_section'))
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('question.ar')
                                    ->label(__('faq.question_ar'))
                                    ->required()
                                    ->maxLength(255),

                                Forms\Components\TextInput::make('question.en')
                                    ->label(__('faq.question_en'))
                                    ->required()
                                    ->maxLength(255),
                            ]),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Textarea::make('answer.ar')
                                    ->label(__('faq.answer_ar'))
                                    ->rows(3)
                                    ->required(),

                                Forms\Components\Textarea::make('answer.en')
                                    ->label(__('faq.answer_en'))
                                    ->rows(3)
                                    ->required(),
                            ]),

                        Forms\Components\Toggle::make('status')
                            ->label(__('faq.status'))
                            ->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('question')
                    ->label(__('faq.table_question'))
                    ->formatStateUsing(fn (FAQ $record) => $record->getTranslation('question', app()->getLocale()))
                    ->searchable(),

                Tables\Columns\TextColumn::make('answer')
                    ->label(__('faq.table_answer'))
                    ->formatStateUsing(fn (FAQ $record) => str($record->getTranslation('answer', app()->getLocale()))->limit(60)),

                Tables\Columns\IconColumn::make('status')
                    ->label(__('faq.table_status'))
                    ->boolean(),
            ])
            ->filters([])
            ->actions([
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
            'index' => Pages\ListFAQS::route('/'),
            'create' => Pages\CreateFAQ::route('/create'),
            'edit' => Pages\EditFAQ::route('/{record}/edit'),
        ];
    }
}
