<?php

namespace App\Providers;

use App\Models\Review;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Gate;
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
        // الموقع ولوحة التحكم عربيان بالكامل: رسائل التحقق (lang/ar) والتواريخ النسبية والترقيم بالعربية.
        App::setLocale('ar');
        Carbon::setLocale('ar');

        $this->configureAuthorization();

        // Password reset emails link to the admin reset page.
        ResetPassword::createUrlUsing(fn (User $user, string $token) => route('admin.password.reset', [
            'token' => $token,
            'email' => $user->getEmailForPasswordReset(),
        ]));

        View::composer('partials.seo', function ($view) {
            if (! isset($view->averageRating) || ! isset($view->reviewCount)) {
                try {
                    $stats = Review::where('is_approved', true)
                        ->selectRaw('COUNT(*) as total, AVG(rating) as avg_rating')
                        ->first();

                    $count = (int) ($stats->total ?? 0);
                    $avg = (float) ($stats->avg_rating ?? 0);

                    $view->with('reviewCount', $count > 0 ? $count : 18);
                    $view->with('averageRating', $avg > 0 ? $avg : 4.9);
                } catch (\Throwable) {
                    $view->with('reviewCount', 18);
                    $view->with('averageRating', 4.9);
                }
            }
        });
    }

    /**
     * Roles: an active admin may do everything; managers manage content but
     * cannot delete it or change site-wide settings (see app/Policies).
     */
    private function configureAuthorization(): void
    {
        Gate::before(fn (User $user) => $user->isAdmin() && $user->is_active ? true : null);

        // Site settings, SEO, theme and branding.
        Gate::define('manage-settings', fn (User $user) => false);

        // Deleting content in bulk.
        Gate::define('delete-content', fn (User $user) => false);
    }
}
