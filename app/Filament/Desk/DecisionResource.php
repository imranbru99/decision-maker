<?php

namespace App\Filament\Desk;

use App\Filament\Desk\DecisionResource\Pages;
use App\Models\Decision;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DecisionResource extends Resource
{
    protected static ?string $model = Decision::class;

    protected static ?string $navigationIcon = 'heroicon-o-scale';

    protected static ?string $navigationLabel = 'Decisions';

    protected static ?string $modelLabel = 'Decision Maker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('choice')->label('Choice')->required()->maxLength(180),
                Forms\Components\TextInput::make('took')->label('Took')->required()->maxLength(180),
                Forms\Components\TextInput::make('left')->label('Left')->required()->maxLength(180),
                Forms\Components\Textarea::make('reason')->label('Reason')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('choice')->label('Choice')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('took')->label('Took')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('left')->label('Left')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('reason')->label('Reason')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
