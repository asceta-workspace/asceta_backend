<?php

namespace App\Filament\Resources\Forms\NceForms\Pages;

use App\Filament\Resources\Forms\NceForms\NceFormResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNceForms extends ListRecords
{
    protected static string $resource = NceFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
