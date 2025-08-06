<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CoinPurchaseResource\Pages;
use App\Filament\Resources\CoinPurchaseResource\RelationManagers;
use App\Models\CoinPurchase;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CoinPurchaseResource extends Resource
{
    protected static ?string $model = CoinPurchase::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Coin Systems';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'The number of coin purchases';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('user_id')
                    ->maxLength(255),
                Forms\Components\TextInput::make('purchase_id')
                    ->maxLength(255),
                Forms\Components\TextInput::make('coin_package_id')
                    ->numeric(),
                Forms\Components\TextInput::make('type')
                    ->required(),
                Forms\Components\TextInput::make('amount')
                    ->required()
                    ->numeric()
                    ->default(0.00),
                Forms\Components\TextInput::make('coin')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('coupon_code')
                    ->maxLength(255),
                Forms\Components\TextInput::make('coupon_discount_amount')
                    ->required()
                    ->numeric()
                    ->default(0.00),
                Forms\Components\TextInput::make('total')
                    ->required()
                    ->numeric()
                    ->default(0.00),
                Forms\Components\TextInput::make('first_purchase_bonus_coin')
                    ->maxLength(255),
                Forms\Components\TextInput::make('stripe_payment_intent_id')
                    ->maxLength(255),
                Forms\Components\TextInput::make('payment_status')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user_id')
                    ->searchable(),
                Tables\Columns\TextColumn::make('purchase_id')
                    ->searchable(),
                Tables\Columns\TextColumn::make('coin_package_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('type'),
                Tables\Columns\TextColumn::make('amount')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('coin')
                    ->searchable(),
                Tables\Columns\TextColumn::make('coupon_code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('coupon_discount_amount')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('first_purchase_bonus_coin')
                    ->searchable(),
                Tables\Columns\TextColumn::make('stripe_payment_intent_id')
                    ->searchable(),
                Tables\Columns\SelectColumn::make('payment_status')
                    ->width('100px')
                    ->options([
                        'Pending' => 'Pending',
                        'Unpaid' => 'Unpaid',
                        'Refunded' => 'Refunded',
                        'Failed' => 'Failed',
                        'Paid' => 'Paid',
                        'Rejected' => 'Rejected',
                    ])
                    ->default(fn ($record) => $record?->status ?? 'Pending')
                    ->inline()
                    ->sortable()
                    ->searchable()
                    ->afterStateUpdated(function ($record, $state) {
                        Notification::make()
                            ->body("Coin Purchase {$record->purchase_id} status changed to {$state}.")
                            ->success()
                            ->send();
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListCoinPurchases::route('/'),
            'view' => Pages\ViewCoinPurchase::route('/{record}'),
        ];
    }
}
