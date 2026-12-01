<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Layanans\LayananResource;
use App\Filament\Resources\Partners\PartnerResource;
use App\Filament\Resources\Portfolios\PortfolioResource;
use App\Filament\Resources\SiteSettings\SiteSettingResource;
use App\Models\Layanan;
use App\Models\Partner;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected static ?bool $isLazyLoaded = false;

    protected function getColumns(): int|array|null
    {
        return [
            'default' => 1,
            '@md' => 2,
            '@5xl' => 4,
        ];
    }

    protected function getStats(): array
    {
        $activeServices = Layanan::where('is_active', true)->count();
        $publishedPortfolios = Portfolio::published()->count();
        $activePartners = Partner::where('is_active', true)->count();
        $whatsapp = SiteSetting::first()?->whatsapp ?? '081220005260';

        return [
            Stat::make('Layanan Aktif', (string) $activeServices)
                ->description('Bidang layanan tampil di beranda')
                ->descriptionIcon(Heroicon::OutlinedBriefcase)
                ->color('primary')
                ->url(LayananResource::getUrl('index')),

            Stat::make('Portofolio Publik', (string) $publishedPortfolios)
                ->description('Proyek & dokumentasi tayang')
                ->descriptionIcon(Heroicon::OutlinedPhoto)
                ->color('success')
                ->url(PortfolioResource::getUrl('index')),

            Stat::make('Klien & Mitra', (string) $activePartners)
                ->description('Perguruan tinggi & institusi')
                ->descriptionIcon(Heroicon::OutlinedBuildingOffice2)
                ->color('info')
                ->url(PartnerResource::getUrl('index')),

            Stat::make('WhatsApp Layanan', $whatsapp)
                ->description('Kontak resmi terhubung ke semua CTA')
                ->descriptionIcon(Heroicon::OutlinedPhone)
                ->color('warning')
                ->url(SiteSettingResource::getUrl('index')),
        ];
    }
}
