<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PendingProUserResource\Pages;
use App\Filament\Resources\PendingProUserResource\RelationManagers;
use App\Models\User;
use App\Helpers\Helper;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\SelectColumn;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProApprovedMail;
use App\Mail\RejectedProMail;
use App\Mail\NeedMoreInfoMail;

class PendingProUserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $navigationLabel = 'Pending Pro Users';
    protected static ?string $navigationIcon = 'heroicon-o-user';

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->with('companyInformation')
            ->where('role', 'pro')
            ->whereIn('pro_status', ['pending', 'rejected']);
    }
    public static function getNavigationBadge(): ?string
    {
        return parent::getEloquentQuery()->where('role', 'pro')
            ->whereIn('pro_status', ['pending', 'rejected'])
            ->count();
    }
    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'The number of pending pro users';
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
            Tables\Columns\TextColumn::make('name')->searchable(),
            Tables\Columns\TextColumn::make('email')->searchable(),
            Tables\Columns\TextColumn::make('role'),
            SelectColumn::make('pro_status')
                ->label('Pro Status')
                ->options([
                    'pending' => 'Pending',
                    'approved' => 'Approved',
                ])->extraAttributes([
                    'style' => 'width: 120px;',
                ])
                ->afterStateUpdated(function ($record, $state) {
                    try {
                        if ($state === 'approved') {
                            Mail::to($record->email)->send(new ProApprovedMail($record));
                            \Log::info("Pro status changed to {$state} for user {$record->email}");
                        }
                    } catch (\Exception $e) {
                        \Log::error("Failed to send pro status mail: " . $e->getMessage());
                    }

                    Notification::make()
                        ->body("{$record->name} pro status changed to {$state}.")
                        ->success()
                        ->send();
                }),
            Tables\Columns\BooleanColumn::make('is_rejected')
            ->label('Rejected')
            ->getStateUsing(fn ($record) => $record->pro_status === 'rejected')
            ->trueIcon('heroicon-o-check-circle')
            ->falseIcon('heroicon-o-x-circle')
        ])
        ->actions([
            ViewAction::make()
                ->modalHeading('User Details')
                ->modalSubheading(fn ($record) => "Viewing {$record->name}")
                ->form([
                    Forms\Components\Grid::make()
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name')->disabled(),
                        Forms\Components\TextInput::make('email')->disabled(),
                        Forms\Components\TextInput::make('role')->disabled(),
                        Forms\Components\TextInput::make('phone')->disabled(),
                        Forms\Components\TextInput::make('language')->disabled(),
                        Forms\Components\Placeholder::make('pro_status')
                        ->label('Pro Status')
                        ->content(fn ($record) => $record->pro_status ?? 'N/A')
                        ->extraAttributes(['class' => Helper::sharedInputClass() ]),

                        Forms\Components\Textarea::make('bio')->disabled()->rows(4),
                        Forms\Components\Textarea::make('address')->disabled()->rows(4),
                        Forms\Components\Placeholder::make('name')
                        ->label('Company Name')
                        ->content(fn ($record) => $record->companyInformation->name ?? 'N/A')
                        ->extraAttributes(['class' => Helper::sharedInputClass()]),

                        Forms\Components\Placeholder::make('business_duration')
                        ->label('Business Duration')
                        ->content(fn ($record) => $record->companyInformation->business_duration ?? 'N/A')
                        ->extraAttributes(['class' => Helper::sharedInputClass()]),

                        Forms\Components\Placeholder::make('team_members')
                        ->label('Team Members')
                        ->content(fn ($record) => $record->companyInformation->team_members ?? 'N/A')
                        ->extraAttributes(['class' => Helper::sharedInputClass()]),

                        Forms\Components\Placeholder::make('insurance_number')
                        ->label('Insurance Number')
                        ->content(fn ($record) => $record->companyInformation->insurance_number ?? 'N/A')
                        ->extraAttributes(['class' => Helper::sharedInputClass()]),

                        Forms\Components\Placeholder::make('payment_method')
                            ->label('Payment Methods')
                            ->content(function ($record) {
                                $methods = $record->companyInformation->payment_method ?? 'N/A';

                                if (!is_array($methods)) {
                                    return 'N/A';
                                }

                                return new HtmlString(implode('<br>', $methods));
                            })
                            ->extraAttributes(['class' => Helper::sharedInputClass()]),

                        Forms\Components\Placeholder::make('license_number')
                            ->label('License Numbers')
                            ->content(function ($record) {
                                $licenses = $record->companyInformation->license_number ?? 'N/A';

                                if (!is_array($licenses)) {
                                    return 'N/A';
                                }

                                return new HtmlString(implode('<br>', $licenses));
                            })
                            ->extraAttributes(['class' => Helper::sharedInputClass()]),

                        Forms\Components\Placeholder::make('longitude')
                        ->label('Longitude')
                        ->content(fn ($record) => $record->companyInformation->longitude ?? 'N/A')
                        ->extraAttributes(['class' => Helper::sharedInputClass()]),

                        Forms\Components\Placeholder::make('latitude')
                        ->label('Latitude')
                        ->content(fn ($record) => $record->companyInformation->latitude ?? 'N/A')
                        ->extraAttributes(['class' => Helper::sharedInputClass()]),

                        Forms\Components\Placeholder::make('warranty')
                        ->label('Warranty')
                        ->content(fn ($record) => $record->companyInformation->warranty ?? 'N/A')
                        ->extraAttributes(['class' => Helper::sharedInputClass()]),

                        Forms\Components\Placeholder::make('budget_preferences')
                        ->label('Budget Preferences')
                        ->content(fn ($record) => $record->companyInformation->budget_preferences ?? 'N/A')
                        ->extraAttributes(['class' => Helper::sharedInputClass()]),

                        Forms\Components\Placeholder::make('referral_sources')
                        ->label('Referral Sources')
                        ->content(fn ($record) => $record->companyInformation->referral_sources ?? 'N/A')
                        ->extraAttributes(['class' => Helper::sharedInputClass()]),

                        Forms\Components\Placeholder::make('work_area')
                        ->label('Work Area')
                        ->content(fn ($record) => $record->companyInformation->work_area ?? 'N/A')
                        ->extraAttributes(['class' => Helper::sharedInputClass()]),

                        Forms\Components\Placeholder::make('competitive_advantages')
                        ->label('Competitive Advantages')
                        ->content(fn ($record) => $record->companyInformation->competitive_advantages ?? 'N/A')
                        ->extraAttributes(['class' => Helper::sharedInputClass()]),

                        Forms\Components\Placeholder::make('location')
                        ->label('Location')
                        ->content(fn ($record) => $record->companyInformation->location ?? 'N/A')
                        ->extraAttributes(['class' => Helper::sharedInputClass()]),
                        
                        Forms\Components\Placeholder::make('details')
                            ->label('Details')
                            ->content(fn ($record) => $record->companyInformation->details ?? 'N/A')
                            ->extraAttributes([
                                'class' => Helper::sharedInputClass().' min-h-[200px] overflow-y-auto',
                            ]),
                    ]),
                ]),
            Action::make('Reject')
                ->visible(fn ($record) => $record->pro_status === 'pending')
                ->label('Reject')
                ->color('danger')
                ->form([
                    Forms\Components\RichEditor::make('reason')
                        ->label('Rejection Reason')
                        ->required(),
                ])
                ->action(function (array $data, $record) {
                    $record->update([
                        'pro_status' => 'rejected',
                        'is_rejected' => true,
                    ]);

                    Mail::to($record->email)->send(new RejectedProMail($record, $data['reason']));

                    \Log::info("Rejected pro: {$record->email} | Reason: {$data['reason']}");

                    Notification::make()
                    ->body("Send Mail to {$record->name}")
                    ->success()
                    ->send();
                })
                ->modalHeading('Reject Pro Application')
                ->modalButton('Send Rejection Email'),
            Action::make('Information')
                ->visible(fn ($record) => $record->pro_status !== 'approved')
                ->label('NeedInfo')
                ->color('info')
                ->form([
                    Forms\Components\RichEditor::make('info')
                        ->label('Enter the information you need.')
                        ->required(),
                ])
                ->action(function (array $data, $record) {

                    Mail::to($record->email)->send(new NeedMoreInfoMail($record, $data['info']));

                    \Log::info("Need Information pro: {$record->email} | info: {$data['info']}");

                    Notification::make()
                    ->body("Send Mail to {$record->name}")
                    ->success()
                    ->send();
                })
                ->modalHeading('Need More Information')
                ->modalButton('Send Email'),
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
            'index' => Pages\ListPendingProUsers::route('/'),
            // 'create' => Pages\CreatePendingProUser::route('/create'),
            // 'edit' => Pages\EditPendingProUser::route('/{record}/edit'),
        ];
    }
}
