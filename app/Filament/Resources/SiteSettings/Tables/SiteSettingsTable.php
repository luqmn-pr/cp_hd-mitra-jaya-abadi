<?php

namespace App\Filament\Resources\SiteSettings\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SiteSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->stackedOnMobile()
            ->columns([
                ImageColumn::make('logo')
                    ->label('Logo')
                    ->disk('public')
                    ->rounded('md')
                    ->alignCenter(),

                TextColumn::make('company_name')
                    ->label('Nama Perusahaan')
                    ->weight('bold')
                    ->wrap(),

                TextColumn::make('email')
                    ->label('Email')
                    ->wrap(),

                TextColumn::make('whatsapp')
                    ->label('WhatsApp')
                    ->alignCenter(),

                TextColumn::make('phone')
                    ->label('Telepon')
                    ->alignCenter(),

                TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->wrapHeader()
                    ->alignCenter(),
            ])
            ->recordActionsColumnLabel('Aksi')
            ->recordActionsAlignment('fi-align-center')
            ->recordActions([
                EditAction::make()->label('Ubah Kontak'),
            ]);
    }
}
