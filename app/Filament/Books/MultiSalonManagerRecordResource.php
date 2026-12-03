<?php

namespace App\Filament\Books;

use App\Filament\Books\MultiSalonManagerRecordResource\Pages;
use App\Models\MultiSalonManagerRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MultiSalonManagerRecordResource extends Resource
{
    protected static ?string $model = MultiSalonManagerRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Multi Salon Manager';

    protected static ?string $modelLabel = 'Multi Salon Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('service_name')->label('Service')->required()->maxLength(180),
                Forms\Components\TextInput::make('stylist_name')->label('Stylist')->required()->maxLength(180),
                Forms\Components\Toggle::make('retail_added')->label('Retail added'),
                Forms\Components\TextInput::make('owner_name')->label('Owner')->required()->maxLength(180),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
                Forms\Components\TextInput::make('external_ref')->label('External reference')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('service_name')->label('Service')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('stylist_name')->label('Stylist')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('retail_added')->label('Retail added')->boolean(),
                Tables\Columns\TextColumn::make('owner_name')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
                Tables\Columns\TextColumn::make('external_ref')->label('External reference')->searchable()->sortable(),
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
