<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CMSResource\Pages;
use App\Filament\Resources\CMSResource\RelationManagers;
use App\Models\CMS;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\FileUpload;
class CMSResource extends Resource
{
    protected static ?string $model = CMS::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigation = 'CMS';
    // protected static ?string $navigationGroup = 'CMS';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('page')
                    ->required()
                    ->options([
                        'home' => 'Home',
                        'about' => 'About',
                        'services' => 'Services',
                        'contact' => 'Contact',
                    ])
                    ->searchable()
                    ->reactive(),

                Forms\Components\Select::make('section')
                    ->required()
                    ->options(fn(callable $get) => match ($get('page')) {
                        'home' => [
                            'banner' => 'Banner Section',
                            'why choose us' => 'Why Choose Us Section',
                            'why choose us part 1' => 'Option 1 Section',
                            'why choose us part 2' => 'Option 2 Section',
                            'why choose us part 3' => 'Option 3 Section',
                        ],
                        'about' => [
                            'intro' => 'Introduction Section',
                            'team' => 'Team Section',
                        ],
                        'services' => [
                            'list' => 'Services List',
                            'pricing' => 'Pricing Section',
                        ],
                        'contact' => [
                            'form' => 'Contact Form',
                            'map' => 'Map Section',
                        ],
                        default => [],
                    })
                    ->searchable(),


                Forms\Components\TextInput::make('title')->required(),
                Forms\Components\TextInput::make('description')->required(),
                Forms\Components\FileUpload::make('thumbnail')
                    ->columns(1)
                    ->directory('uploads/cms')
                    ->storeFileNamesIn('original_filename'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('page'),
                Tables\Columns\TextColumn::make('section'),
                Tables\Columns\ImageColumn::make('thumbnail')->width(50)->height(50),
                Tables\Columns\TextColumn::make('title'),
                // Tables\Columns\TextColumn::make( 'page'),
            ])
            ->filters([
                //
            ])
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCMS::route('/'),
            'create' => Pages\CreateCMS::route('/create'),
            'edit' => Pages\EditCMS::route('/{record}/edit'),
        ];
    }


}
