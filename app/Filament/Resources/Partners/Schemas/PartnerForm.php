<?php

namespace App\Filament\Resources\Partners\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PartnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Section::make('Informasi Mitra & Klien')
                    ->columnSpan(['default' => 1, 'lg' => 2])
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Klien / Mitra')
                            ->placeholder('Contoh: Universitas Padjadjaran')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('website_url')
                            ->label('Tautan Website Resmi')
                            ->placeholder('https://unpad.ac.id')
                            ->url()
                            ->maxLength(255),

                        Textarea::make('description')
                            ->label('Catatan / Keterangan (Opsional)')
                            ->rows(3),
                    ]),

                Section::make('Logo & Status')
                    ->columnSpan(['default' => 1, 'lg' => 1])
                    ->schema([
                        FileUpload::make('logo')
                            ->label('Logo Mitra (PNG Transparan disarankan)')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('partners'),

                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0),

                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true),
                    ]),
            ]);
    }
}
