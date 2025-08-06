<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Models\CompanyInformation;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\FileUpload;
use App\Filament\Resources\CompanyInformationResource\Pages;

class CompanyInformationResource extends Resource
{
    protected static ?string $model = CompanyInformation::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Company Basic Information
                TextInput::make('name')
                    ->label('Company Name')
                    ->required(),

                FileUpload::make('logo')
                    ->label('Company Logo')
                    ->image()
                    ->required(),

                Textarea::make('details')
                    ->label('Company Details')
                    ->required(),

                TextInput::make('business_duration')
                    ->label('Business Duration')
                    ->required(),

                TextInput::make('team_members')
                    ->label('Team Members')
                    ->required(),


                Textarea::make('competitive_advantages')
                    ->label('Competitive Advantages')
                    ->required(),

                TextInput::make('work_area')
                    ->label('Work Area')
                    ->required(),

                TextInput::make('service_radius')
                    ->label('Service Radius')
                    ->required(),

                TextInput::make('budget_preferences')
                    ->label('Budget Preferences')
                    ->required(),

                TextInput::make('referral_sources')
                    ->label('Referral Sources')
                    ->required(),
                TextInput::make('warranty')
                    ->label('Warranty')
                    ->required(),
                Section::make('Customer Hiring Factors')->schema([
                    Repeater::make('customer_hiring_factors')
                        ->relationship('attributes')
                        ->schema([
                            TextInput::make('name')
                                ->label('Hiring Factor')
                                ->required(),
                        ])
                        ->label('Customer Hiring Factors')
                        ->required(),
                ]),
                Section::make('Service Type')->schema([
                    Repeater::make('service_type')
                        ->relationship('services')
                        ->schema([
                            TextInput::make('name')
                                ->label('Service Type')
                                ->required(),
                        ])
                        ->label('Service Types')
                        ->required(),
                ]),

                Section::make('Language')->schema([
                    Repeater::make('languages')
                        ->relationship('languages')
                        ->schema([
                            TextInput::make('name')
                                ->label('Language')
                                ->required(),
                        ])
                        ->label('Languages')
                        ->required(),
                ]),
                Section::make('Licenses')->schema([
                    Repeater::make('licenses')
                        ->relationship('licenses')
                        ->schema([
                            FileUpload::make('license')
                                ->label('License File')
                                ->image()
                                ->required(),
                        ])
                        ->label('Licenses')
                        ->required(),
                ]),

            ]);

    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(),
                ImageColumn::make('logo'),
                TextColumn::make('work_area')->sortable(),
                TextColumn::make('service_radius')->sortable(),
                TextColumn::make('warranty')->sortable(),
                TextColumn::make('created_at')->dateTime(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->before(function ($record) {
                        // Delete logo
                        if ($record->logo) {
                            Storage::disk('public')->delete($record->logo);
                        }

                        // Delete licenses and their files
                        $record->licenses->each(function ($license) {
                            if ($license->license && Storage::disk('public')->exists($license->license)) {
                                Storage::disk('public')->delete($license->license);
                            }
                            $license->delete();
                        });

                        $record->languages()->delete();
                        $record->attributes()->delete();
                        $record->services()->delete();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompanyInformation::route('/'),
            'create' => Pages\CreateCompanyInformation::route('/create'),
            'edit' => Pages\EditCompanyInformation::route('/{record}/edit'),
        ];
    }
}
