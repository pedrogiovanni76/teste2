<?php

namespace App\Filament\Resources\JogoEmpresaResource\Pages;

use App\Filament\Resources\JogoEmpresaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJogoEmpresas extends ListRecords
{
    protected static string $resource = JogoEmpresaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
