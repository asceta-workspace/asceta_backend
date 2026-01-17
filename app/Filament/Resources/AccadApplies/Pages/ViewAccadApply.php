<?php

namespace App\Filament\Resources\AccadApplies\Pages;

use App\Filament\Resources\AccadApplies\AccadApplyResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAccadApply extends ViewRecord
{
    protected static string $resource = AccadApplyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
