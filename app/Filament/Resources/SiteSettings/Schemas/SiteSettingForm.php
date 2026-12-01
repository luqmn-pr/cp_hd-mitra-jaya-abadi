<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 1, 'xl' => 3])
            ->components([
                Section::make('Identitas & Legalitas Perusahaan')
                    ->columnSpan(['default' => 1, 'xl' => 2])
                    ->schema([
                        Grid::make(['default' => 1, 'md' => 2])->schema([
                            TextInput::make('company_name')
                                ->label('Nama Perusahaan')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('tagline')
                                ->label('Tagline / Slogan')
                                ->maxLength(255),
                        ]),

                        Grid::make(['default' => 1, 'md' => 2])->schema([
                            TextInput::make('director_name')
                                ->label('Nama Direktur')
                                ->placeholder('Contoh: Devi Indriyani'),

                            TextInput::make('director_title')
                                ->label('Jabatan Pimpinan')
                                ->default('Direktur'),
                        ]),

                        Grid::make(['default' => 1, 'md' => 2])->schema([
                            TextInput::make('nib')
                                ->label('Nomor Induk Berusaha (NIB)')
                                ->placeholder('2008210031124'),

                            TextInput::make('established_date')
                                ->label('Waktu Pendirian')
                                ->placeholder('Agustus 2021'),
                        ]),

                        TextInput::make('notary_deed')
                            ->label('Akta Pendirian Notaris')
                            ->placeholder('Tina Martina, S.H., M.KN.'),

                        Grid::make(['default' => 1, 'md' => 2])->schema([
                            TextInput::make('email')
                                ->label('Email Kontak')
                                ->email()
                                ->required()
                                ->helperText('Ditampilkan pada bagian kontak dan footer website.'),

                            TextInput::make('whatsapp')
                                ->label('Nomor WhatsApp')
                                ->placeholder('081220005260')
                                ->helperText('Dipakai otomatis pada seluruh tombol CTA WhatsApp.'),
                        ]),

                        Grid::make(['default' => 1, 'md' => 2])->schema([
                            TextInput::make('phone')
                                ->label('Nomor Telepon Kantor')
                                ->placeholder('081220005260'),

                            TextInput::make('google_maps_url')
                                ->label('URL Google Maps Embed')
                                ->placeholder('https://maps.google.com/maps?q=...&output=embed')
                                ->helperText('Gunakan URL embed iframe Google Maps.'),
                        ]),

                        Textarea::make('address')
                            ->label('Alamat Kantor & Workshop')
                            ->rows(3),

                        Textarea::make('footer_description')
                            ->label('Deskripsi Footer')
                            ->rows(3),

                        Repeater::make('social_links')
                            ->label('Tautan Media Sosial')
                            ->schema([
                                TextInput::make('platform')
                                    ->label('Platform')
                                    ->placeholder('Instagram, Facebook, LinkedIn, TikTok'),
                                TextInput::make('url')
                                    ->label('URL Profil')
                                    ->placeholder('https://...'),
                            ])
                            ->columns(['default' => 1, 'md' => 2])
                            ->collapsible()
                            ->defaultItems(0),
                    ]),

                Section::make('Logo & Favicon')
                    ->columnSpan(['default' => 1, 'xl' => 1])
                    ->schema([
                        FileUpload::make('logo')
                            ->label('Logo Utama Website')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('settings/logo')
                            ->helperText('Opsional: menggantikan logo SVG default di header dan footer (tinggi ~40px).'),

                        FileUpload::make('favicon')
                            ->label('Favicon Tab Browser')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('settings/favicon')
                            ->helperText('Format ICO atau PNG (32x32 px).'),
                    ]),
            ]);
    }
}
