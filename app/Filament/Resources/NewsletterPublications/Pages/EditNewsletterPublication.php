<?php

namespace App\Filament\Resources\NewsletterPublications\Pages;

use App\Filament\Resources\NewsletterPublications\NewsletterPublicationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditNewsletterPublication extends EditRecord
{
    protected static string $resource = NewsletterPublicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
