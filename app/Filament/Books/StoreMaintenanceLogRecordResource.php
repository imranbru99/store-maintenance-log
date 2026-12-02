<?php

namespace App\Filament\Books;

use App\Filament\Books\StoreMaintenanceLogRecordResource\Pages;
use App\Models\StoreMaintenanceLogRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StoreMaintenanceLogRecordResource extends Resource
{
    protected static ?string $model = StoreMaintenanceLogRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Store Maintenance Log';

    protected static ?string $modelLabel = 'Store Maintenance Log';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('asset_code')->label('Asset')->required()->maxLength(180),
                Forms\Components\TextInput::make('fault_title')->label('Fault')->required()->maxLength(180),
                Forms\Components\DatePicker::make('reported_on')->label('Reported'),
                Forms\Components\TextInput::make('repair_cost')->label('Repair cost')->numeric(),
                Forms\Components\TextInput::make('counter_name')->label('Counter')->required()->maxLength(180),
                Forms\Components\TextInput::make('channel_name')->label('Channel')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('asset_code')->label('Asset')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('fault_title')->label('Fault')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('reported_on')->label('Reported')->date()->sortable(),
                Tables\Columns\TextColumn::make('repair_cost')->label('Repair cost')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('counter_name')->label('Counter')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('channel_name')->label('Channel')->searchable()->sortable(),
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
