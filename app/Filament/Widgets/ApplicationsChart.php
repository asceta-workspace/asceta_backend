<?php

namespace App\Filament\Widgets;

use App\Models\AccadApply;
use App\Models\AdmissionForm;
use App\Models\NceForm;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class ApplicationsChart extends ChartWidget
{
    use HasWidgetShield;
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected ?string $heading = 'Applications Trend';

    protected function getData(): array
    {
        $start = now()->subMonths(6);
        $end = now();

        $dataAccad = Trend::model(AccadApply::class)
            ->between(start: $start, end: $end)
            ->perMonth()
            ->count();

        $dataNce = Trend::model(NceForm::class)
            ->between(start: $start, end: $end)
            ->perMonth()
            ->count();

        $dataAdmission = Trend::model(AdmissionForm::class)
            ->between(start: $start, end: $end)
            ->perMonth()
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'ACCAD Applications',
                    'data' => $dataAccad->map(fn (TrendValue $value) => $value->aggregate),
                    'borderColor' => '#3b82f6',
                ],
                [
                    'label' => 'NCE Applications',
                    'data' => $dataNce->map(fn (TrendValue $value) => $value->aggregate),
                    'borderColor' => '#10b981',
                ],
                [
                    'label' => 'Admission Forms',
                    'data' => $dataAdmission->map(fn (TrendValue $value) => $value->aggregate),
                    'borderColor' => '#f59e0b',
                ],
            ],
            'labels' => $dataAccad->map(fn (TrendValue $value) => $value->date),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
