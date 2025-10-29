<?php

namespace App\Filament\Widgets;

use App\Models\Agency;
use App\Models\Customer;
use App\Models\Requirement;
use App\Models\AgencyMatch;
use App\Models\SoftwareProduct;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalAgencies = Agency::count();
        $approvedAgencies = Agency::where('is_approved', true)->count();
        $pendingAgencies = Agency::where('is_approved', false)->count();
        
        $totalCustomers = Customer::count();
        $totalRequirements = Requirement::count();
        $openRequirements = Requirement::where('status', 'open')->count();
        
        $totalMatches = AgencyMatch::count();
        $totalProducts = SoftwareProduct::count();

        return [
            Stat::make('Total Agencies', $totalAgencies)
                ->description($approvedAgencies . ' approved, ' . $pendingAgencies . ' pending')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('success'),
            
            Stat::make('Total Customers', $totalCustomers)
                ->description('Registered customers')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary'),
            
            Stat::make('Requirements', $totalRequirements)
                ->description($openRequirements . ' open requirements')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('warning'),
            
            Stat::make('Matches', $totalMatches)
                ->description('Agency-Customer matches')
                ->descriptionIcon('heroicon-m-link')
                ->color('info'),
            
            Stat::make('Software Products', $totalProducts)
                ->description('Listed products')
                ->descriptionIcon('heroicon-m-cube')
                ->color('success'),
        ];
    }
}
