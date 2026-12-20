<?php

namespace App\Filament\Resources\TetfundPublications\Pages;

use App\Filament\Resources\TetfundPublications\TetfundPublicationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTetfundPublications extends ListRecords
{
    protected static string $resource = TetfundPublicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Upload TETFund PDF'),
        ];
    }
}
