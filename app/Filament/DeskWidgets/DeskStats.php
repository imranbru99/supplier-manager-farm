<?php

namespace App\Filament\DeskWidgets;

use App\Models\SupplierManagerFarmRecord;
use App\Models\SupplierManagerFarmParty;
use App\Models\SupplierManagerFarmCash;
use App\Models\SupplierManagerFarmCrew;
use App\Models\SupplierManagerFarmSupply;
use App\Models\SupplierManagerFarmDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Supplier Manager Farm', (string) SupplierManagerFarmRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Supplier Manager Farm', (string) SupplierManagerFarmParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live party rows')->color('primary'),            Stat::make('Money · Copperpost', (string) SupplierManagerFarmCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dhaka', (string) SupplierManagerFarmCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Supplier Manager Farm', (string) SupplierManagerFarmSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Copperpost', (string) SupplierManagerFarmDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live diary rows')->color('primary'),
        ];
    }
}
