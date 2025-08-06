<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Set;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use App\Models\ServiceCategory;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Storage;
use Filament\Notifications\Notification;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\ToggleColumn;
use App\Filament\Resources\ServiceCategoryResource\Pages;

class ServiceCategoryResource extends Resource
{
    protected static ?string $model = ServiceCategory::class;
    protected static ?string $navigationGroup = 'Service';
    protected static ?string $navigationIcon = 'heroicon-o-cog';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'The number of Categories';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),

                Forms\Components\TextInput::make('slug')
                    ->disabled(),

                Forms\Components\Textarea::make('description')
                    ->required(),

                FileUpload::make('photo')
                    ->image()
                    ->maxSize(2048)
                    ->disk('public')
                    ->directory('uploads/category')
                    ->visibility('public')
                    ->deleteUploadedFileUsing(fn($record) => $record && $record->photo ? Storage::disk('public')->delete($record->photo) : null)
                    ->columnSpanFull(),

                FileUpload::make('thumbnail')
                    ->image()
                    ->maxSize(2048)
                    ->disk('public')
                    ->directory('uploads/category')
                    ->visibility('public')
                    ->deleteUploadedFileUsing(fn($record) => $record && $record->thumbnail ? Storage::disk('public')->delete($record->thumbnail) : null)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),

                Tables\Columns\ImageColumn::make('photo')
                    ->width(50)
                    ->height(50),

                Tables\Columns\TextColumn::make('created_at')
                    ->since(),

                ToggleColumn::make('explore_project')
                    ->label('Explore Project')
                    ->onColor('success')
                    ->offColor('danger')
                    ->afterStateUpdated(function (ServiceCategory $record, $state) {
                        // Prevent activating more than 4 categories
                        if ($state && ServiceCategory::where('explore_project', 1)->count() >= 5) {
                            // Revert the state in the database
                            $record->explore_project = 0;
                            $record->save();

                            // Send error notification
                            Notification::make()
                                ->title('Limit Reached')
                                ->body('You cannot activate more than 4 categories for explore projects.')
                                ->danger()
                                ->send();

                            // Refresh the table
                            return redirect(request()->header('Referer'));
                        }

                        // Update the status
                        $record->explore_project = $state;
                        $record->save();

                        // Send success notification
                        Notification::make()
                            ->title('Status Updated')
                            ->body('Category status updated successfully.')
                            ->success()
                            ->send();
                    }),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->before(function ($record) {
                        // Delete photo if exists
                        if ($record->photo) {
                            Storage::disk('public')->delete($record->photo);
                        }
                        // Delete thumbnail if exists
                        if ($record->thumbnail) {
                            Storage::disk('public')->delete($record->thumbnail);
                        }
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->before(function ($records) {
                            $records->each(function ($record) {
                                // Delete photo if exists
                                if ($record->photo) {
                                    Storage::disk('public')->delete($record->photo);
                                }
                                // Delete thumbnail if exists
                                if ($record->thumbnail) {
                                    Storage::disk('public')->delete($record->thumbnail);
                                }
                            });
                        }),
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
            'index' => Pages\ListServiceCategories::route('/'),
            'create' => Pages\CreateServiceCategory::route('/create'),
            'view' => Pages\ViewServiceCategory::route('/{record}'),
            'edit' => Pages\EditServiceCategory::route('/{record}/edit'),
        ];
    }
}
