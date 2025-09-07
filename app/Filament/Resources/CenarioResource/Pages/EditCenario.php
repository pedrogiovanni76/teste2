<?php

namespace App\Filament\Resources\CenarioResource\Pages;

use App\Filament\Resources\CenarioResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCenario extends EditRecord
{
    protected static string $resource = CenarioResource::class;

    protected function getHeaderActions(): array
    {
        return [ Actions\DeleteAction::make(), ];
    }
}
