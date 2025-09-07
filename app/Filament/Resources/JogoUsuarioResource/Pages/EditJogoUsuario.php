<?php

namespace App\Filament\Resources\JogoUsuarioResource\Pages;

use App\Filament\Resources\JogoUsuarioResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJogoUsuario extends EditRecord
{
    protected static string $resource = JogoUsuarioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
