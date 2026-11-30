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
            ->columns([
                TextColumn::make('section_key')
                    ->label('Bagian Halaman')
                    ->badge()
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
                    ->limit(40),

                TextColumn::make('subtitle')
                    ->label('Subtitle / Tag')
                    ->color('gray')
                    ->limit(30),

                TextColumn::make('button_label')
                    ->label('Tombol')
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
