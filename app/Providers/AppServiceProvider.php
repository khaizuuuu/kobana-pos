<?php

namespace App\Providers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once app_path('Helpers/helpers.php');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Deteksi HTTPS dari reverse proxy (Nginx Proxy Manager) atau env langsung
        $isHttps = (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
            || (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on')
            || str_contains((string) config('app.url'), 'https://');

        if ($isHttps) {
            URL::forceScheme('https');
            URL::forceRootUrl(config('app.url'));
        }

        Paginator::useBootstrapFive();
        Carbon::setLocale(config('app.locale', 'id'));

        Blade::directive('rupiah', function ($expression) {
            return "<?php echo format_rupiah($expression); ?>";
        });

        Blade::directive('tanggal', function ($expression) {
            return "<?php echo format_tanggal($expression); ?>";
        });

        // Gates
        Gate::define('admin', fn (User $user) => $user->isAdmin());
        Gate::define('manage-users', fn (User $user) => $user->isAdmin());
        Gate::define('manage-master', fn (User $user) => in_array($user->role, ['admin', 'owner']));
        Gate::define('manage-transactions', fn (User $user) => in_array($user->role, ['admin', 'kasir']));
        Gate::define('delete-transaction', fn (User $user) => $user->isAdmin());
        Gate::define('view-analytics', fn (User $user) => in_array($user->role, ['admin', 'owner']));
        Gate::define('run-fp-growth', fn (User $user) => in_array($user->role, ['admin', 'owner']));
        Gate::define('import-data', fn (User $user) => $user->isAdmin());
    }
}
