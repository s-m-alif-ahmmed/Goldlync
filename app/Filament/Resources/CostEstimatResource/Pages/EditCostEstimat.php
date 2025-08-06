<?php

namespace App\Filament\Resources\CostEstimatResource\Pages;

use App\Filament\Resources\CostEstimatResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCostEstimat extends EditRecord
{
    protected static string $resource = CostEstimatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
