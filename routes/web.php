<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Backend\FaqsController;
use App\Http\Controllers\Backend\FeaturesController;
use App\Http\Controllers\Backend\PoliciesController;
use App\Http\Controllers\Backend\ReviewController;
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Controllers\IndexController;
use App\Models\User;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Backend\SettingsController;
use App\Http\Controllers\Backend\TermsController;

// Admin middleware routes
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::prefix('admin')->group(function () {
        Route::controller(AdminController::class)->group(function () {
            Route::get('dashboard', 'index')->name('admin.dashboard');
            Route::get('/logout', 'logout')->name('admin.logout');
            Route::get('/profile/edit', 'profileEdit')->name('profile.edit');
            Route::put('/profile/update', 'profileUpdate')->name('profile.update');
            Route::post('/update-password', 'updatePassword')->name('admin.update.password');
        });
    });
    Route::prefix('admin')->group(function () {
        Route::controller(ReviewController::class)->group(function () {
            Route::get('reviews', 'index')->name('reviews.index');
            Route::get('reviews/create', 'create')->name('reviews.create');
            Route::post('reviews/store', 'store')->name('reviews.store');
            Route::get('reviews/{id}/edit', 'edit')->name('reviews.edit');
            Route::put('reviews/{id}/update', 'update')->name('reviews.update');
            Route::delete('reviews/{id}/delete', 'destroy')->name('reviews.destroy');
        });
    });
    Route::prefix('admin')->group(function () {
        Route::controller(SliderController::class)->group(function () {
            Route::get('sliders', 'index')->name('sliders.index');
            Route::get('slider/create', 'create')->name('slider.create');
            Route::post('slider/store', 'store')->name('slider.store');
            Route::get('slider/{id}/edit', 'edit')->name('slider.edit');
            Route::put('slider/{id}/update', 'update')->name('slider.update');
            Route::delete('slider/{id}/delete', 'destroy')->name('slider.destroy');
            Route::post('edit-slider/{id}', 'editSlider');
            Route::post('edit-services/{id}', 'editServices');
            Route::post('edit-features/{id}', 'editFeatures');
            Route::post('edit-testimonials/{id}', 'editTesimonials');
        });
    });
    Route::prefix('admin')->group(function () {
        Route::controller(FeaturesController::class)->group(function () {
            Route::get('features', 'featuresIndex')->name('features.index');
            Route::get('features/create', 'featuresCreate')->name('features.create');
            Route::post('features/store', 'featuresStore')->name('features.store');
            Route::get('features/{id}/edit', 'featuresEdit')->name('features.edit');
            Route::put('features/{id}/update', 'featuresUpdate')->name('features.update');
            Route::delete('features/{id}/delete', 'featuresDestroy')->name('features.destroy');
        });
    });
    Route::prefix('admin')->group(function () {
        Route::controller(ServiceController::class)->group(function () {
            // Service Categories
            Route::get('services/category', 'servicesCategory')->name('services.category');
            Route::post('services/category/store', 'servicesCategoryStore')->name('services.category.store');
            Route::put('services/category/{id}/update', 'servicesCategoryUpdate')->name('services.category.update');
            Route::delete('services/category/{id}/delete', 'servicesCategoryDestroy')->name('services.category.destroy');
            // Services
            Route::get('services', 'servicesIndex')->name('services.index');
            Route::get('services/create', 'servicesCreate')->name('services.create');
            Route::post('services/store', 'servicesStore')->name('services.store');
            Route::get('services/{id}/edit', 'servicesEdit')->name('services.edit');
            Route::put('services/{id}/update', 'servicesUpdate')->name('services.update');
            Route::delete('services/{id}/delete', 'servicesDestroy')->name('services.destroy');
        });
        Route::controller(FaqsController::class)->group(function () {
            Route::get('faqs', 'faqsIndex')->name('faqs.index');
            Route::get('faqs/create', 'faqsCreate')->name('faqs.create');
            Route::post('faqs/store', 'faqsStore')->name('faqs.store');
            Route::get('faqs/{id}/edit', 'faqsEdit')->name('faqs.edit');
            Route::put('faqs/{id}/update', 'faqsUpdate')->name('faqs.update');
            Route::delete('faqs/{id}/delete', 'faqsDestroy')->name('faqs.destroy');
        });
    });
    Route::prefix('admin')->group(function () {
        Route::controller(SettingsController::class)->group(function () {
            Route::get('settings/website', 'settingsWebsite')->name('settings.website');
            Route::put('settings/update', 'settingsUpdate')->name('settings.update');
        });
        Route::controller(IndexController::class)->group(function () {
            Route:: get('/contact/messages', 'contactMessages')->name('contact.messages');
            Route::delete('messages/{id}/delete', 'messagesDestroy')->name('messages.destroy');
        });
        Route::controller(TermsController::class)->group(function () {
            Route::get('terms/edit', 'termsEdit')->name('terms.edit');
            Route::put('terms/update', 'termsUpdate')->name('terms.update');
        });
        Route::controller(PoliciesController::class)->group(function () {
            Route::get('privacy/edit', 'privacyEdit')->name('privacy.edit');
            Route::put('privacy/update', 'privacyUpdate')->name('privacy.update');
        });
    });
});

// Usrer middleware routes
Route::middleware(['auth', 'verified', 'role:user'])->group(function () {
    Route::prefix('user')->group(function () {
        Route::controller(UserController::class)->group(function () {
            Route::get('dashboard', 'index')->name('user.dashboard');
            Route::get('/logout', 'logout')->name('user.logout');
            Route::get('/profile/edit', 'profileEdit')->name('user.profile.edit');
            Route::put('/profile/update', 'profileUpdate')->name('user.profile.update');
            Route::post('/update-password', 'updatePassword')->name('user.update.password');
        });
    });
});

Route:: get('/', [IndexController::class, 'home'])->name('home');
Route:: get('/contact', [IndexController::class, 'contact'])->name('contact');
Route:: post('/contact/message', [IndexController::class, 'contactMessage'])->name('contact.message');
Route:: post('/contact/question', [IndexController::class, 'contactQuestion'])->name('contact.question');
Route:: get('/about', [IndexController::class, 'about'])->name('about');
Route:: get('/services', [IndexController::class, 'services'])->name('services');
Route::get('service/details/{slug}', [IndexController::class, 'serviceDetails']);
Route:: get('/portfolio', [IndexController::class, 'portfolio'])->name('portfolio');
Route:: get('/blog', [IndexController::class, 'blog'])->name('blog');
Route:: get('/faqs', [IndexController::class, 'faqs'])->name('faqs');
Route:: get('/terms-of-service', [IndexController::class, 'termsOfService'])->name('termsOfService');
Route:: get('/privacy-policy', [IndexController::class, 'privacyPolicy'])->name('privacyPolicy');
Route:: post('/admin/login', [AdminController::class, 'loginForm'])->name('admin.login');
Route:: get('/verify', [AdminController::class, 'twoFaVerifyShow'])->name('2fa.verify.show');
Route:: get('/resend', [AdminController::class, 'twoFaVerifyResend'])->name('2fa.verify.resend');
Route:: post('/verify', [AdminController::class, 'twoFaVerifySubmit'])->name('2fa.verify.submit');

require __DIR__.'/auth.php';
