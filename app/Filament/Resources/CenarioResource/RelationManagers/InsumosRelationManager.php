<?php

namespace App\Filament\Resources\CenarioResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class InsumosRelationManager extends RelationManager
{
    protected static string $relationship = 'insumos';
    protected static ?string $title = 'Insumos do Cenário';
    protected static ?string $recordTitleAttribute = 'nome';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nome')
                ->label('Nome')
                ->required()
                ->maxLength(255),

            Forms\Components\Select::make('fornecedor_id')
                ->label('Fornecedor')
                ->relationship('fornecedor', 'nome')
                ->searchable()
                ->preload(),

            Forms\Components\TextInput::make('custo_unitario')
                ->label('Custo Unitário')
                ->numeric()
                ->minValue(0)
                ->step('0.01'),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nome')->label('Nome')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('fornecedor.nome')->label('Fornecedor')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('custo_unitario')->label('Custo Unitário')
                    ->money('BRL', locale: 'pt_BR'),
                Tables\Columns\TextColumn::make('created_at')->label('Criado em')->dateTime(), // mais compatível que ->since()
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('Adicionar Insumo'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()->label('Remover'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }
}
