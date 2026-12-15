<?php

namespace App\Filament\Resources\NewsletterPublications\Pages;

use App\Filament\Resources\NewsletterPublications\NewsletterPublicationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNewsletterPublications extends ListRecords
{
    protected static string $resource = NewsletterPublicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
