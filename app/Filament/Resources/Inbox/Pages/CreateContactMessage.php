<?php

namespace App\Filament\Resources\Inbox\Pages;

use App\Filament\Resources\Inbox\ContactMessageResource;
use Filament\Resources\Pages\CreateRecord;

class CreateContactMessage extends CreateRecord
{
    protected static string $resource = ContactMessageResource::class;
}
