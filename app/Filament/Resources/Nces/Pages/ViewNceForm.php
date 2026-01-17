<?php

namespace App\Filament\Resources\Nces\Pages;

use App\Filament\Resources\Nces\NceResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewNceForm extends ViewRecord
{
    protected static string $resource = NceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
