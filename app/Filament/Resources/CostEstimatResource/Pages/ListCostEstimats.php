<?php

namespace App\Filament\Resources\CostEstimatResource\Pages;

use App\Filament\Resources\CostEstimatResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCostEstimats extends ListRecords
{
    protected static string $resource = CostEstimatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
