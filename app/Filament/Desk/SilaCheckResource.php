<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SilaCheckResource\Pages;
use App\Models\SilaCheck;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SilaCheckResource extends Resource
{
    protected static ?string $model = SilaCheck::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-circle';

    protected static ?string $navigationLabel = 'Habits';

    protected static ?string $modelLabel = 'Buddhist Habit Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('training_name')->label('Training')->required()->maxLength(180),
                Forms\Components\DatePicker::make('checked_on')->label('Day'),
                Forms\Components\Toggle::make('kept')->label('Kept'),
                Forms\Components\Select::make('precept')->label('Precept')->options(['harm' => 'Harm', 'taking' => 'Taking', 'speech' => 'Speech', 'intoxication' => 'Intoxication', 'livelihood' => 'Livelihood', 'custom' => 'Custom'])->required(),
                Forms\Components\TextInput::make('streak')->label('Streak')->numeric(),
                Forms\Components\Toggle::make('broke')->label('Broke'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('training_name')->label('Training')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('checked_on')->label('Day')->date()->sortable(),
                Tables\Columns\IconColumn::make('kept')->label('Kept')->boolean(),
                Tables\Columns\TextColumn::make('precept')->label('Precept')->badge()->searchable(),
                Tables\Columns\TextColumn::make('streak')->label('Streak')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('broke')->label('Broke')->boolean(),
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
