<?php

namespace App\Filament\Resources\CostEstimatResource\Pages;

use App\Filament\Resources\CostEstimatResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewCostEstimat extends ViewRecord
{
    protected static string $resource = CostEstimatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
