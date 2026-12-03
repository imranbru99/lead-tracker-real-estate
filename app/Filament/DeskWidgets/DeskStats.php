<?php

namespace App\Filament\DeskWidgets;

use App\Models\LeadTrackerRealEstateRecord;
use App\Models\LeadTrackerRealEstateParty;
use App\Models\LeadTrackerRealEstateCash;
use App\Models\LeadTrackerRealEstateCrew;
use App\Models\LeadTrackerRealEstateSupply;
use App\Models\LeadTrackerRealEstateDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Lead Tracker Real Estate', (string) LeadTrackerRealEstateRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Lead Tracker Real Estate', (string) LeadTrackerRealEstateParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live party rows')->color('primary'),            Stat::make('Money · Brighttable', (string) LeadTrackerRealEstateCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Taipei', (string) LeadTrackerRealEstateCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Lead Tracker Real Estate', (string) LeadTrackerRealEstateSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Brighttable', (string) LeadTrackerRealEstateDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live diary rows')->color('primary'),
        ];
    }
}
