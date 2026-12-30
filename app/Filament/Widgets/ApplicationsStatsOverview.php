<?php

namespace App\Filament\Widgets;

use App\Models\AccadApply;
use App\Models\AdmissionForm;
use App\Models\NceForm;
use App\Models\RecruitmentApplication;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ApplicationsStatsOverview extends StatsOverviewWidget
{
    use HasWidgetShield;
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $rejectedRecruitment = RecruitmentApplication::where('application_status', 'rejected')->count();

        return [
            Stat::make('Total ACCAD Applications', AccadApply::count())
                ->description('All time applications')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('primary'),
            Stat::make('Total NCE Applications', NceForm::count())
                ->description('All time applications')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('success'),
            Stat::make('Total Admission Forms', AdmissionForm::count())
                ->description('All time applications')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('warning'),
            Stat::make('Rejected Recruitment Applications', $rejectedRecruitment)
                ->description('Click to download disqualified applicants (CSV)')
                ->descriptionIcon('heroicon-m-arrow-down-tray')
                ->color('danger')
                ->url(route('recruitment.download-rejected')),
        ];
    }
}
