<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JogoUsuarioResource\Pages;
use App\Filament\Resources\JogoUsuarioResource\RelationManagers;
use App\Models\JogoUsuario;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class JogoUsuarioResource extends Resource
{
    protected static ?string $model = JogoUsuario::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('jogo_id')
                    ->relationship('jogo', 'id')
                    ->required(),
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Forms\Components\Select::make('empresa_id')
                    ->relationship('empresa', 'id'),
                Forms\Components\TextInput::make('papel')
                    ->required()
                    ->maxLength(20)
                    ->default('diretor'),
                Forms\Components\Toggle::make('ativo')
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
                Tables\Columns\TextColumn::make('user.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('empresa.id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('papel')
                    ->searchable(),
                Tables\Columns\IconColumn::make('ativo')
                    ->boolean(),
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
            'index' => Pages\ListJogoUsuarios::route('/'),
            'create' => Pages\CreateJogoUsuario::route('/create'),
            'edit' => Pages\EditJogoUsuario::route('/{record}/edit'),
        ];
    }
}
