<?php

namespace App\Providers;

use App\Models\Surat;
use App\Models\Surat_KeteranganDomisili;
use App\Models\Surat_KeteranganUsaha;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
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
        Paginator::useBootstrapFive();

        if ($this->app->environment('production')) {
            URL::forceScheme('https');

            $appUrl = config('app.url');

            if (is_string($appUrl) && str_starts_with($appUrl, 'https://')) {
                URL::forceRootUrl($appUrl);
            }
        }

        View::composer(['adminlte.partial.navbar', 'adminlte.partial.sidebar'], function ($view) {
            $data = $view->getData();
            $isAdmin = auth()->check() && method_exists(auth()->user(), 'isAdmin') && auth()->user()->isAdmin();

            if (! $isAdmin) {
                $view->with([
                    'surat_ktm' => $data['surat_ktm'] ?? 0,
                    'surat_ku' => $data['surat_ku'] ?? 0,
                    'surat_domisili' => $data['surat_domisili'] ?? 0,
                    'notifications' => $data['notifications'] ?? collect(),
                ]);
                return;
            }

            if (! array_key_exists('surat_ktm', $data)) {
                $view->with('surat_ktm', Surat::where('is_read', false)->count());
            }

            if (! array_key_exists('surat_ku', $data)) {
                $view->with('surat_ku', Surat_KeteranganUsaha::where('is_read', false)->count());
            }

            if (! array_key_exists('surat_domisili', $data)) {
                $view->with('surat_domisili', Surat_KeteranganDomisili::where('is_read', false)->count());
            }

            if (! array_key_exists('notifications', $data)) {
                $notifications = collect()
                    ->concat(Surat::where('is_read', false)->latest()->limit(5)->get())
                    ->concat(Surat_KeteranganUsaha::where('is_read', false)->latest()->limit(5)->get())
                    ->concat(Surat_KeteranganDomisili::where('is_read', false)->latest()->limit(5)->get())
                    ->sortByDesc('created_at')
                    ->take(10)
                    ->values();

                $view->with('notifications', $notifications);
            }
        });
    }
}
