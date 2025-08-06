<?php

namespace App\Filament\Resources\CMSResource\Pages;

use App\Filament\Resources\CMSResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCMS extends CreateRecord
{
    protected static string $resource = CMSResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index'); // Redirect to CMS index page
    }
}
