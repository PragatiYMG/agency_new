<?php

namespace App\Filament\Widgets;

use App\Models\Agency;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class AgenciesChart extends ChartWidget
{
    protected static ?string $heading = 'Agencies by Industry';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $data = Agency::join('industries', 'agencies.industry_id', '=', 'industries.id')
            ->select('industries.name', DB::raw('count(*) as total'))
            ->groupBy('industries.name')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Agencies',
                    'data' => $data->pluck('total')->toArray(),
                    'backgroundColor' => '#2563EB',
                ],
            ],
            'labels' => $data->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
