<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Set;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use App\Models\ServiceSubCategory;
use Illuminate\Support\Facades\Storage;
use Filament\Tables\Filters\SelectFilter;
use App\Filament\Resources\ServiceSubCategoryResource\Pages;

class ServiceSubCategoryResource extends Resource
{
    protected static ?string $model = ServiceSubCategory::class;
    protected static ?string $navigationGroup = 'Service';
    protected static ?string $navigationIcon = 'heroicon-o-cog';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'The number of Sub Categories';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'title')
                    ->required(),

                Forms\Components\TextInput::make('title')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),

                Forms\Components\TextInput::make('slug')
                ->disabled(),


                Forms\Components\Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),

                Forms\Components\FileUpload::make('photo_1')
                    ->label('Photo 1')
                    ->image()
                    ->maxSize(2048)
                    ->directory('uploads/sub_category')
                    ->visibility('public')
                    ->deleteUploadedFileUsing(function ($record) {
                        if ($record && $record->photo_1) {
                            Storage::disk('public')->delete($record->photo_1);
                        }
                    }),

                Forms\Components\FileUpload::make('photo_2')
                    ->label('Photo 2')
                    ->image()
                    ->maxSize(2048)
                    ->directory('uploads/sub_category')
                    ->visibility('public')
                    ->deleteUploadedFileUsing(function ($record) {
                        if ($record && $record->photo_2) {
                            Storage::disk('public')->delete($record->photo_2);
                        }
                    }),

                    Forms\Components\FileUpload::make('thumbnail')
                    ->label('Thumbnail')
                    ->image()
                    ->maxSize(2048)
                    ->directory('uploads/sub_category')
                    ->visibility('public')
                    ->deleteUploadedFileUsing(function ($record) {
                        if ($record && $record->thumbnail) {
                            Storage::disk('public')->delete($record->thumbnail);
                        }
                    }),

                Forms\Components\Repeater::make('questions')
                    ->relationship('questions')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Question')
                            ->required(),

                        Forms\Components\Select::make('type')
                            ->label('Input Type')
                            ->options([
                                'dropdown' => 'Dropdown (Single)',
                                'dropdown_multiple' => 'Dropdown (Multiple)',
                                'text' => 'Text',
                            ])
                            ->reactive()
                            ->required(),

                        Forms\Components\Repeater::make('options')
                            ->relationship('options')
                            ->schema([
                                Forms\Components\TextInput::make('option')->required(),
                            ])
                            ->columnSpanFull()
                            ->hidden(fn($get) => !in_array($get('type'), ['dropdown', 'dropdown_multiple'])),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\ImageColumn::make('photo_1')
                    ->label('Photo 1')
                    ->width(80)
                    ->height(60),

                Tables\Columns\ImageColumn::make('photo_2')
                    ->label('Photo 2')
                    ->width(80)
                    ->height(60),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->since(),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'title')

            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->before(function ($record) {
                        $record->deleteImages();
                    }),
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->before(fn($records) => $records->each->deleteImages()),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServiceSubCategories::route('/'),
            'create' => Pages\CreateServiceSubCategory::route('/create'),
            'edit' => Pages\EditServiceSubCategory::route('/{record}/edit'),
        ];
    }
}
