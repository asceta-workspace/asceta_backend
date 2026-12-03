<?php

namespace App\Filament\Resources\Forms\NceForms\Pages;

use App\Filament\Resources\Forms\NceForms\NceFormResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewNceForm extends ViewRecord
{
    protected static string $resource = NceFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
