<?php

namespace App\Filament\DeskWidgets;

use App\Models\SafetyChecklistRecord;
use App\Models\SafetyChecklistParty;
use App\Models\SafetyChecklistCash;
use App\Models\SafetyChecklistCrew;
use App\Models\SafetyChecklistSupply;
use App\Models\SafetyChecklistDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Safety Checklist', (string) SafetyChecklistRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Safety Checklist', (string) SafetyChecklistParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live party rows')->color('primary'),            Stat::make('Money · Drifthouse', (string) SafetyChecklistCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Bangkok', (string) SafetyChecklistCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Safety Checklist', (string) SafetyChecklistSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Drifthouse', (string) SafetyChecklistDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live diary rows')->color('primary'),
        ];
    }
}
