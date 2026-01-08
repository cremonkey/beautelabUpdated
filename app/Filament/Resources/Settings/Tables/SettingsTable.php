<?php

namespace App\Filament\Resources\Settings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('site_logo')
                    ->disk('public')
                    ->size(60),
                
                TextColumn::make('site_name')
                    ->searchable(),
                
                TextColumn::make('site_email')
                    ->copyable()
                    ->icon('heroicon-m-envelope'),
                
                TextColumn::make('site_phone')
                    ->copyable()
                    ->icon('heroicon-m-phone'),
                
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
