<?php

namespace App\Filament\Resources\Partners\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PartnersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')
                    ->label('Logo')
                    ->disk('public')
                    ->rounded('md')
                    ->alignCenter(),

                TextColumn::make('name')
                    ->label('Nama Mitra / Klien')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('website_url')
                    ->label('Website')
                    ->color('brand')
                    ->openUrlInNewTab(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->alignCenter()
                    ->sortable(),
            ])
            ->defaultSort('sort_order', 'asc')
            ->recordActionsColumnLabel('Aksi')
            ->recordActionsAlignment('fi-align-center')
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
