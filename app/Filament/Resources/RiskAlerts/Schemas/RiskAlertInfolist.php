<?php

namespace App\Filament\Resources\RiskAlerts\Schemas;

use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class RiskAlertInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                View::make('filament.resources.risk-alerts.infolists.risk-alert-overview')
                    ->columnSpanFull(),
            ]);
    }
}
