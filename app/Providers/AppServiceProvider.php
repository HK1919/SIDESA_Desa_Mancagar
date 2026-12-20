<?php

namespace App\Providers;

use App\Models\Surat;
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

            if (! array_key_exists('surat_ktm', $data) || ! array_key_exists('surat_ku', $data) || ! array_key_exists('surat_domisili', $data)) {
                $counts = Surat::unreadCounts();
                if (! array_key_exists('surat_ktm', $data)) {
                    $view->with('surat_ktm', $counts['surat_ktm']);
                }
                if (! array_key_exists('surat_ku', $data)) {
                    $view->with('surat_ku', $counts['surat_ku']);
                }
                if (! array_key_exists('surat_domisili', $data)) {
                    $view->with('surat_domisili', $counts['surat_domisili']);
                }
            }

            if (! array_key_exists('notifications', $data)) {
                $notifications = Surat::where('is_read', false)
                    ->latest()
                    ->limit(10)
                    ->get();

                $view->with('notifications', $notifications);
            }
        });
    }
}
