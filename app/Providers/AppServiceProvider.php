<?php

namespace App\Providers;

use App\Enums\UserRole;
use App\Models\CatalogSetting;
use App\Models\ContactMessage;
use App\Models\FooterSetting;
use App\Models\NavigationLink;
use App\Models\SiteSetting;
use App\Models\ThemeSetting;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        RateLimiter::for('contact', function (Request $request) {
            return [
                Limit::perHour(5)->by($request->ip()),
                Limit::perDay(20)->by($request->ip()),
            ];
        });

        Gate::define('manage-content', fn (User $user) => in_array($user->role, [UserRole::SuperAdmin, UserRole::Editor], true));
        Gate::define('manage-media', fn (User $user) => in_array($user->role, [UserRole::SuperAdmin, UserRole::Editor], true));
        Gate::define('manage-navigation', fn (User $user) => in_array($user->role, [UserRole::SuperAdmin, UserRole::Editor], true));
        Gate::define('manage-messages', fn (User $user) => in_array($user->role, [UserRole::SuperAdmin, UserRole::Sales], true));
        Gate::define('manage-settings', fn (User $user) => $user->role === UserRole::SuperAdmin);
        Gate::define('manage-users', fn (User $user) => $user->role === UserRole::SuperAdmin);
        Gate::define('view-audit', fn (User $user) => in_array($user->role, [UserRole::SuperAdmin, UserRole::Editor], true));

        View::composer('layouts.site', function ($view) {
            $theme = ThemeSetting::current();

            $view->with([
                'settings' => SiteSetting::current()->load('media'),
                'themeCss' => $theme->css(),
                'themeMetaColor' => $theme->metaColor(),
                'headerLinks' => NavigationLink::query()->where('location', 'header')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
                'footerLinks' => NavigationLink::query()->where('location', 'footer')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
                'footer' => FooterSetting::current(),
                'siteCatalog' => CatalogSetting::current(),
            ]);
        });

        View::composer(['errors.403', 'errors.404', 'errors.419', 'errors.429', 'errors.500'], fn ($view) => $view->with('headerStartsScrolled', true));

        View::composer('layouts.admin', function ($view) {
            if (! auth()->check()) {
                return;
            }

            $unread = ContactMessage::query()->unread()->count();
            $latestUnread = ContactMessage::query()->unread()->latest()->limit(5)->get();

            $view->with([
                'settings' => SiteSetting::current(),
                'adminUnreadCount' => $unread,
                'adminLatestUnread' => $latestUnread,
            ]);
        });
    }
}
