<?php

namespace Tests\Feature;

use App\Models\HomepageSection;
use App\Models\Layanan;
use App\Models\Partner;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyProfilePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
    }

    public function test_homepage_is_accessible(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('HD Mitra Jaya Abadi');
        $response->assertSee('Solusi Terpadu');
        $response->assertSee('Berbagai Kebutuhan');
        $response->assertSee('Bervariasi, Berkualitas, Terpercaya, dan Amanah.');
        $response->assertSee('6281220005260');
        $response->assertSee('images/logo-icon.svg');
        $response->assertSee('Percetakan');
        $response->assertSee('Konveksi');
        $response->assertDontSee('aria-label="Instagram"', false);
        $response->assertDontSee('aria-label="Facebook"', false);
        $response->assertDontSee('aria-label="LinkedIn"', false);
        $response->assertSee('hidden lg:block lg:col-span-6', false);
        $response->assertSee('id="services-carousel"', false);
        $response->assertSee('id="services-carousel-controls"', false);
        $response->assertSee('id="portfolio-mobile-carousels"', false);
        $response->assertSee('id="portfolio-mobile-track-1"', false);
        $response->assertSee('id="portfolio-mobile-track-2"', false);
        $response->assertDontSee('id="portfolio-mobile-controls-1"', false);
        $response->assertSee('id="partners-carousel"', false);
        $response->assertSee('hover:scale-[1.04]', false);
        $response->assertDontSee('grayscale opacity-75', false);
    }

    public function test_homepage_renders_clean_empty_state_when_portfolios_and_partners_are_empty(): void
    {
        Portfolio::query()->delete();
        Partner::query()->delete();

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Portofolio Perusahaan');
        $response->assertSee('Dokumentasi Portofolio Segera Hadir');
        $response->assertSee('Klien &amp; Mitra Kami', false);
        $response->assertSee('Daftar Klien &amp; Mitra Segera Hadir', false);
        $response->assertDontSee('0 Proyek');
        $response->assertDontSee('id="portfolio-grid"', false);
        $response->assertDontSee('id="partners-carousel"', false);
    }

    public function test_about_page_is_accessible(): void
    {
        $response = $this->get(route('about'));

        $response->assertStatus(200);
        $response->assertSee('Tentang Kami');
        $response->assertSee('Visi Kami');
    }

    public function test_services_page_is_accessible(): void
    {
        $response = $this->get(route('services'));

        $response->assertStatus(200);
        $response->assertSee('Layanan Kami');
        $response->assertSee('Percetakan');
        $response->assertSee('Konveksi');
        $response->assertSee('Pengadaan Barang &amp; Jasa', false);
        $response->assertSee('Sistem Informasi');
    }

    public function test_service_detail_page_is_accessible(): void
    {
        $service = Service::first();
        $this->assertNotNull($service);

        $response = $this->get(route('service.detail', $service->slug));

        $response->assertStatus(200);
        $response->assertSee($service->name);
        $response->assertSee('Portofolio '.$service->name);
        $response->assertDontSee('Contoh Produk Lainnya');
        $response->assertSee('Temukan Solusi yang Tepat untuk Kebutuhan Anda');
        $response->assertSee('Konsultasi via WhatsApp');
        $response->assertSee('Informasi Kontak &amp; Lokasi', false);
        $response->assertDontSee('Deskripsi Layanan');
        $response->assertDontSee('Spesifikasi &amp; Pilihan Produk', false);
        $response->assertDontSee('PORTOFOLIO RESMI');
        $response->assertDontSee('Standar Pengerjaan &amp; Administrasi', false);
    }

    public function test_portfolio_page_is_accessible(): void
    {
        $response = $this->get(route('portfolio'));

        $response->assertStatus(200);
        $response->assertSee('Portfolio Proyek');
    }

    public function test_portfolio_page_can_filter_by_service_slug(): void
    {
        $service = Service::where('slug', 'konveksi')->first();
        $this->assertNotNull($service);

        $response = $this->get(route('portfolio', ['kategori' => $service->slug]));

        $response->assertStatus(200);
        $response->assertSee($service->name);
    }

    public function test_portfolio_detail_page_is_accessible(): void
    {
        $portfolio = Portfolio::published()->first();
        $this->assertNotNull($portfolio);

        $response = $this->get(route('portfolio.detail', $portfolio->slug));

        $response->assertStatus(200);
        $response->assertSee($portfolio->title);
    }

    public function test_contact_page_redirects_to_home_contact_section(): void
    {
        $response = $this->get(route('contact'));

        $response->assertRedirect('/#kontak');
    }

    public function test_home_page_contains_contact_section(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('id="kontak"', false);
        $response->assertSee('Informasi &amp; Kontak Perusahaan', false);
        $response->assertSee('Konsultasi via WhatsApp');
    }

    public function test_service_detail_contains_whatsapp_cta(): void
    {
        $service = Service::where('is_active', true)->first();
        $this->assertNotNull($service);

        $response = $this->get(route('service.detail', $service->slug));

        $response->assertStatus(200);
        $response->assertSee('https://wa.me/6281220005260', false);
    }

    public function test_portfolio_detail_contains_whatsapp_cta(): void
    {
        $portfolio = Portfolio::published()->first();
        $this->assertNotNull($portfolio);

        $response = $this->get(route('portfolio.detail', $portfolio->slug));

        $response->assertStatus(200);
        $response->assertSee('https://wa.me/6281220005260', false);
    }

    public function test_all_pages_use_updated_phone_and_whatsapp_number(): void
    {
        $service = Service::first();
        $portfolio = Portfolio::published()->first();

        $urls = [
            route('home'),
            route('about'),
            route('services'),
            route('service.detail', $service->slug),
            route('portfolio'),
            route('portfolio.detail', $portfolio->slug),
        ];

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertSee('081220005260');
            $response->assertSee('https://wa.me/6281220005260', false);
            $response->assertDontSee('0812-2256-9863');
            $response->assertDontSee('081222569863');
            $response->assertDontSee('081320177118');
            $response->assertDontSee('0813-2017-7118');
        }
    }

    public function test_filament_admin_login_is_accessible(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
    }

    public function test_layanan_model_works_interchangeably_with_service(): void
    {
        $layanan = Layanan::where('slug', 'percetakan')->first();
        $this->assertNotNull($layanan);
        $this->assertSame('Percetakan & Produk Kreatif', $layanan->name);

        $service = Service::where('slug', 'percetakan')->first();
        $this->assertNotNull($service);
        $this->assertSame($layanan->id, $service->id);

        $portfolio = Portfolio::published()->where('service_id', $layanan->id)->first();
        if ($portfolio) {
            $this->assertSame($layanan->id, $portfolio->layanan->id);
            $this->assertSame($service->id, $portfolio->service->id);
        }
    }

    public function test_filament_admin_navigation_has_layanan_and_kontak_and_no_inquiries(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('Layanan');
        $response->assertSee('Kontak');
        $response->assertDontSee('Pesan Masuk');
        $response->assertDontSee('/admin/inquiries');
    }

    public function test_filament_layanan_and_kontak_routes_are_accessible(): void
    {
        $user = User::factory()->create();

        $responseLayanan = $this->actingAs($user)->get('/admin/layanan');
        $responseLayanan->assertStatus(200);

        $responseKontak = $this->actingAs($user)->get('/admin/kontak');
        $responseKontak->assertStatus(200);

        $responseInquiries = $this->actingAs($user)->get('/admin/inquiries');
        $responseInquiries->assertStatus(404);
    }

    public function test_filament_dashboard_displays_stats_widget_and_standardized_navigation(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Section Beranda');
        $response->assertSee('Layanan');
        $response->assertSee('Portofolio');
        $response->assertSee('Klien &amp; Mitra', false);
        $response->assertSee('Kontak');
        $response->assertSee('Layanan Aktif');
        $response->assertSee('Portofolio Publik');
        $response->assertSee('WhatsApp Layanan');
        $response->assertSee('081220005260');
    }

    public function test_all_filament_resource_index_routes_are_accessible(): void
    {
        $user = User::factory()->create();

        foreach ([
            '/admin/homepage-sections',
            '/admin/layanan',
            '/admin/portfolios',
            '/admin/partners',
            '/admin/kontak',
        ] as $route) {
            $response = $this->actingAs($user)->get($route);
            $response->assertStatus(200);
            $response->assertSee('Aksi');
            $response->assertSee('text-align: center !important;', false);
            $response->assertSee('fi-align-center', false);
        }

        $sectionsIndex = $this->actingAs($user)->get('/admin/homepage-sections');
        $sectionsIndex->assertDontSee('>Aktif<', false);
        $sectionsIndex->assertDontSee('>Urutan<', false);

        $layananIndex = $this->actingAs($user)->get('/admin/layanan');
        $layananIndex->assertSee('Status');
        $layananIndex->assertDontSee('>Unggulan<', false);

        $section = HomepageSection::firstOrFail();
        $sectionEdit = $this->actingAs($user)->get("/admin/homepage-sections/{$section->id}/edit");
        $sectionEdit->assertStatus(200);
        $sectionEdit->assertDontSee('Tampilkan Section');
        $sectionEdit->assertDontSee('Urutan Tampil');

        $portfoliosIndex = $this->actingAs($user)->get('/admin/portfolios');
        $portfoliosIndex->assertSee('Status');
        $portfoliosIndex->assertDontSee('>Beranda<', false);
        $portfoliosIndex->assertDontSee('>Urutan<', false);

        $partnersIndex = $this->actingAs($user)->get('/admin/partners');
        $partnersIndex->assertDontSee('>Urutan<', false);

        $portfolio = Portfolio::firstOrFail();
        $portfolioEdit = $this->actingAs($user)->get("/admin/portfolios/{$portfolio->id}/edit");
        $portfolioEdit->assertStatus(200);
        $portfolioEdit->assertSee('Aktif');
        $portfolioEdit->assertSee('Non Aktif');
        $portfolioEdit->assertDontSee('Tampilkan di Beranda');
        $portfolioEdit->assertDontSee('Urutan Tampil');
    }

    public function test_all_filament_resource_edit_pages_are_accessible_with_full_grid(): void
    {
        $user = User::factory()->create();

        $section = HomepageSection::firstOrFail();
        $layanan = Layanan::firstOrFail();
        $portfolio = Portfolio::firstOrFail();
        $partner = Partner::firstOrFail();
        $setting = SiteSetting::firstOrFail();

        foreach ([
            "/admin/homepage-sections/{$section->id}/edit",
            "/admin/layanan/{$layanan->id}/edit",
            "/admin/portfolios/{$portfolio->id}/edit",
            "/admin/partners/{$partner->id}/edit",
            "/admin/kontak/{$setting->id}/edit",
        ] as $editRoute) {
            $response = $this->actingAs($user)->get($editRoute);
            $response->assertStatus(200);
            $response->assertSee('--cols-lg: repeat(1, minmax(0, 1fr))', false);
            $response->assertSee('--cols-xl: repeat(3, minmax(0, 1fr))', false);
        }
    }

    public function test_homepage_and_service_detail_reflect_admin_changes(): void
    {
        $hero = HomepageSection::where('section_key', 'hero')->firstOrFail();
        $hero->update(['subtitle' => 'Tagline Baru Dari Admin Dashboard']);

        $serviceCta = HomepageSection::where('section_key', 'service_cta')->firstOrFail();
        $serviceCta->update(['title' => 'Judul Sidebar CTA Baru Dari Admin']);

        $layanan = Layanan::where('slug', 'pengadaan-barang-jasa-lainnya')->firstOrFail();
        $layanan->update([
            'short_description' => 'Ringkasan Kartu Baru Dari Admin',
            'description' => 'Deskripsi Detail Baru Dari Admin',
        ]);

        $homeResponse = $this->get(route('home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Tagline Baru Dari Admin Dashboard');
        $homeResponse->assertSee('Ringkasan Kartu Baru Dari Admin');
        $homeResponse->assertSee('Pengadaan Barang &amp; Jasa Lainnya', false);

        $detailResponse = $this->get(route('service.detail', $layanan->slug));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Deskripsi Detail Baru Dari Admin');
        $detailResponse->assertSee('Judul Sidebar CTA Baru Dari Admin');
    }
}
