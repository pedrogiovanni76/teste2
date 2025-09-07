<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InsumoResource\Pages;
use App\Models\Insumo;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InsumoResource extends Resource
{
    protected static ?string $model = Insumo::class;

    protected static ?string $navigationGroup = 'Operacional';
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document';
    protected static ?string $navigationLabel = 'Insumos';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nome')->required()->maxLength(255),
            Forms\Components\Select::make('cenario_id')->relationship('cenario', 'nome')->searchable()->preload()->required(),
            Forms\Components\Select::make('fornecedor_id')->relationship('fornecedor', 'nome')->searchable()->preload(),
            Forms\Components\TextInput::make('custo_unitario')->numeric()->minValue(0)->step('0.01'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nome')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cenario.nome')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('fornecedor.nome')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('custo_unitario')->money('BRL', 2),
            ])
            ->filters([])
            ->actions([ Tables\Actions\EditAction::make(), ])
            ->bulkActions([ Tables\Actions\DeleteBulkAction::make(), ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInsumos::route('/'),
            'create' => Pages\CreateInsumo::route('/create'),
            'edit' => Pages\EditInsumo::route('/{record}/edit'),
        ];
    }
}
