<?php

namespace App\Filament\Resources\HomepageSections\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HomepageSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Section::make('Konten Bagian Beranda & Halaman Layanan')
                    ->description('Setiap section terhubung langsung dengan judul, subjudul, deskripsi, dan tombol CTA pada tampilan website publik.')
                    ->columnSpan(['default' => 1, 'lg' => 2])
                    ->schema([
                        Grid::make(['default' => 1, 'md' => 2])->schema([
                            Select::make('section_key')
                                ->label('Posisi Tampilan (Section)')
                                ->options([
                                    'hero' => 'Hero Beranda (Headline & Tombol Utama)',
                                    'about_intro' => 'Tentang Kami (Profil & Tombol Unduh PDF)',
                                    'services_intro' => 'Header Bagian Layanan Kami',
                                    'portfolio_intro' => 'Header Bagian Portofolio Perusahaan',
                                    'partners_intro' => 'Header Bagian Klien & Mitra Kami',
                                    'cta' => 'Header & Tombol CTA Bagian Kontak',
                                    'service_cta' => 'Sidebar Konsultasi Halaman Detail Layanan',
                                ])
                                ->disabled(fn (string $operation): bool => $operation === 'edit')
                                ->searchable()
                                ->required()
                                ->helperText('Kunci posisi bagian pada halaman beranda atau halaman detail layanan.'),

                            TextInput::make('subtitle')
                                ->label('Subjudul / Tagline / Kicker')
                                ->placeholder('Contoh: Bervariasi, Berkualitas, Terpercaya, dan Amanah.')
                                ->helperText('Pada Hero menjadi tagline tebal; pada Kontak menjadi judul kartu; pada Detail Layanan menjadi label kecil di atas judul sidebar.'),
                        ]),

                        TextInput::make('title')
                            ->label('Judul Utama Bagian')
                            ->required()
                            ->helperText('Judul utama yang tampil di halaman publik.'),

                        Textarea::make('description')
                            ->label('Deskripsi / Teks Paragraf (Pisahkan paragraf dengan Enter 2x)')
                            ->rows(7)
                            ->helperText('Pada bagian Tentang Kami, pisahkan paragraf menggunakan baris kosong (Enter 2x).'),
                    ]),

                Section::make('Tombol CTA, Media & Status')
                    ->columnSpan(['default' => 1, 'lg' => 1])
                    ->schema([
                        TextInput::make('button_label')
                            ->label('Teks Tombol CTA')
                            ->placeholder('Contoh: Lihat Layanan Kami'),

                        TextInput::make('button_url')
                            ->label('Tautan Tombol')
                            ->placeholder('#layanan atau /portfolio'),

                        FileUpload::make('image')
                            ->label('Gambar Ilustrasi / Banner (Opsional)')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('homepage/sections')
                            ->helperText('Pada Hero, menggantikan gambar triptych default bila diunggah.'),

                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0),

                        Toggle::make('is_active')
                            ->label('Tampilkan Section')
                            ->default(true),
                    ]),
            ]);
    }
}
