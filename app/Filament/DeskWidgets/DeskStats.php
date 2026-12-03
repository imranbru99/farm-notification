<?php

namespace App\Filament\DeskWidgets;

use App\Models\FarmNotificationRecord;
use App\Models\FarmNotificationParty;
use App\Models\FarmNotificationCash;
use App\Models\FarmNotificationCrew;
use App\Models\FarmNotificationSupply;
use App\Models\FarmNotificationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Farm Notification', (string) FarmNotificationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Farm Notification', (string) FarmNotificationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live party rows')->color('primary'),            Stat::make('Money · Metropost', (string) FarmNotificationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · London', (string) FarmNotificationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Farm Notification', (string) FarmNotificationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Metropost', (string) FarmNotificationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live diary rows')->color('primary'),
        ];
    }
}
