<?php

namespace App\Filament\Books;

use App\Filament\Books\MenuManagerRecordResource\Pages;
use App\Models\MenuManagerRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MenuManagerRecordResource extends Resource
{
    protected static ?string $model = MenuManagerRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Menu Manager';

    protected static ?string $modelLabel = 'Menu Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('dish_name')->label('Dish')->required()->maxLength(180),
                Forms\Components\Select::make('course_name')->label('Course')->options(['starter' => 'Starter', 'main' => 'Main', 'side' => 'Side', 'dessert' => 'Dessert'])->required(),
                Forms\Components\TextInput::make('menu_price')->label('Menu price')->numeric(),
                Forms\Components\TextInput::make('prep_minutes')->label('Prep minutes')->numeric(),
                Forms\Components\TextInput::make('table_code')->label('Table')->required()->maxLength(180),
                Forms\Components\TextInput::make('balance_due')->label('Balance')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('dish_name')->label('Dish')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('course_name')->label('Course')->badge()->searchable(),
                Tables\Columns\TextColumn::make('menu_price')->label('Menu price')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('prep_minutes')->label('Prep minutes')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('table_code')->label('Table')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('balance_due')->label('Balance')->searchable()->sortable(),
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
