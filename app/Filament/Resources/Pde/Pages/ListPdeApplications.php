<?php

namespace App\Filament\Resources\Pde\Pages;

use App\Filament\Resources\Pde\Actions\DownloadPdeApplications;
use App\Filament\Resources\Pde\PdeApplicationResource;
use App\Models\PdeApplication;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListPdeApplications extends ListRecords
{
    protected static string $resource = PdeApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadAll')
                ->label('Download all (CSV)')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action(fn () => DownloadPdeApplications::csv(
                    PdeApplication::query()->latest('created_at')->cursor(),
                    'pde-applications-all-' . now()->format('Y-m-d-His') . '.csv'
                )),
        ];
    }
}
