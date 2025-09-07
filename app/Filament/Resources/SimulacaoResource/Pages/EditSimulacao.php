<?php

namespace App\Filament\Resources\SimulacaoResource\Pages;

use App\Filament\Resources\SimulacaoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSimulacao extends EditRecord
{
    protected static string $resource = SimulacaoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
