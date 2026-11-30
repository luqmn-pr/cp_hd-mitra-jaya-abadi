<?php

namespace App\Filament\Resources\HomepageSections\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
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
                    ->color('gray'),

                TextColumn::make('button_label')
                    ->label('Tombol')
                    ->placeholder('-'),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
            ])
            ->defaultSort('sort_order', 'asc')
            ->recordActionsColumnLabel('Aksi')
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
