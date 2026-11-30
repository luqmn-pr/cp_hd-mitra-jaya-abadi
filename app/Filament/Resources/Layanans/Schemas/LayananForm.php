<?php

namespace App\Filament\Resources\Layanans\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class LayananForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)->schema([
                    Section::make('Informasi Utama')
                        ->columnSpan(2)
                        ->schema([
                            Grid::make(2)->schema([
                                TextInput::make('name')
                                    ->label('Nama Layanan')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),

                                TextInput::make('slug')
                                    ->label('Slug URL')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(255),
                            ]),

                            Textarea::make('short_description')
                                ->label('Deskripsi Kartu Beranda')
                                ->rows(4)
                                ->required()
                                ->helperText('Ditampilkan pada kartu layanan di beranda dan daftar layanan.'),

                            Textarea::make('description')
                                ->label('Deskripsi Header Halaman Detail')
                                ->rows(4)
                                ->helperText('Ditampilkan pada bagian atas (header) halaman detail layanan. Jika dikosongkan, otomatis menggunakan Deskripsi Kartu Beranda.'),
                        ]),

                    Section::make('Pengaturan & Media')
                        ->columnSpan(1)
                        ->schema([
                            Toggle::make('is_active')
                                ->label('Status Aktif')
                                ->default(true)
                                ->helperText('Jika nonaktif, tidak akan tampil di publik.'),

                            Toggle::make('is_featured')
                                ->label('Layanan Unggulan')
                                ->default(true),

                            TextInput::make('sort_order')
                                ->label('Urutan Tampil')
                                ->numeric()
                                ->default(0),

                            FileUpload::make('thumbnail')
                                ->label('Foto Thumbnail Kartu')
                                ->image()
                                ->disk('public')
                                ->visibility('public')
                                ->directory('services/thumbnails')
                                ->helperText('Ditampilkan pada kartu layanan di beranda dan daftar layanan. Jika kosong, otomatis memakai gambar bawaan.'),

                            FileUpload::make('hero_image')
                                ->label('Foto Sampul / Banner Detail')
                                ->image()
                                ->disk('public')
                                ->visibility('public')
                                ->directory('services/banners')
                                ->helperText('Opsional: ditampilkan sebagai banner lebar di bagian atas halaman detail layanan.'),

                            TextInput::make('meta_title')
                                ->label('Meta Title (SEO)'),

                            Textarea::make('meta_description')
                                ->label('Meta Description (SEO)')
                                ->rows(2),
                        ]),
                ]),
            ]);
    }
}
