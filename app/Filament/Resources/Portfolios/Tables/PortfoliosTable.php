<?php

namespace App\Filament\Resources\Portfolios\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PortfoliosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->stackedOnMobile()
            ->columns([
                ImageColumn::make('cover_image')
                    ->label('Sampul')
                    ->disk('public')
                    ->rounded('lg')
                    ->alignCenter(),

                TextColumn::make('title')
                    ->label('Judul Proyek')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap()
                    ->limit(40)
                    ->tooltip(fn ($record): string => $record->title),

                TextColumn::make('service.name')
                    ->label('Layanan')
                    ->badge()
                    ->wrap()
                    ->wrapHeader()
                    ->sortable(),

                TextColumn::make('client_name')
                    ->label('Klien')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->limit(28)
                    ->tooltip(fn ($record): ?string => $record->client_name)
                    ->color('gray'),

                IconColumn::make('status')
                    ->label('Status')
                    ->boolean()
                    ->getStateUsing(fn ($record): bool => $record->status === 'published')
                    ->tooltip(fn ($record): string => $record->status === 'published' ? 'Aktif' : 'Non Aktif')
                    ->alignCenter()
                    ->sortable(),

                TextColumn::make('project_date')
                    ->label('Waktu Proyek')
                    ->date('M Y')
                    ->wrapHeader()
                    ->alignCenter()
                    ->sortable(),
            ])
            ->defaultSort('project_date', 'desc')
            ->filters([
                SelectFilter::make('service')
                    ->relationship('service', 'name')
                    ->label('Filter Layanan'),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'published' => 'Aktif',
                        'draft' => 'Non Aktif',
                    ]),
            ])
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
