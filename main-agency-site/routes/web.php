<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SiteController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SeoController::class, 'sitemap']);
Route::get('/robots.txt', [SeoController::class, 'robots']);

// Admin panel: read the messages customers send from the contact forms.
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'loginForm'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    Route::middleware(AdminOnly::class)->group(function () {
        Route::get('/', [AdminController::class, 'messages'])->name('messages');
        Route::get('/password', [AdminController::class, 'passwordForm'])->name('password');
        Route::post('/password', [AdminController::class, 'updatePassword']);
        Route::post('/messages/{message}/done', [AdminController::class, 'toggleDone'])->name('done');
        Route::delete('/messages/{message}', [AdminController::class, 'destroy'])->name('delete');
        Route::get('/meetings', [AdminController::class, 'meetings'])->name('meetings');
        Route::post('/meetings/{meeting}/status', [AdminController::class, 'meetingStatus'])->name('meetings.status');
    });
});

/*
 * 301 redirects from old URLs (the former Pakistan-focused site and renamed pages),
 * so old links and any Google rankings land on the closest international page.
 */
Route::permanentRedirect('/portfolio', '/work');
Route::permanentRedirect('/solutions', '/services');
Route::permanentRedirect('/how-we-work', '/pricing');
Route::permanentRedirect('/team', '/about');
Route::permanentRedirect('/work/one-tech-mart', '/work/onetechsmart');
Route::permanentRedirect('/services/website-development', '/services/custom-web-app-development');
Route::permanentRedirect('/services/mobile-apps', '/services/custom-web-app-development');
Route::get('/services/{old}', fn () => redirect('/services', 301))
    ->whereIn('old', [
        'school-websites', 'pharmacy-websites', 'restaurant-websites', 'real-estate-websites',
        'showroom-car-rental-websites', 'wordpress-websites', 'graphic-design', 'video-editing',
        'seo', 'facebook-google-ads', 'social-media-marketing',
    ]);
// The old /pakistan section was removed: GrowmioTech now serves international clients only.
Route::get('/pakistan/{any?}', function (?string $any = null) {
    $map = ['portfolio' => '/work', 'pricing' => '/pricing', 'about' => '/about', 'contact' => '/contact', 'services' => '/services', 'solutions' => '/services'];

    return redirect($map[explode('/', (string) $any)[0]] ?? '/', 301);
})->where('any', '.*');

/*
 * INTERNATIONAL SITE (server-rendered Blade pages).
 */
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/services', [SiteController::class, 'services'])->name('services');
Route::get('/hire-laravel-developer', [SiteController::class, 'hire'])->name('hire');
Route::get('/services/{slug}', [SiteController::class, 'service'])->name('service');
Route::get('/work', [SiteController::class, 'work'])->name('work');
Route::get('/work/{slug}', [SiteController::class, 'caseStudy'])->name('case-study');
Route::get('/uae', [SiteController::class, 'uae'])->name('uae');
Route::get('/australia', [SiteController::class, 'australia'])->name('australia');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/pricing', [SiteController::class, 'pricing'])->name('pricing');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::get('/book-a-call', [BookingController::class, 'show'])->name('book');
Route::post('/book-a-call', [BookingController::class, 'store'])->middleware('throttle:5,1')->name('book.store');
Route::get('/privacy-policy', [SiteController::class, 'privacy'])->name('privacy');
Route::post('/contact', [EnquiryController::class, 'store'])->middleware('throttle:5,1')->name('contact.send');
Route::get('/blog', [SiteController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [SiteController::class, 'post'])->name('post');

// Anything else → custom 404 page (resources/views/errors/404.blade.php).
