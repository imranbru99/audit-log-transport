<?php

namespace App\Filament\DeskWidgets;

use App\Models\AuditLogTransportRecord;
use App\Models\AuditLogTransportParty;
use App\Models\AuditLogTransportCash;
use App\Models\AuditLogTransportCrew;
use App\Models\AuditLogTransportSupply;
use App\Models\AuditLogTransportDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Audit Log Transport', (string) AuditLogTransportRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Audit Log Transport', (string) AuditLogTransportParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Keelline', (string) AuditLogTransportCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Doha', (string) AuditLogTransportCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Audit Log Transport', (string) AuditLogTransportSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Keelline', (string) AuditLogTransportDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
