<?php

namespace App\Filament\Resources\Nces\Pages;

use App\Filament\Resources\Nces\NceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNceForms extends ListRecords
{
    protected static string $resource = NceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
