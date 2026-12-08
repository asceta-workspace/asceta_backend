<?php

namespace App\Filament\Resources\Recruitments\Pages;

use App\Filament\Resources\Recruitments\Actions\DownloadRecruitmentApplications;
use App\Filament\Resources\Recruitments\RecruitmentApplicationResource;
use App\Models\RecruitmentApplication;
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
            Action::make('downloadAll')
                ->label('Download all (CSV)')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action(fn () => DownloadRecruitmentApplications::csv(
                    RecruitmentApplication::query()->latest('created_at')->cursor(),
                    'recruitment-applications-all-' . now()->format('Y-m-d-His') . '.csv'
                )),
            CreateAction::make(),
        ];
    }
}
