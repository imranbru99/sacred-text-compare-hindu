<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ShastraPairResource\Pages;
use App\Models\ShastraPair;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ShastraPairResource extends Resource
{
    protected static ?string $model = ShastraPair::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Compare';

    protected static ?string $modelLabel = 'Sacred Text Compare';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('shloka_ref')->label('Shloka')->required()->maxLength(180),
                Forms\Components\TextInput::make('first_by')->label('First rendering')->required()->maxLength(180),
                Forms\Components\TextInput::make('second_by')->label('Second rendering')->required()->maxLength(180),
                Forms\Components\DatePicker::make('compared_on')->label('Compared'),
                Forms\Components\TextInput::make('difference')->label('Difference')->required()->maxLength(180),
                Forms\Components\Toggle::make('teach')->label('Teach'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('shloka_ref')->label('Shloka')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('first_by')->label('First rendering')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('second_by')->label('Second rendering')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('compared_on')->label('Compared')->date()->sortable(),
                Tables\Columns\TextColumn::make('difference')->label('Difference')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('teach')->label('Teach')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
