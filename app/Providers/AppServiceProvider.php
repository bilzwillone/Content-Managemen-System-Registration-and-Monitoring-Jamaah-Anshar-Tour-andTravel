<?php

namespace App\Providers;

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer([
            'partials.public-navbar',
            'welcome',
            'packages.index',
            'packages.show',
            'pages.show',
        ], function ($view) {

            $navbarPages = Page::query()
                ->where('is_published', true)
                ->where('show_in_navbar', true)
                ->orderBy('nav_order')
                ->orderBy('id')
                ->get();

            // Nomor WhatsApp navbar mengikuti Section Kontak pada halaman /kontak.
            $contactSection = PageSection::query()
                ->where('section_type', 'contact')
                ->where('status', 'published')
                ->where('is_visible', true)
                ->whereHas('page', function ($query) {
                    $query->where('slug', 'kontak')
                        ->where('is_published', true);
                })
                ->orderBy('sort_order')
                ->first();

            $navbarWhatsapp = preg_replace(
                '/\D+/',
                '',
                (string) data_get($contactSection?->content, 'contact.whatsapp', '')
            );

            $view->with([
                'navbarPages' => $navbarPages,
                'navbarWhatsapp' => $navbarWhatsapp,
            ]);

        });
    }
}
