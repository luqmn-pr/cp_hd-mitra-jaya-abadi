<?php

namespace App\Providers\Filament;

use Filament\Actions\CreateAction;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Pages\Page;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function boot(): void
    {
        Page::stickyFormActions();

        CreateAction::configureUsing(static function (CreateAction $action): void {
            $action->label(static function () use ($action): string {
                $label = $action->getModelLabel();

                return filled($label) ? "Tambah {$label}" : 'Tambah';
            });
        });
    }

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('CV. HD Mitra Jaya Abadi')
            ->brandLogo(fn () => view('filament.admin.logo'))
            ->brandLogoHeight('2.125rem')
            ->favicon(asset('images/logo-icon.svg'))
            ->sidebarWidth('14.25rem')
            ->sidebarCollapsibleOnDesktop()
            ->navigationGroups([
                NavigationGroup::make('Konten Website')
                    ->collapsible(false),
                NavigationGroup::make('Pengaturan')
                    ->collapsible(false),
            ])
            ->maxContentWidth(Width::Full)
            ->colors([
                'primary' => Color::hex('#2B3990'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString(<<<'HTML'
                <style>
                    /* Global compact scale across all components */
                    .fi-header-heading {
                        font-size: 1.25rem !important;
                        line-height: 1.3 !important;
                    }
                    .fi-breadcrumbs-item-label {
                        font-size: 0.75rem !important;
                    }
                    .fi-page-header-main-ctn {
                        padding-block: 1rem !important;
                        row-gap: 0.75rem !important;
                    }
                    .fi-btn {
                        font-size: 0.78125rem !important;
                        padding-block: 0.375rem !important;
                        padding-inline: 0.75rem !important;
                    }
                    .fi-btn.fi-color-primary:not(.fi-outlined) {
                        --bg: #2B3990;
                        --hover-bg: #1E2870;
                        --dark-bg: #2B3990;
                        --dark-hover-bg: #1E2870;
                        --text: #ffffff;
                        --dark-text: #ffffff;
                        --hover-text: #ffffff;
                        --dark-hover-text: #ffffff;
                        background-color: #2B3990 !important;
                        color: #ffffff !important;
                    }
                    .fi-btn.fi-color-primary:not(.fi-outlined):hover {
                        background-color: #1E2870 !important;
                    }
                    .fi-badge {
                        font-size: 0.6875rem !important;
                        padding-block: 0.125rem !important;
                        padding-inline: 0.4375rem !important;
                    }
                    .fi-section-header {
                        padding: 0.75rem 1rem !important;
                    }
                    .fi-section-header-heading {
                        font-size: 0.9375rem !important;
                    }
                    .fi-section-header-description {
                        font-size: 0.75rem !important;
                    }
                    .fi-section-content {
                        padding: 0.875rem 1rem !important;
                    }
                    .fi-wi-stats-overview .fi-section-content {
                        padding: 0 !important;
                    }
                    .fi-wi-widget.fi-account-widget {
                        grid-column: 1 / -1 !important;
                    }
                    .fi-fo-field-label-content {
                        font-size: 0.78125rem !important;
                    }
                    .fi-input,
                    .fi-select-input,
                    .fi-select-input-btn {
                        font-size: 0.8125rem !important;
                    }
                    .fi-fo-field-wrp-helper-text {
                        font-size: 0.71875rem !important;
                    }

                    /* Proportional, clean sidebar matching reference structure + brand theme */
                    html:not(.dark) .fi-sidebar {
                        background-color: #ffffff !important;
                        border-inline-end: 1px solid #e2e8f0;
                    }
                    html.dark .fi-sidebar {
                        background-color: #18181b !important;
                        border-inline-end: 1px solid rgba(255, 255, 255, 0.08);
                    }
                    .fi-sidebar.fi-sidebar-open .fi-sidebar-nav {
                        padding: 1.125rem 0.875rem !important;
                        scrollbar-gutter: auto !important;
                    }
                    .fi-sidebar-nav-groups {
                        margin-inline: 0 !important;
                        gap: 1.125rem !important;
                    }
                    .fi-sidebar-group {
                        gap: 0.25rem !important;
                    }
                    .fi-sidebar-group-btn {
                        padding: 0.125rem 0.625rem !important;
                    }
                    .fi-sidebar-group-label {
                        font-size: 0.71875rem !important;
                        font-weight: 600 !important;
                        letter-spacing: 0.02em;
                        color: #64748b !important;
                    }
                    html.dark .fi-sidebar-group-label {
                        color: #94a3b8 !important;
                    }
                    .fi-sidebar-group-items {
                        gap: 0.25rem !important;
                    }
                    .fi-sidebar-item-btn {
                        padding: 0.5625rem 0.75rem !important;
                        gap: 0.625rem !important;
                        border-radius: 0.5rem !important;
                    }
                    .fi-sidebar-item-label {
                        font-size: 0.8125rem !important;
                    }
                    .fi-sidebar-item-icon {
                        width: 1.125rem !important;
                        height: 1.125rem !important;
                    }
                    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn {
                        background-color: #2B3990 !important;
                        box-shadow: 0 4px 10px -2px rgba(43, 57, 144, 0.25);
                    }
                    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-sidebar-item-label,
                    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-icon {
                        color: #ffffff !important;
                    }
                    html:not(.dark) .fi-sidebar-item:not(.fi-active) > .fi-sidebar-item-btn:hover {
                        background-color: #f1f5f9 !important;
                    }

                    /* Table alignment standard: all headers centered, non-text & action cells centered */
                    .fi-ta-header-cell {
                        text-align: center !important;
                        font-size: 0.75rem !important;
                        padding-block: 0.5625rem !important;
                        padding-inline: 0.5rem !important;
                    }
                    .fi-ta-header-cell .fi-ta-header-cell-sort-btn {
                        justify-content: center !important;
                    }
                    .fi-ta-cell .fi-ta-actions {
                        justify-content: center !important;
                    }
                    .fi-ta-header-toolbar {
                        padding: 0.5rem 0.75rem !important;
                    }
                    .fi-ta-pagination {
                        padding: 0.5rem 0.75rem !important;
                        font-size: 0.75rem !important;
                    }

                    /* Compact desktop table rows & thumbnails */
                    @media (min-width: 640px) {
                        .fi-ta-cell:not(.fi-ta-selection-cell) {
                            padding-inline: 0.5rem !important;
                        }
                        .fi-ta-text,
                        .fi-ta-icon,
                        .fi-ta-image {
                            padding-block: 0.6875rem !important;
                            padding-inline: 0.25rem !important;
                        }
                        .fi-ta-text-item-label {
                            font-size: 0.8125rem !important;
                            line-height: 1.35 !important;
                        }
                        .fi-ta-image img {
                            width: 2rem !important;
                            height: 2rem !important;
                        }
                    }

                    @media (min-width: 640px) and (max-width: 1279px) {
                        .fi-main:has(.fi-ta) {
                            padding-inline: 0.875rem !important;
                        }
                        .fi-ta-header-cell,
                        .fi-ta-cell:not(.fi-ta-selection-cell) {
                            padding-inline: 0.25rem !important;
                        }
                        .fi-ta-cell:has(.fi-badge) .fi-badge {
                            max-width: 7.75rem;
                        }
                        .fi-ta-cell:has(.fi-badge) .fi-badge,
                        .fi-ta-cell:has(.fi-badge) .fi-badge * {
                            white-space: normal !important;
                            text-align: center;
                            line-height: 1.2 !important;
                        }
                    }

                    @media (min-width: 640px) {
                        .fi-ta-header-cell:last-child,
                        .fi-ta-cell:last-child:not(.fi-ta-selection-cell) {
                            padding-inline-end: 1.25rem !important;
                        }
                    }

                    /* Native select double-arrow / stray chevron fix */
                    select.fi-select-input {
                        -webkit-appearance: none !important;
                        -moz-appearance: none !important;
                        appearance: none !important;
                        min-height: 2rem;
                        line-height: 1.35rem;
                    }
                    select.fi-select-input::-ms-expand {
                        display: none;
                    }
                    @supports selector(::picker-icon) {
                        select.fi-select-input::picker-icon {
                            display: none !important;
                        }
                    }

                    /* FilePond non-circle dropzone compact height without clipping */
                    .fi-fo-file-upload .filepond--root:not([data-style-panel-layout='compact circle']) {
                        min-height: 4.5rem !important;
                    }
                    .fi-fo-file-upload .filepond--root:not([data-style-panel-layout='compact circle']) .filepond--drop-label:not([style*='visibility: hidden']) {
                        min-height: 4.5rem !important;
                        padding: 0.625rem 0.875rem !important;
                        font-size: 0.75rem !important;
                        line-height: 1.4 !important;
                    }

                    /* Compact Dashboard Stat Cards + overflow protection */
                    .fi-wi-stats-overview-stat {
                        overflow: hidden;
                        padding: 0.875rem 1rem !important;
                    }
                    .fi-wi-stats-overview-stat-content {
                        min-width: 0;
                        gap: 0.25rem !important;
                    }
                    .fi-wi-stats-overview-stat-label {
                        font-size: 0.75rem !important;
                    }
                    .fi-wi-stats-overview-stat-value {
                        font-size: clamp(1.125rem, 1.3vw + 0.3rem, 1.5rem) !important;
                        line-height: 1.25 !important;
                        overflow-wrap: anywhere;
                        word-break: break-word;
                    }
                    .fi-wi-stats-overview-stat-description {
                        font-size: 0.71875rem !important;
                    }

                    /* Sticky form actions layering */
                    .fi-sc-actions.fi-sticky .fi-ac {
                        z-index: 25;
                    }

                    /* Proportional desktop/tablet/mobile content gutters */
                    @media (max-width: 1023px) {
                        .fi-main {
                            padding-inline: 1rem !important;
                        }
                        .fi-sidebar.fi-sidebar-open {
                            width: 16rem !important;
                        }
                    }

                    @media (min-width: 1024px) {
                        .fi-header-heading {
                            font-size: 1.375rem !important;
                        }
                        .fi-main {
                            padding-inline: 1.5rem;
                        }
                    }

                    /* Mobile: compact 1 rectangular card per table row + ergonomic tap targets */
                    @media (max-width: 639px) {
                        .fi-ta-table-stacked-on-mobile > tbody {
                            display: flex !important;
                            flex-direction: column !important;
                            gap: 0.75rem !important;
                            padding: 0.625rem !important;
                            border-top: 0 !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr {
                            display: flex !important;
                            flex-wrap: wrap !important;
                            align-items: center !important;
                            gap: 0.5625rem 0.625rem !important;
                            padding: 0.9375rem 0.875rem !important;
                            border: 1px solid rgba(148, 163, 184, 0.22) !important;
                            border-radius: 0.75rem !important;
                            background: rgba(148, 163, 184, 0.04) !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr:has(.fi-ta-selection-cell) {
                            padding-inline-end: 2.75rem !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-selection-cell {
                            top: 50% !important;
                            transform: translateY(-50%) !important;
                            inset-inline-end: 0.875rem !important;
                            width: auto !important;
                            padding: 0 !important;
                            display: flex !important;
                            align-items: center !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-selection-cell .fi-ta-record-checkbox {
                            width: 1rem !important;
                            height: 1rem !important;
                            flex-shrink: 0 !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell:not(.fi-ta-selection-cell) {
                            width: auto !important;
                            padding: 0 !important;
                            text-align: start !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell:has(.fi-ta-image):not(:has(img)) {
                            display: none !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell:has(.fi-ta-image) {
                            flex: 0 0 auto !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell:has(.fi-ta-image) .fi-ta-cell-label,
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell:has(.fi-ta-actions) .fi-ta-cell-label,
                        .fi-ta-table-stacked-on-mobile > tbody > tr > :is(.fi-ta-cell-title, .fi-ta-cell-name, .fi-ta-cell-company-name, .fi-ta-cell-section-key) .fi-ta-cell-label {
                            display: none !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell:has(.fi-ta-image) .fi-ta-image {
                            padding: 0 !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell:has(.fi-ta-image) img {
                            width: 2.5rem !important;
                            height: 2.5rem !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > :is(.fi-ta-cell-title, .fi-ta-cell-name, .fi-ta-cell-company-name) {
                            flex: 1 1 100% !important;
                            min-width: 0 !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr:has(.fi-ta-image img) > :is(.fi-ta-cell-title, .fi-ta-cell-name, .fi-ta-cell-company-name) {
                            flex: 1 1 calc(100% - 3.25rem) !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > :is(.fi-ta-cell-title, .fi-ta-cell-name, .fi-ta-cell-company-name) .fi-ta-text-item-label {
                            font-size: 0.8125rem !important;
                            line-height: 1.4 !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell:not(.fi-ta-selection-cell):not(:has(.fi-ta-image)):not(:has(.fi-ta-actions)):not(.fi-ta-cell-title):not(.fi-ta-cell-name):not(.fi-ta-cell-company-name) {
                            display: inline-flex !important;
                            align-items: center !important;
                            gap: 0.3125rem !important;
                            max-width: 100% !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell:has(.fi-badge) .fi-ta-cell-label,
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell:has(.fi-ta-icon) .fi-ta-cell-label {
                            display: none !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell > .fi-ta-cell-label {
                            padding: 0 !important;
                            font-size: 0.6875rem !important;
                            line-height: 1.35 !important;
                            opacity: 0.72;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell > .fi-ta-cell-label::after {
                            content: ':';
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell > .fi-ta-cell-content {
                            font-size: 0.75rem !important;
                            line-height: 1.4 !important;
                            min-width: 0 !important;
                            overflow-wrap: anywhere !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell .fi-ta-text,
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell .fi-ta-icon {
                            padding: 0 !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell .fi-ta-text-item-label {
                            font-size: 0.75rem !important;
                            line-height: 1.4 !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell:has(.fi-ta-actions) {
                            margin-inline-start: auto !important;
                            padding: 0 !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell:has(.fi-ta-actions) > .fi-ta-actions {
                            width: auto !important;
                            justify-content: flex-end !important;
                        }
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell:has(.fi-ta-actions) .fi-link,
                        .fi-ta-table-stacked-on-mobile > tbody > tr > .fi-ta-cell:has(.fi-ta-actions) .fi-btn {
                            font-size: 0.75rem !important;
                            padding: 0.375rem 0.625rem !important;
                            min-height: 2rem !important;
                        }
                        .fi-sidebar-item-btn {
                            min-height: 2.375rem !important;
                        }
                        .fi-btn {
                            min-height: 2.25rem;
                        }
                    }
                </style>
                HTML),
            );
    }
}
