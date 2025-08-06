<?php

namespace App\Filament\Resources\PendingProUserResource\Pages;

use App\Filament\Resources\PendingProUserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPendingProUsers extends ListRecords
{
    protected static string $resource = PendingProUserResource::class;

    protected static ?string $title = 'Pending Pro Users';

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
    
}
