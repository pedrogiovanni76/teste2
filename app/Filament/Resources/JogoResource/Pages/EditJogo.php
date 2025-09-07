<?php

namespace App\Filament\Resources\JogoResource\Pages;

use App\Filament\Resources\JogoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJogo extends EditRecord
{
    protected static string $resource = JogoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
