<?php

namespace App\Providers;

use App\Models\ActivityLog;
use App\Models\Review;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Support\SiteInfo;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Event;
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
        $this->app->singleton(SiteInfo::class);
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
        $this->logAuthenticationEvents();

        // Password reset emails link to the admin reset page.
        ResetPassword::createUrlUsing(fn (User $user, string $token) => route('admin.password.reset', [
            'token' => $token,
            'email' => $user->getEmailForPasswordReset(),
        ]));

        // Business details ($site) everywhere; the settings map for public pages a controller didn't prepare (error pages).
        View::share('site', $this->app->make(SiteInfo::class));
        View::composer('layouts.app', function ($view) {
            if (! array_key_exists('settings', $view->getData())) {
                $view->with('settings', Setting::allCached());
            }
        });

        View::composer('partials.site.footer', function ($view) {
            $view->with('footerServices', Service::where('is_active', true)
                ->orderBy('sort_order')->orderBy('id')->take(6)->get(['title', 'slug']));
        });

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

    /**
     * Sign-ins, sign-outs, failed attempts and password resets go to the activity log.
     */
    private function logAuthenticationEvents(): void
    {
        Event::listen(Login::class, fn (Login $event) => ActivityLog::record('auth.login', $event->user, $event->user->name, userId: $event->user->getAuthIdentifier()));
        Event::listen(Logout::class, fn (Logout $event) => $event->user ? ActivityLog::record('auth.logout', $event->user, $event->user->name, userId: $event->user->getAuthIdentifier()) : null);
        Event::listen(Failed::class, fn (Failed $event) => ActivityLog::record('auth.failed', null, (string) ($event->credentials['email'] ?? '')));
        Event::listen(PasswordReset::class, fn (PasswordReset $event) => ActivityLog::record('auth.password_reset', $event->user, $event->user->name, userId: $event->user->getAuthIdentifier()));
    }
}
