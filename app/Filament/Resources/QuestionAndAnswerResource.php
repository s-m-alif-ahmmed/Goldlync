<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuestionAndAnswerResource\Pages;
use App\Models\Question;
use App\Models\ServiceSubCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Model;

class QuestionAndAnswerResource extends Resource
{
    protected static ?string $model = Question::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'The number of question and answer';
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('question_id')
                    ->label('Select Question')
                    ->options(Question::pluck('title', 'id'))
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Question')
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('service_sub_category_id')
                    ->label('Filter by Sub Category')
                    ->options(ServiceSubCategory::pluck('title', 'id')->toArray())
                    ->query(fn ($query, $data) => $query->when($data !== null && $data !== '',
                        fn ($q) => $q->where('service_sub_category_id', $data)))
            ]);
    }


    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuestionAndAnswers::route('/'),
        ];
    }
}
