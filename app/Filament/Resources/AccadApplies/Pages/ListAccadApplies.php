<?php

namespace App\Filament\Resources\AccadApplies\Pages;

use App\Filament\Resources\AccadApplies\AccadApplyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAccadApplies extends ListRecords
{
    protected static string $resource = AccadApplyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
