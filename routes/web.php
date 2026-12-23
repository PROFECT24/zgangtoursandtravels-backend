<?php

use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\PublicSiteController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/sitemap.xml',[PublicSiteController::class,'sitemap'])->name('sitemap');
Route::get('/testimonials-feed',[PublicSiteController::class,'testimonialsFeed'])->name('testimonials.feed');
Route::get('/public-settings',[PublicSiteController::class,'publicSettings'])->name('public.settings');
Route::get('/packages', [PublicSiteController::class, 'packagesIndex'])->name('packages.index');
// Serve uploaded public-disk files even when the hosting environment cannot create Laravel's storage symlink.
Route::get('/storage/{path}', function (string $path) {
    abort_unless(Storage::disk('public')->exists($path), 404);
    return Storage::disk('public')->response($path);
})->where('path', '.*')->name('storage.file');
Route::get('/packages/{package:slug}', [PublicSiteController::class, 'package'])->name('packages.show');
Route::post('/quote', [PublicSiteController::class, 'quote'])->name('quote.submit');
Route::get('/admin/login', fn () => view('admin.login'))->name('login');
Route::post('/admin/login', [PublicSiteController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [PublicSiteController::class, 'logout'])->middleware('auth')->name('admin.logout');
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminPackageController::class, 'dashboard'])->name('dashboard');
    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('packages', AdminPackageController::class)->except(['show']);
    Route::get('media',[MediaController::class,'index'])->name('media.index');
    Route::post('media',[MediaController::class,'store'])->name('media.store');
    Route::put('media/{media}',[MediaController::class,'update'])->name('media.update');
    Route::delete('media/{media}',[MediaController::class,'destroy'])->name('media.destroy');
    Route::get('gallery',[GalleryController::class,'index'])->name('gallery.index');
    Route::post('gallery',[GalleryController::class,'save'])->name('gallery.save');
    Route::post('gallery/remove/{media}',[GalleryController::class,'remove'])->name('gallery.remove');
    Route::get('testimonials',[ContentController::class,'testimonials'])->name('testimonials');
    Route::post('testimonials',[ContentController::class,'saveTestimonial'])->name('testimonials.save');
    Route::put('testimonials/{item}',[ContentController::class,'saveTestimonial'])->name('testimonials.update');
    Route::delete('testimonials/{item}',[ContentController::class,'deleteTestimonial'])->name('testimonials.delete');
    Route::get('settings',[ContentController::class,'settings'])->name('settings');
    Route::post('settings',[ContentController::class,'saveSettings'])->name('settings.save');
    Route::get('destinations',[ContentController::class,'destinations'])->name('destinations');
    Route::post('destinations',[ContentController::class,'saveDestination'])->name('destinations.save');
    Route::put('destinations/{item}',[ContentController::class,'saveDestination'])->name('destinations.update');
    Route::delete('destinations/{item}',[ContentController::class,'deleteDestination'])->name('destinations.delete');
    Route::get('homepage',[ContentController::class,'sections'])->name('homepage');
    Route::post('homepage',[ContentController::class,'saveSections'])->name('homepage.save');
});
