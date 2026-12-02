<?php

namespace App\Filament\DeskWidgets;

use App\Models\WaitlistManagerRecord;
use App\Models\WaitlistManagerParty;
use App\Models\WaitlistManagerCash;
use App\Models\WaitlistManagerCrew;
use App\Models\WaitlistManagerSupply;
use App\Models\WaitlistManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Waitlist Manager', (string) WaitlistManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Waitlist Manager', (string) WaitlistManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Stonedesk', (string) WaitlistManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Amsterdam', (string) WaitlistManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Waitlist Manager', (string) WaitlistManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Stonedesk', (string) WaitlistManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
