<?php

namespace App\Filament\Resources\AcademicSchoolResource\Pages;

use App\Filament\Resources\AcademicSchoolResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAcademicSchools extends ListRecords
{
    protected static string $resource = AcademicSchoolResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
