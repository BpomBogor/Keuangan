<?php

namespace App\Providers\Filament;

use App\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Pages\Auth\Login;
use Filament\Pages\Auth\EditProfile;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Widgets;
use Filament\Pages\Dashboard;
use App\Filament\Resources\Master\JabatanResource;
use App\Filament\Resources\Master\KertaskerjaResource;
use App\Filament\Resources\Master\PegawaiResource;
use App\Filament\Resources\Master\PegawaiEksternalResource;
use App\Filament\Resources\Master\PoksiResource;
use App\Filament\Resources\Master\PpkResource;
use App\Filament\Resources\Master\PjbKeuanganResource;
use App\Filament\Resources\Master\PenandatanganResource;
use App\Filament\Resources\Master\PenanggungjawabResource;
use App\Filament\Resources\Master\RealisasiResource;
use App\Filament\Resources\Master\UserResource;
use Filament\Navigation\NavigationBuilder;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Althinect\FilamentSpatieRolesPermissions\FilamentSpatieRolesPermissionsPlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('admin')
            ->path('admin')
            ->topNavigation()
            ->profile(EditProfile::class)
            ->sidebarCollapsibleOnDesktop(true)
            ->plugin(FilamentSpatieRolesPermissionsPlugin::make())
            ->favicon(asset('img/favicon.ico'))
            ->colors([
                'danger' => Color::Rose,
                'gray' => Color::Gray,
                'info' => Color::Blue,
                'primary' => color::Indigo,
                'success' => Color::Emerald,
                'warning' => Color::Orange,
            ])
            ->login(Login::class)
            ->navigation(function (NavigationBuilder $builder): NavigationBuilder {
            return $builder->groups([
                NavigationGroup::make()
                    ->items([
                        NavigationItem::make('Dashboard')
                            ->icon('heroicon-o-home')
                            ->isActiveWhen(fn (): bool => request()->routeIs('filament.admin.pages.dashboard'))
                            ->url(fn (): string => Dashboard::getUrl()),
                    ]),
                NavigationGroup::make('Master')
                    ->items([
                        ...PegawaiResource::getNavigationItems(),
                        ...PegawaiEksternalResource::getNavigationItems(),
                        ...PoksiResource::getNavigationItems(),
                        ...JabatanResource::getNavigationItems(),
                    ]),
                NavigationGroup::make('Aplikasi')
                    ->items([
                        ...KertasKerjaResource::getNavigationItems(),
                        ...PenandatanganResource::getNavigationItems(),
                        ...PjbKeuanganResource::getNavigationItems(),
                        // ...PpkResource::getNavigationItems(),
                        ...PenanggungjawabResource::getNavigationItems(),
                    ]),
                NavigationGroup::make('Realisasi')
                    ->items([
                        ...RealisasiResource::getNavigationItems(),
                    ]),
                NavigationGroup::make('Roles & Permission')
                    ->items([
                        ...UserResource::getNavigationItems(),
                        NavigationItem::make('Roles')
                            ->icon('heroicon-o-key')
                            ->isActiveWhen(fn (): bool => request()->routeIs([
                                'filament.admin.resources.roles.index',
                                'filament.admin.resources.roles.create',
                                'filament.admin.resources.roles.view',
                                'filament.admin.resources.roles.edit',
                            ]))
                            ->url(fn (): string => '/simangga/admin/roles'),
                        NavigationItem::make('Permission')
                            ->icon('heroicon-o-lock-open')
                            ->isActiveWhen(fn (): bool => request()->routeIs([
                                'filament.admin.resources.permissions.index',
                                'filament.admin.resources.permissions.create',
                                'filament.admin.resources.permissions.view',
                                'filament.admin.resources.permissions.edit',
                            ]))
                            ->url(fn (): string => '/simangga/admin/permissions'),
                    ]),
            ]);
        })
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            // ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
            ])
            ->navigationGroups([
                'Master',
                'Roles',
                'App',
            ])
            ->databaseNotifications()
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->renderHook(
                'panels::body.end',
                fn () => view('components.footer'),
            );
    }
}
