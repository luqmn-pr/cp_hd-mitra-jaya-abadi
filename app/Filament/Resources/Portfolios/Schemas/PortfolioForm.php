<?php

namespace App\Filament\Resources\Portfolios\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PortfolioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 1, 'xl' => 3])
            ->components([
                Section::make('Rincian Proyek')
                    ->columnSpan(['default' => 1, 'xl' => 2])
                    ->schema([
                        Grid::make(['default' => 1, 'md' => 2])->schema([
                            TextInput::make('title')
                                ->label('Judul Proyek / Portfolio')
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

                        Grid::make(['default' => 1, 'md' => 2])->schema([
                            Select::make('service_id')
                                ->label('Kategori Layanan')
                                ->relationship('service', 'name')
                                ->searchable()
                                ->preload()
                                ->required(),

                            TextInput::make('client_name')
                                ->label('Nama Klien / Institusi')
                                ->placeholder('Contoh: Universitas Padjadjaran'),
                        ]),

                        Textarea::make('excerpt')
                            ->label('Ringkasan Proyek')
                            ->rows(3)
                            ->helperText('Ditampilkan pada kartu portfolio di halaman depan.'),

                        RichEditor::make('description')
                            ->label('Deskripsi Lengkap Pekerjaan')
                            ->columnSpanFull(),

                        Repeater::make('images')
                            ->relationship('images')
                            ->label('Galeri Foto Dokumentasi')
                            ->schema([
                                FileUpload::make('path')
                                    ->label('Foto')
                                    ->image()
                                    ->disk('public')
                                    ->visibility('public')
                                    ->directory('portfolio/gallery')
                                    ->required(),
                                Grid::make(['default' => 1, 'md' => 2])->schema([
                                    TextInput::make('caption')
                                        ->label('Keterangan Foto'),
                                    TextInput::make('sort_order')
                                        ->label('Urutan')
                                        ->numeric()
                                        ->default(0),
                                ]),
                            ])
                            ->collapsible()
                            ->defaultItems(0),
                    ]),

                Section::make('Publikasi & Media')
                    ->columnSpan(['default' => 1, 'xl' => 1])
                    ->schema([
                        FileUpload::make('cover_image')
                            ->label('Foto Sampul Utama')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('portfolios')
                            ->helperText('Disimpan di storage/app/public/portfolios. Untuk deploy Vercel static routing, salin file gambar baru ke public/images/.'),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'published' => 'Aktif',
                                'draft' => 'Non Aktif',
                            ])
                            ->default('published')
                            ->native(false)
                            ->required()
                            ->helperText('Jika Aktif, portofolio tampil di Beranda, halaman Portofolio, dan Detail Layanan.'),

                        DatePicker::make('project_date')
                            ->label('Tanggal / Waktu Proyek')
                            ->default(now()),

                        DateTimePicker::make('published_at')
                            ->label('Waktu Publikasi')
                            ->default(now()),

                        Section::make('SEO (Opsional)')
                            ->compact()
                            ->collapsible()
                            ->collapsed()
                            ->schema([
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
