<?php

namespace App\Filament\Resources\JogoEmpresaResource\Pages;

use App\Filament\Resources\JogoEmpresaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJogoEmpresa extends EditRecord
{
    protected static string $resource = JogoEmpresaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
