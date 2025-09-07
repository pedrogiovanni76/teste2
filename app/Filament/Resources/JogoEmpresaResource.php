<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JogoEmpresaResource\Pages;
use App\Filament\Resources\JogoEmpresaResource\RelationManagers;
use App\Models\JogoEmpresa;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class JogoEmpresaResource extends Resource
{
    protected static ?string $model = JogoEmpresa::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('jogo_id')
                    ->relationship('jogo', 'id')
                    ->required(),
                Forms\Components\Select::make('empresa_id')
                    ->relationship('empresa', 'id')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('jogo.id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('empresa.id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJogoEmpresas::route('/'),
            'create' => Pages\CreateJogoEmpresa::route('/create'),
            'edit' => Pages\EditJogoEmpresa::route('/{record}/edit'),
        ];
    }
}
