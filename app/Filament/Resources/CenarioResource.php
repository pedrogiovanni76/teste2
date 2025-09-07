<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CenarioResource\Pages;
use App\Filament\Resources\CenarioResource\RelationManagers\InsumosRelationManager;
use App\Models\Cenario;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CenarioResource extends Resource
{
    protected static ?string $model = Cenario::class;

    protected static ?string $navigationGroup = 'Operacional';
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationLabel = 'Cenários';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nome')->required()->maxLength(255),
            Forms\Components\TextInput::make('versao')->maxLength(50),
            Forms\Components\Textarea::make('descricao')->rows(3)->maxLength(1000)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nome')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('versao')->sortable(),
                Tables\Columns\TextColumn::make('insumos_count')->counts('insumos')->label('Qtd. Insumos')->sortable(),
                Tables\Columns\TextColumn::make('updated_at')->dateTime()->sortable(),
            ])
            ->actions([ Tables\Actions\EditAction::make(), ])
            ->bulkActions([ Tables\Actions\DeleteBulkAction::make(), ]);
    }

    public static function getRelations(): array
    {
        return [ InsumosRelationManager::class ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCenarios::route('/'),
            'create' => Pages\CreateCenario::route('/create'),
            'edit' => Pages\EditCenario::route('/{record}/edit'),
        ];
    }
}
