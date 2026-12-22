<?php

namespace App\Filament\Resources\TetfundPublications\Pages;

use App\Filament\Resources\TetfundPublications\TetfundPublicationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTetfundPublication extends CreateRecord
{
    protected static string $resource = TetfundPublicationResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (($data['status'] ?? 'published') === 'published' && blank($data['published_at'] ?? null)) {
            $data['published_at'] = now();
        }

        return $data;
    }
}
