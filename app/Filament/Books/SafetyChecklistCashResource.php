<?php

namespace App\Filament\Books;

use App\Filament\Books\SafetyChecklistCashResource\Pages;
use App\Models\SafetyChecklistCash;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SafetyChecklistCashResource extends Resource
{
    protected static ?string $model = SafetyChecklistCash::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Money · Drifthouse';

    protected static ?string $modelLabel = 'Money · Drifthouse';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('payer_name')->label('Payer')->required()->maxLength(180),
                Forms\Components\DatePicker::make('issued_on')->label('Issued'),
                Forms\Components\TextInput::make('net_amount')->label('Net')->numeric(),
                Forms\Components\Select::make('method_name')->label('Method')->options(['cash' => 'Cash', 'card' => 'Card', 'transfer' => 'Transfer', 'credit' => 'Credit'])->required(),
                Forms\Components\Select::make('money_state')->label('Money state')->options(['draft' => 'Draft', 'sent' => 'Sent', 'partial' => 'Partial', 'paid' => 'Paid'])->required(),
                Forms\Components\DatePicker::make('chase_on')->label('Chase on'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('payer_name')->label('Payer')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('issued_on')->label('Issued')->date()->sortable(),
                Tables\Columns\TextColumn::make('net_amount')->label('Net')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('method_name')->label('Method')->badge()->searchable(),
                Tables\Columns\TextColumn::make('money_state')->label('Money state')->badge()->searchable(),
                Tables\Columns\TextColumn::make('chase_on')->label('Chase on')->date()->sortable(),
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
