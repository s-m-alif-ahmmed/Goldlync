<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RefundedJobResource\Pages;
use App\Filament\Resources\RefundedJobResource\RelationManagers;
use App\Models\Order;
use App\Helpers\Helper;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Actions\ViewAction;
use Illuminate\Support\Facades\Mail;
use App\Mail\RefundMail;
use Filament\Notifications\Notification;

class RefundedJobResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationLabel = 'Refunded Job Request';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['leadUser:id,name,email','questionnaire.user:id,name'])
            ->where('is_refunded', true)
            ->where('status', '!=', 'Completed');
    }

    public static function getNavigationBadge(): ?string
    {
        return parent::getEloquentQuery()->where('is_refunded', true)
            ->where('status', '!=', 'Completed')
            ->count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('questionnaire.user.name')->label('Customer Name')->default('N/A'),
                Tables\Columns\TextColumn::make('order_number')->searchable(),
                Tables\Columns\TextColumn::make('leadUser.name')->label('Pro Name')->default('N/A')->searchable(),
                Tables\Columns\TextColumn::make('amount'),
                Tables\Columns\IconColumn::make('is_refunded')
                    ->label('Refunded')
                    ->boolean(),
                SelectColumn::make('status')
                    ->label('Status')
                    ->options([
                        'Pending' => 'Pending',
                        'Refunded' => 'Refunded',
                    ])
                    ->disabled(fn ($record) => $record && $record->status === 'Refunded')
                    ->extraAttributes([
                        'style' => 'width: 120px;',
                    ])
                    ->afterStateUpdated(function ($record, $state) {
                    try {
                        $user = $record->leadUser;
                        $amount = $record->amount;
                        if ($state === 'Refunded') {
                            
                            $record->update([
                                'amount' => 0,
                                'confirm_pro' => null,
                            ]);

                            Mail::to($user->email)->send(new RefundMail($user, $record, $amount));
                            \Log::info("Send Refund Mail for user {$user->email}");
                        }
                    } catch (\Exception $e) {
                        \Log::error("Failed to send Refund mail: " . $e->getMessage());
                    }

                    Notification::make()
                        ->body("Status changed to {$state}. and Send Refund Mail")
                        ->success()
                        ->send();
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
                ViewAction::make()
                    ->modalHeading('Refunded Job Reason')
                    ->modalSubheading(fn ($record) => "Viewing {$record->name}")
                    ->form([
                        Forms\Components\Grid::make()
                        ->columns(2)
                        ->schema([
                            Forms\Components\Placeholder::make('name')
                            ->label('Questionnaire Name')
                            ->content(fn ($record) => $record->questionnaire->user->name ?? 'N/A')
                            ->extraAttributes(['class' => Helper::sharedInputClass()]),

                            Forms\Components\TextInput::make('order_number')->disabled(),

                            Forms\Components\Placeholder::make('name')
                            ->label('Pro Name')
                            ->content(fn ($record) => $record->leadUser->name ?? 'N/A')
                            ->extraAttributes(['class' => Helper::sharedInputClass()]),

                            Forms\Components\TextInput::make('budget')->disabled(),
                            Forms\Components\TextInput::make('type')->disabled(),
                            Forms\Components\TextInput::make('amount')->disabled(),
                            Forms\Components\TextInput::make('reviewed_at')->disabled(),

                            Forms\Components\Placeholder::make('status')
                            ->label('Status')
                            ->content(fn ($record) => $record->status ?? 'N/A')
                            ->extraAttributes(['class' => Helper::sharedInputClass() ]),

                            Forms\Components\Textarea::make('note')->label('Reason')->disabled()->rows(4),
                        ]),
                    ])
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
            'index' => Pages\ListRefundedJobs::route('/'),
            // 'create' => Pages\CreateRefundedJob::route('/create'),
            // 'edit' => Pages\EditRefundedJob::route('/{record}/edit'),
        ];
    }
}
