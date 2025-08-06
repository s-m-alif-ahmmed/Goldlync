<?php

namespace App\Filament\Resources\CostEstimatResource\Pages;

use App\Filament\Resources\CostEstimatResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCostEstimat extends CreateRecord
{
    protected static string $resource = CostEstimatResource::class;


    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
