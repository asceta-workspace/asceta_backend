<?php

namespace App\Filament\Resources\CsitmApplies\Pages;

use App\Filament\Resources\CsitmApplies\CsitmApplyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCsitmApplies extends ListRecords
{
    protected static string $resource = CsitmApplyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
