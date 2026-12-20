<?php

namespace App\Filament\Resources\TetfundPublications\Pages;

use App\Filament\Resources\TetfundPublications\TetfundPublicationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTetfundPublication extends EditRecord
{
    protected static string $resource = TetfundPublicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
