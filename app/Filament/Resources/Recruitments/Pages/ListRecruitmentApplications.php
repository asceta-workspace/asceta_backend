<?php

namespace App\Filament\Resources\Recruitments\Pages;

use App\Filament\Resources\Recruitments\RecruitmentApplicationResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListRecruitmentApplications extends ListRecords
{
    protected static string $resource = RecruitmentApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Plain authenticated GET to a controller that writes the full
            // export to disk first — no Livewire round-trip, no half-streamed
            // file when there are a few thousand applicants.
            Action::make('downloadAll')
                ->label('Download all (CSV)')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->url(route('recruitment.download-all'))
                ->openUrlInNewTab(),
            CreateAction::make(),
        ];
    }
}
