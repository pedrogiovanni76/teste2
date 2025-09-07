<?php

namespace App\Filament\Resources\SimulacaoResource\Pages;

use App\Filament\Resources\SimulacaoResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSimulacoes extends ListRecords
{
    protected static string $resource = SimulacaoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
