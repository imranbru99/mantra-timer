<?php

namespace App\Filament\Desk;

use App\Filament\Desk\MalaSitResource\Pages;
use App\Models\MalaSit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MalaSitResource extends Resource
{
    protected static ?string $model = MalaSit::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Timer';

    protected static ?string $modelLabel = 'Mantra Timer';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('mantra_name')->label('Mantra')->required()->maxLength(180),
                Forms\Components\DatePicker::make('sat_on')->label('Date'),
                Forms\Components\TextInput::make('bead_count')->label('Beads')->numeric(),
                Forms\Components\TextInput::make('minutes')->label('Minutes')->numeric(),
                Forms\Components\Toggle::make('broken')->label('Count broke'),
                Forms\Components\TextInput::make('place_name')->label('Place')->required()->maxLength(180),
                Forms\Components\Textarea::make('note')->label('What broke it')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('mantra_name')->label('Mantra')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sat_on')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('bead_count')->label('Beads')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('minutes')->label('Minutes')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('broken')->label('Count broke')->boolean(),
                Tables\Columns\TextColumn::make('place_name')->label('Place')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('What broke it')->limit(40)->toggleable(),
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
