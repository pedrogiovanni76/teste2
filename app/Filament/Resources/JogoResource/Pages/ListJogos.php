<?php

namespace App\Filament\Resources\JogoResource\Pages;

use App\Filament\Resources\JogoResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJogos extends ListRecords
{
    protected static string $resource = JogoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
