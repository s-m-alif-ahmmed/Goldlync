<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\CostEstimat;
use Filament\Resources\Resource;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Notifications\Notification;
use App\Filament\Resources\CostEstimatResource\Pages;


class CostEstimatResource extends Resource
{
    protected static ?string $model = CostEstimat::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'The number of Cost Estimate';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('blog_id')
                    ->label('Select Blog')
                    ->relationship('blog', 'title')
                    ->required(),
                Forms\Components\TextInput::make('price')->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('blog.title')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('price')
                    ->sortable()
                    ->searchable(),
                ToggleColumn::make('status')
                    ->label('Active')
                    ->onColor('success')
                    ->offColor('danger')
                    ->afterStateUpdated(function (CostEstimat $record, $state) {
                        $record->status = $state;
                        $record->save();

                        Notification::make()
                            ->title('Status Updated')
                            ->body('Cost Estimat status updated successfully.')
                            ->success()
                            ->send();
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListCostEstimats::route('/'),
            'create' => Pages\CreateCostEstimat::route('/create'),
            'view' => Pages\ViewCostEstimat::route('/{record}'),
            'edit' => Pages\EditCostEstimat::route('/{record}/edit'),
        ];
    }
}
