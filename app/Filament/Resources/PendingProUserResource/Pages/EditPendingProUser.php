<?php

namespace App\Filament\Resources\PendingProUserResource\Pages;

use App\Filament\Resources\PendingProUserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPendingProUser extends EditRecord
{
    protected static string $resource = PendingProUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
