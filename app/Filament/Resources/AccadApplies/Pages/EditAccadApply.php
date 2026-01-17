<?php

namespace App\Filament\Resources\AccadApplies\Pages;

use App\Filament\Resources\AccadApplies\AccadApplyResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAccadApply extends EditRecord
{
    protected static string $resource = AccadApplyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
