<?php

namespace Tests\Feature;

use App\Filament\Widgets\DashboardStatsOverview;
use App\Models\HomepageSection;
use App\Models\Layanan;
use App\Models\Partner;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Support\Enums\Width;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelLayoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
    }

    public function test_public_disk_url_defaults_to_relative_storage_path(): void
    {
        $this->assertSame('/storage', config('filesystems.disks.public.url'));
    }

    public function test_admin_panel_provider_layout_and_hooks_are_configured(): void
    {
        $panel = Filament::getPanel('admin');

        $this->assertSame('14.25rem', $panel->getSidebarWidth());
        $this->assertTrue($panel->isSidebarCollapsibleOnDesktop());
        $this->assertSame(Width::Full, $panel->getMaxContentWidth());
        $this->assertTrue(Page::$formActionsAreSticky);
    }

    public function test_dashboard_stats_overview_uses_responsive_column_breakpoints(): void
    {
        $widget = new DashboardStatsOverview;
        $columns = $widget->getSectionContentComponent()->getColumns();

        $this->assertSame(1, $columns['default'] ?? null);
        $this->assertSame(2, $columns['@md'] ?? null);
        $this->assertSame(4, $columns['@5xl'] ?? null);
    }

    public function test_admin_dashboard_and_resource_pages_render_responsive_layout_fixes(): void
    {
        $user = User::factory()->create();

        $dashboard = $this->actingAs($user)->get('/admin');
        $dashboard->assertStatus(200);
        $dashboard->assertSee('Konten Website');
        $dashboard->assertSee('Pengaturan');
        $dashboard->assertSee('.fi-btn.fi-color-primary:not(.fi-outlined)', false);
        $dashboard->assertSee('select.fi-select-input', false);
        $dashboard->assertSee('filepond--drop-label', false);
        $dashboard->assertSee('fi-wi-stats-overview-stat-value', false);
        $dashboard->assertSee('.fi-wi-stats-overview .fi-section-content', false);
        $dashboard->assertSee('.fi-wi-widget.fi-account-widget', false);
        $dashboard->assertSee('.fi-main:has(.fi-ta)', false);
        $dashboard->assertSee('flex: 1 1 calc(100% - 3.25rem) !important;', false);
        $dashboard->assertSee('fi-sc-actions.fi-sticky', false);
        $dashboard->assertSee('text-overflow: ellipsis', false);

        foreach ([
            '/admin/homepage-sections',
            '/admin/layanan',
            '/admin/portfolios',
            '/admin/partners',
            '/admin/kontak',
        ] as $indexRoute) {
            $response = $this->actingAs($user)->get($indexRoute);
            $response->assertStatus(200);
            $response->assertSee('fi-ta-table-stacked', false);
            $response->assertSee('text-align: center !important;', false);
            $response->assertSee('fi-align-center', false);
        }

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
            $response->assertSee('fi-sticky', false);
        }

        $portfolioEdit = $this->actingAs($user)->get("/admin/portfolios/{$portfolio->id}/edit");
        $portfolioEdit->assertSee('SEO (Opsional)');
    }

    public function test_admin_table_create_buttons_use_tambah_label(): void
    {
        $user = User::factory()->create();

        foreach ([
            '/admin/homepage-sections' => 'Section Beranda',
            '/admin/layanan' => 'Layanan',
            '/admin/portfolios' => 'Portofolio',
            '/admin/partners' => 'Klien & Mitra',
        ] as $route => $tableName) {
            $response = $this->actingAs($user)->get($route);
            $response->assertStatus(200);
            $response->assertSee("Tambah {$tableName}");
            $response->assertDontSee("Buat {$tableName}");
        }

        SiteSetting::query()->delete();

        $kontakResponse = $this->actingAs($user)->get('/admin/kontak');
        $kontakResponse->assertStatus(200);
        $kontakResponse->assertSee('Tambah Kontak');
        $kontakResponse->assertDontSee('Buat Kontak');
    }

    public function test_admin_status_labels_are_consistent_across_tables_and_forms(): void
    {
        $user = User::factory()->create();

        foreach (['/admin/layanan', '/admin/portfolios', '/admin/partners'] as $tableRoute) {
            $response = $this->actingAs($user)->get($tableRoute);
            $response->assertStatus(200);
            $response->assertSee('Status');
        }

        $layanan = Layanan::firstOrFail();
        $partner = Partner::firstOrFail();

        foreach ([
            "/admin/layanan/{$layanan->id}/edit",
            "/admin/partners/{$partner->id}/edit",
        ] as $editRoute) {
            $response = $this->actingAs($user)->get($editRoute);
            $response->assertStatus(200);
            $response->assertSee('Status');
            $response->assertDontSee('Status Aktif');
        }
    }
}
