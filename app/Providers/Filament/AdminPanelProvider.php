<?php

namespace App\Providers\Filament;

use App\Filament\Pages\StatsDashborad;
use App\Filament\Pages\ActivitesDashboard;
use App\Filament\Pages\AlerteDashboard;
use App\Filament\Pages\RepartitionDashboard;
use App\Filament\Pages\Tenancy\EditExploitationProfile;
use App\Filament\Pages\Tenancy\RegisterExploitation;
use App\Filament\Widgets\ActionsRapidesWidget;
use App\Filament\Widgets\ActivitesRecentesWidget;
use App\Filament\Widgets\AlertesRecentesWidget;
use App\Filament\Widgets\AlertesStatsWidget;
use App\Filament\Widgets\EvolutionEffectifWidget;
use App\Filament\Widgets\PlanningNaissancesWidget;
use App\Filament\Widgets\RepartitionEspeceWidget;
use App\Filament\Widgets\RepartitionLotWidget;
use App\Filament\Widgets\StatsAlimentationWidget;
use App\Filament\Widgets\StatsEffectifWidget;
use App\Filament\Widgets\StatsSanteWidget;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use App\Filament\Pages\Tenancy\EditTenantProfile;
use App\Filament\Pages\Tenancy\RegisterTenant;
use App\Http\Middleware\SyncCurrentExploitation;
use App\Models\Exploitation;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('app')
            ->path('app')
            ->spa()
            ->login()
            ->registration(\App\Filament\Pages\Auth\Register::class)
            ->colors([
                'primary' => Color::Amber,
            ])
            ->maxContentWidth(Width::Full)
            ->viteTheme('resources/css/filament/app/theme.css')
            // ->favicon(asset('favicon.svg'))
            ->brandLogo(asset('logo.png'))
            ->brandName('FarmManager')
            // ->darkModeBrandLogo(asset('favicon.svg'))
            ->brandLogoHeight('5.5rem')
            // ->favicon(asset('favicon.svg'))
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                    // Dashboard::class,
                    // StatsDashborad::class,
                ActivitesDashboard::class,
                AlerteDashboard::class,
                RepartitionDashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            // ->renderHook(
            //     PanelsRenderHook::TOPBAR_LOGO_AFTER,
            //     fn() => view('exploitation_name')
            // )
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
                StatsEffectifWidget::class,
                StatsSanteWidget::class,
                StatsAlimentationWidget::class,
                RepartitionEspeceWidget::class,
                RepartitionLotWidget::class,
                PlanningNaissancesWidget::class,
                AlertesStatsWidget::class,
                EvolutionEffectifWidget::class,
                ActionsRapidesWidget::class,
                ActivitesRecentesWidget::class,
                AlertesRecentesWidget::class,
            ])
            ->navigationGroups(
                [
                    'Tableaux de bord',
                    'Gestion Animale',
                    'Santé',
                    'Alimentation',
                    'Configuration',
                    'Transverse',
                ]
            )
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
                \Filament\Http\Middleware\Authenticate::class,
            ])
            ->tenantMiddleware([
                // SyncCurrentExploitation::class,
            ])
        ;
    }
}
