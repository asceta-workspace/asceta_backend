<?php

namespace App\Filament\Resources\StudentGov\Pages;

use App\Filament\Resources\StudentGov\SugResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSug extends EditRecord
{
    protected static string $resource = SugResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
