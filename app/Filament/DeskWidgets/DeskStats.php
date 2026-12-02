<?php

namespace App\Filament\DeskWidgets;

use App\Models\MenuManagerRecord;
use App\Models\MenuManagerParty;
use App\Models\MenuManagerCash;
use App\Models\MenuManagerCrew;
use App\Models\MenuManagerSupply;
use App\Models\MenuManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Menu Manager', (string) MenuManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Menu Manager', (string) MenuManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live party rows')->color('primary'),            Stat::make('Money · Fableworks', (string) MenuManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Busan', (string) MenuManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Menu Manager', (string) MenuManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fableworks', (string) MenuManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live diary rows')->color('primary'),
        ];
    }
}
