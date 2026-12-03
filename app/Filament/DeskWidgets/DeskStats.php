<?php

namespace App\Filament\DeskWidgets;

use App\Models\MultiSalonManagerRecord;
use App\Models\MultiSalonManagerParty;
use App\Models\MultiSalonManagerCash;
use App\Models\MultiSalonManagerCrew;
use App\Models\MultiSalonManagerSupply;
use App\Models\MultiSalonManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Multi Salon Manager', (string) MultiSalonManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Multi Salon Manager', (string) MultiSalonManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live party rows')->color('primary'),            Stat::make('Money · Quarryfield', (string) MultiSalonManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Karachi', (string) MultiSalonManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Multi Salon Manager', (string) MultiSalonManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quarryfield', (string) MultiSalonManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live diary rows')->color('primary'),
        ];
    }
}
