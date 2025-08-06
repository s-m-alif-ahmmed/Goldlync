<?php

namespace App\Filament\Resources\RefundedJobResource\Pages;

use App\Filament\Resources\RefundedJobResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRefundedJob extends EditRecord
{
    protected static string $resource = RefundedJobResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
