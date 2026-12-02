<?php

namespace App\Filament\DeskWidgets;

use App\Models\StoreMaintenanceLogRecord;
use App\Models\StoreMaintenanceLogParty;
use App\Models\StoreMaintenanceLogCash;
use App\Models\StoreMaintenanceLogCrew;
use App\Models\StoreMaintenanceLogSupply;
use App\Models\StoreMaintenanceLogDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Store Maintenance Log', (string) StoreMaintenanceLogRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Store Maintenance Log', (string) StoreMaintenanceLogParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live party rows')->color('primary'),            Stat::make('Money · Juniperlane', (string) StoreMaintenanceLogCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Busan', (string) StoreMaintenanceLogCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Store Maintenance Log', (string) StoreMaintenanceLogSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Juniperlane', (string) StoreMaintenanceLogDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live diary rows')->color('primary'),
        ];
    }
}
