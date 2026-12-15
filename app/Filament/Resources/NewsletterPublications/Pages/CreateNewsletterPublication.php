<?php

namespace App\Filament\Resources\NewsletterPublications\Pages;

use App\Filament\Resources\NewsletterPublications\NewsletterPublicationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateNewsletterPublication extends CreateRecord
{
    protected static string $resource = NewsletterPublicationResource::class;
}
