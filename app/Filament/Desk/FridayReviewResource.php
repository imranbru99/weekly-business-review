<?php

namespace App\Filament\Desk;

use App\Filament\Desk\FridayReviewResource\Pages;
use App\Models\FridayReview;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FridayReviewResource extends Resource
{
    protected static ?string $model = FridayReview::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationLabel = 'Review';

    protected static ?string $modelLabel = 'Weekly Business Review';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('week_of')->label('Week'),
                Forms\Components\Textarea::make('worked')->label('Worked')->rows(4)->columnSpanFull(),
                Forms\Components\Textarea::make('failed')->label('Failed')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('change')->label('Change')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('week_of')->label('Week')->date()->sortable(),
                Tables\Columns\TextColumn::make('worked')->label('Worked')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('failed')->label('Failed')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('change')->label('Change')->searchable()->sortable(),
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
