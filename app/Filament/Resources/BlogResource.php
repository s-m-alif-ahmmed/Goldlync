<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\Blog;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Storage;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Notifications\Notification;
use App\Filament\Resources\BlogResource\Pages;


class BlogResource extends Resource
{
    protected static ?string $model = Blog::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'The number of Blogs';
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Forms\Components\RichEditor::make('content') // Rich text editor
                //     ->required()
                //     ->columnSpan('full'),
                Forms\Components\Select::make('service_sub_category_id')
                    ->label('Sub Category')
                    ->relationship('subCategory', 'title')
                    ->required(),
                Forms\Components\TextInput::make('title')->required(),
                Forms\Components\FileUpload::make('thumbnail')
                    ->label('Thumbnail')
                    ->image()
                    ->maxSize(2048)
                    ->directory('uploads/blog')
                    ->visibility('public')
                    ->deleteUploadedFileUsing(function ($record) {
                        if ($record && $record->thumbnail) {
                            Storage::disk('public')->delete($record->thumbnail);
                        }
                    }),
                    Forms\Components\RichEditor::make('content') // Rich text editor
                    ->required()
                    ->columnSpan('full'),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\ImageColumn::make('thumbnail')
                    ->label('thumbnail')
                    ->width(80)
                    ->height(60),
                ToggleColumn::make('status')
                    ->label('Active')
                    ->onColor('success')
                    ->offColor('danger')
                    ->afterStateUpdated(function (Blog $record, $state) {
                        $record->status = $state;
                        $record->save();

                        Notification::make()
                            ->title('Status Updated')
                            ->body('FAQ status updated successfully.')
                            ->success()
                            ->send();
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->before(function ($record) {
                        if ($record->thumbnail && Storage::disk('public')->exists($record->thumbnail)) {
                            Storage::disk('public')->delete($record->thumbnail);
                        }
                    }),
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
            'index' => Pages\ListBlogs::route('/'),
            'create' => Pages\CreateBlog::route('/create'),
            'edit' => Pages\EditBlog::route('/{record}/edit'),
        ];
    }
}
