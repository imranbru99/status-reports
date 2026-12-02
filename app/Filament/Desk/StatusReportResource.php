<?php

namespace App\Filament\Desk;

use App\Filament\Desk\StatusReportResource\Pages;
use App\Models\StatusReport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StatusReportResource extends Resource
{
    protected static ?string $model = StatusReport::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Status';

    protected static ?string $modelLabel = 'Status Reports';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('project')->label('Project')->required()->maxLength(180),
                Forms\Components\DatePicker::make('week_of')->label('Week'),
                Forms\Components\Textarea::make('done')->label('Done')->rows(4)->columnSpanFull(),
                Forms\Components\Textarea::make('next')->label('Next')->rows(4)->columnSpanFull(),
                Forms\Components\Textarea::make('blocked')->label('Blocked')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('project')->label('Project')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('week_of')->label('Week')->date()->sortable(),
                Tables\Columns\TextColumn::make('done')->label('Done')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('next')->label('Next')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('blocked')->label('Blocked')->limit(40)->toggleable(),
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
