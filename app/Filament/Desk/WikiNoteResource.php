<?php

namespace App\Filament\Desk;

use App\Filament\Desk\WikiNoteResource\Pages;
use App\Models\WikiNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WikiNoteResource extends Resource
{
    protected static ?string $model = WikiNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Wiki';

    protected static ?string $modelLabel = 'Knowledge Base Personal';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('title')->label('Title')->required()->maxLength(180),
                Forms\Components\TextInput::make('slug_key')->label('Page key')->required()->maxLength(180),
                Forms\Components\Textarea::make('summary')->label('Summary')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('source')->label('Source')->required()->maxLength(180),
                Forms\Components\Toggle::make('trusted')->label('Trusted'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('slug_key')->label('Page key')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('summary')->label('Summary')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('source')->label('Source')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('trusted')->label('Trusted')->boolean(),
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
