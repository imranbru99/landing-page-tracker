<?php

namespace App\Filament\Desk;

use App\Filament\Desk\LandingPageResource\Pages;
use App\Models\LandingPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LandingPageResource extends Resource
{
    protected static ?string $model = LandingPage::class;

    protected static ?string $navigationIcon = 'heroicon-o-window';

    protected static ?string $navigationLabel = 'Pages';

    protected static ?string $modelLabel = 'Landing Page Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('page')->label('Page')->required()->maxLength(180),
                Forms\Components\TextInput::make('offer')->label('Offer')->required()->maxLength(180),
                Forms\Components\TextInput::make('visits')->label('Visits')->numeric(),
                Forms\Components\TextInput::make('signups')->label('Signups')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('page')->label('Page')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('offer')->label('Offer')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('visits')->label('Visits')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('signups')->label('Signups')->searchable()->sortable(),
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
