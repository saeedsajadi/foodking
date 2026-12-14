<?php

use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\CatalogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\Admin\HeroController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\InquiryNoteController;
use App\Http\Controllers\Admin\JourneyController;
use App\Http\Controllers\Admin\JourneyStepController;
use App\Http\Controllers\Admin\MarqueeController;
use App\Http\Controllers\Admin\MarqueeItemController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\NavigationLinkController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StoryController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Admin\TradeTermController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WholesaleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->middleware('throttle:10,1');
});

Route::post('logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
});

Route::middleware(['auth', 'active', 'password.changed'])->group(function () {
    Route::middleware('can:manage-content')->group(function () {
        Route::get('hero', [HeroController::class, 'edit'])->name('hero.edit');
        Route::put('hero', [HeroController::class, 'update'])->name('hero.update');
        Route::get('hero/slides/create', [HeroSlideController::class, 'create'])->name('hero.slides.create');
        Route::post('hero/slides', [HeroSlideController::class, 'store'])->name('hero.slides.store');
        Route::get('hero/slides/{slide}/edit', [HeroSlideController::class, 'edit'])->name('hero.slides.edit');
        Route::put('hero/slides/{slide}', [HeroSlideController::class, 'update'])->name('hero.slides.update');
        Route::delete('hero/slides/{slide}', [HeroSlideController::class, 'destroy'])->name('hero.slides.destroy');
        Route::post('hero/slides/{slide}/move/{direction}', [HeroSlideController::class, 'move'])->name('hero.slides.move');

        Route::get('marquee', [MarqueeController::class, 'edit'])->name('marquee.edit');
        Route::put('marquee', [MarqueeController::class, 'update'])->name('marquee.update');
        Route::get('marquee/items/create', [MarqueeItemController::class, 'create'])->name('marquee.items.create');
        Route::post('marquee/items', [MarqueeItemController::class, 'store'])->name('marquee.items.store');
        Route::get('marquee/items/{item}/edit', [MarqueeItemController::class, 'edit'])->name('marquee.items.edit');
        Route::put('marquee/items/{item}', [MarqueeItemController::class, 'update'])->name('marquee.items.update');
        Route::delete('marquee/items/{item}', [MarqueeItemController::class, 'destroy'])->name('marquee.items.destroy');
        Route::post('marquee/items/{item}/move/{direction}', [MarqueeItemController::class, 'move'])->name('marquee.items.move');

        Route::get('story', [StoryController::class, 'edit'])->name('story.edit');
        Route::put('story', [StoryController::class, 'update'])->name('story.update');

        Route::get('journey', [JourneyController::class, 'edit'])->name('journey.edit');
        Route::put('journey', [JourneyController::class, 'update'])->name('journey.update');
        Route::get('journey/steps/create', [JourneyStepController::class, 'create'])->name('journey.steps.create');
        Route::post('journey/steps', [JourneyStepController::class, 'store'])->name('journey.steps.store');
        Route::get('journey/steps/{step}/edit', [JourneyStepController::class, 'edit'])->name('journey.steps.edit');
        Route::put('journey/steps/{step}', [JourneyStepController::class, 'update'])->name('journey.steps.update');
        Route::delete('journey/steps/{step}', [JourneyStepController::class, 'destroy'])->name('journey.steps.destroy');
        Route::post('journey/steps/{step}/move/{direction}', [JourneyStepController::class, 'move'])->name('journey.steps.move');

        Route::get('catalog', [CatalogController::class, 'edit'])->name('catalog.edit');
        Route::put('catalog', [CatalogController::class, 'update'])->name('catalog.update');
        Route::post('products/bulk', [ProductController::class, 'bulk'])->name('products.bulk');
        Route::resource('products', ProductController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show']);

        Route::get('wholesale', [WholesaleController::class, 'edit'])->name('wholesale.edit');
        Route::put('wholesale', [WholesaleController::class, 'update'])->name('wholesale.update');
        Route::get('trade-terms/create', [TradeTermController::class, 'create'])->name('trade-terms.create');
        Route::post('trade-terms', [TradeTermController::class, 'store'])->name('trade-terms.store');
        Route::get('trade-terms/{term}/edit', [TradeTermController::class, 'edit'])->name('trade-terms.edit');
        Route::put('trade-terms/{term}', [TradeTermController::class, 'update'])->name('trade-terms.update');
        Route::delete('trade-terms/{term}', [TradeTermController::class, 'destroy'])->name('trade-terms.destroy');
        Route::post('trade-terms/{term}/move/{direction}', [TradeTermController::class, 'move'])->name('trade-terms.move');

        Route::get('footer', [FooterController::class, 'edit'])->name('footer.edit');
        Route::put('footer', [FooterController::class, 'update'])->name('footer.update');
    });

    Route::middleware('can:manage-navigation')->group(function () {
        Route::resource('navigation', NavigationLinkController::class)->except(['show']);
        Route::post('navigation/{navigation}/move/{direction}', [NavigationLinkController::class, 'move'])->name('navigation.move');
    });

    Route::middleware('can:manage-messages')->group(function () {
        Route::get('messages', [ContactMessageController::class, 'index'])->name('messages.index');
        Route::get('messages/export', [ContactMessageController::class, 'export'])->name('messages.export');
        Route::post('messages/mark-all-read', [ContactMessageController::class, 'markAllRead'])->name('messages.mark-all-read');
        Route::get('messages/{message}', [ContactMessageController::class, 'show'])->name('messages.show');
        Route::patch('messages/{message}', [ContactMessageController::class, 'update'])->name('messages.update');
        Route::post('messages/{message}/notes', [InquiryNoteController::class, 'store'])->name('messages.notes.store');
        Route::delete('messages/{message}', [ContactMessageController::class, 'destroy'])->middleware('can:manage-users')->name('messages.destroy');
    });

    Route::middleware('can:manage-media')->group(function () {
        Route::get('media', [MediaController::class, 'index'])->name('media.index');
        Route::post('media', [MediaController::class, 'store'])->name('media.store');
        Route::delete('media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');
    });

    Route::middleware('can:manage-settings')->group(function () {
        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

        Route::get('theme', [ThemeController::class, 'edit'])->name('theme.edit');
        Route::put('theme', [ThemeController::class, 'update'])->name('theme.update');
        Route::delete('theme', [ThemeController::class, 'reset'])->name('theme.reset');
    });

    Route::middleware('can:manage-users')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    });

    Route::middleware('can:view-audit')->group(function () {
        Route::get('audit', [AuditController::class, 'index'])->name('audit.index');
    });
});
