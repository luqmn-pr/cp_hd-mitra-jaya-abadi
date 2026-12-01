<?php

namespace App\Filament\Resources\HomepageSections\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HomepageSectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->stackedOnMobile()
            ->columns([
                TextColumn::make('section_key')
                    ->label('Bagian Halaman')
                    ->badge()
                    ->wrapHeader()
                    ->alignCenter()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'hero' => 'Hero Beranda',
                        'about_intro' => 'Tentang Kami',
                        'services_intro' => 'Header Layanan Kami',
                        'portfolio_intro' => 'Header Portofolio',
                        'partners_intro' => 'Header Klien & Mitra',
                        'cta' => 'Header Kontak',
                        'service_cta' => 'Sidebar Konsultasi Layanan',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('title')
                    ->label('Judul Bagian')
                    ->searchable()
                    ->weight('bold')
                    ->wrap()
                    ->limit(60)
                    ->tooltip(fn ($record): string => $record->title),

                TextColumn::make('subtitle')
                    ->label('Subtitle / Tag')
                    ->color('gray')
                    ->wrap()
                    ->limit(45)
                    ->tooltip(fn ($record): ?string => $record->subtitle),

                TextColumn::make('button_label')
                    ->label('Tombol')
                    ->wrap()
                    ->limit(25)
                    ->placeholder('-'),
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
