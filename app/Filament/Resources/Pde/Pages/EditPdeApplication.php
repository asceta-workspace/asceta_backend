<?php

namespace App\Filament\Resources\Pde\Pages;

use App\Filament\Resources\Pde\PdeApplicationResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPdeApplication extends EditRecord
{
    protected static string $resource = PdeApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
