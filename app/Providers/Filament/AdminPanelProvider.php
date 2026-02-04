<?php

namespace App\Providers\Filament;

use App\Models\Sekolah;
use App\Filament\Pages\Tenancy\RegisterSekolah;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Navigation\NavigationGroup;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Storage;
use Filament\Support\Facades\FilamentView;
use Illuminate\Support\HtmlString;
use Filament\Navigation\MenuItem;
use Illuminate\Support\Facades\Auth;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->spa()
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->registration() 
            ->emailVerification()
            // Konfigurasi Multi-Tenancy
            ->tenant(Sekolah::class, slugAttribute: 'slug', ownershipRelationship: 'sekolah')
            ->tenantRegistration(RegisterSekolah::class)
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                // Widgets\FilamentInfoWidget::class,
                \App\Filament\Widgets\PendaftaranWidget::class,
            ])
            // 1. Mengganti teks "Laravel" (brand name)
            ->brandName('Sistem PPDB')
            // 2. Menampilkan Logo Sekolah secara dinamis
            ->brandLogo(function () {
                // Mengambil data sekolah (tenant) yang sedang aktif
                $sekolah = Filament::getTenant();

                // Jika sekolah ditemukan dan memiliki file logo
                if ($sekolah && $sekolah->logo) {
                    return asset('storage/' . $sekolah->logo);
                }

                // Jika tidak ada logo, tampilkan null (akan kembali ke teks brandName)
                return null;
            })
            
            // 3. Mengatur tinggi logo agar proporsional di sidebar
            ->brandLogoHeight('2.5rem') 
            // Tambahkan Hook ini untuk mempercantik logo
            ->renderHook(
                'panels::head.end',
                fn () => new HtmlString("
                    <style>
                        /* Target ke gambar logo di sidebar */
                        .fi-logo img, .fi-sidebar-header img {
                            border-radius: 0.5rem; /* Membuat sudut membulat (rounded-lg) */
                            object-fit: cover;
                            box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1); /* Tipis-tipis agar elegan */
                        }
                    </style>
                ")
            )
            
            // 4. (Opsional) Mengganti favicon di tab browser dengan logo sekolah
            ->favicon(function () {
                $sekolah = Filament::getTenant();
                return $sekolah && $sekolah->logo ? asset('storage/' . $sekolah->logo) : null;
            })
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
            ->plugins([
                FilamentShieldPlugin::make(),
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Pendaftaran')
                    ->collapsed(),
                NavigationGroup::make()
                    ->label('Filament Shield')
                    ->collapsed(),
                NavigationGroup::make()
                    ->label('Konfigurasi')
                    ->collapsed(),
            ])
            ->profile() // Mengaktifkan halaman profil standar Filament
            ->userMenuItems([
                'profile' => MenuItem::make()
                    // Mengambil nama user yang sedang login secara dinamis
                    ->label(fn () => Auth::user()->name) 
                    ->icon('heroicon-o-user-circle')
                    ->url(fn (): string => url('/admin/profile')), // Arahkan ke halaman profil
            ])
            ->maxContentWidth('full')
            ;
    }
}