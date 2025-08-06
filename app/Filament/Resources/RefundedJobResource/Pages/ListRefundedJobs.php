<?php

namespace App\Filament\Resources\RefundedJobResource\Pages;

use App\Filament\Resources\RefundedJobResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRefundedJobs extends ListRecords
{
    protected static string $resource = RefundedJobResource::class;
    protected static ?string $title = 'Refunded Jobs Request';
    
    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
