<?php

namespace App\Filament\Resources\CsitmApplies\Pages;

use App\Filament\Resources\CsitmApplies\CsitmApplyResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCsitmApply extends ViewRecord
{
    protected static string $resource = CsitmApplyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
