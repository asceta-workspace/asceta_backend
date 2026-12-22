<?php

namespace App\Filament\Resources\TetfundPublications\Pages;

use App\Filament\Resources\TetfundPublications\TetfundPublicationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTetfundPublication extends EditRecord
{
    protected static string $resource = TetfundPublicationResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (($data['status'] ?? '') === 'published' && blank($data['published_at'] ?? null)) {
            $data['published_at'] = now();
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
