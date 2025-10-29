<?php

namespace App\Filament\Widgets;

use App\Models\Location;
use Filament\Widgets\ChartWidget;

class LocationsChart extends ChartWidget
{
    protected static ?string $heading = 'Top Locations';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $data = Location::withCount('agencies')
            ->orderBy('agencies_count', 'desc')
            ->limit(10)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Agencies',
                    'data' => $data->pluck('agencies_count')->toArray(),
                    'backgroundColor' => [
                        '#2563EB', '#3B82F6', '#60A5FA', '#93C5FD', '#BFDBFE',
                        '#DBEAFE', '#EFF6FF', '#F0F9FF', '#E0F2FE', '#BAE6FD',
                    ],
                ],
            ],
            'labels' => $data->map(fn($l) => $l->city . ', ' . $l->country)->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
