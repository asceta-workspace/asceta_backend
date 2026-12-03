<?php

namespace App\Filament\Resources\StudentGov\Pages;

use App\Filament\Resources\StudentGov\SugResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSugs extends ListRecords
{
    protected static string $resource = SugResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
