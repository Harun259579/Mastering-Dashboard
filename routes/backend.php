<?php

use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Web\Backend\CategoryController;
use App\Http\Controllers\Web\Backend\ContentController;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Backend\ExchangeRate\CurrencyController;
use App\Http\Controllers\Web\Backend\ExchangeRate\ExchangeRateController;
use App\Http\Controllers\Web\Backend\ExchangeRate\ExchangeTypeController;
use App\Http\Controllers\Web\Backend\ExchangeRate\ProviderController;
use App\Http\Controllers\Web\Backend\FaqsController;
use App\Http\Controllers\Web\Backend\JobPost\JobPostController;
use App\Http\Controllers\Web\Backend\RequestContentController;
use App\Http\Controllers\Web\Backend\Settings\CustomScriptController;
use App\Http\Controllers\Web\Backend\Settings\DynamicPageController;
use App\Http\Controllers\Web\Backend\Settings\MailSettingController;
use App\Http\Controllers\Web\Backend\Settings\ProfileController;
use App\Http\Controllers\Web\Backend\Settings\StripeSettingController;
use App\Http\Controllers\Web\Backend\Settings\SystemSettingController;
use App\Http\Controllers\Web\Backend\User\UserController;
use Illuminate\Support\Facades\Route;


Route::middleware('auth')->group(function () {


    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    //  atik start........................///

    /// content categories
    Route::controller(CategoryController::class)->group(function () {
        Route::get('category/index', 'index')->name('category.index');
        Route::get('category/create', 'create')->name('category.create');
        Route::post('admin/category/store', 'categoryStore')->name('admin.category.store');
        Route::get('admin/category/edit/{id}', 'categoryEdit')->name('admin.category.edit');
        Route::put('admin/category/update/{id}', 'categoryUpdate')->name('admin.category.update');
        Route::get('admin/category/status-toggle/{id}', 'status')->name('admin.category.status');
        Route::delete('admin/category/delete/{id}', 'categoryDelete')->name('admin.category.delete');
    });

    /// Contents
    Route::controller(ContentController::class)->group(function () {
        Route::get('admin/content/index', 'index')->name('admin.content.index');
        Route::get('admin/content/craete', 'create')->name('admin.content.create');
        Route::post('admin/content/store', 'store')->name('admin.content.store');
        Route::get('admin/content/edit/{id}', 'edit')->name('admin.content.edit');
        Route::put('admin/content/put/{id}', 'update')->name('admin.content.update');
        Route::get('admin/content/status-toggle/{id}', 'status')->name('admin.content.status');
        Route::delete('admin/content/delete/{id}', 'contentDelete')->name('admin.content.delete');
    });

    Route::controller(RequestContentController::class)->group(function () {
        Route::get('request/content/index', 'index')->name('request.content.index');
        Route::get('request/content/status-toggle/{id}', 'status')->name('request.content.status');
    });


    /// Faqs Controller
    Route::controller(FaqsController::class)->group(function () {
        Route::get('admin-faqs-index', 'index')->name('admin.faqs.index');
        Route::post('admin-faqs-store', 'store')->name('admin.faqs.store');
        Route::get('admin-faqs-edit/{id}', 'edit')->name('admin.faqs.edit');
        Route::put('admin-faqs-update/{id}', 'update')->name('admin.faqs.update');
        Route::delete('admin-faqs-delete/{id}', 'delete')->name('admin.faqs.delete');

        Route::get('user-suggest-story-message', 'suggestMessage')->name('user.suggest.message');
        Route::delete('/user-suggest-story-message-delete/{id}', 'messageDelete')->name('user.suggest.message.delete');
    });


    //  atik end.......................///




    //Route for SystemSettingController
    Route::get('/system-setting', [SystemSettingController::class, 'index'])->name('settings.system.index');
    Route::post('/system-setting/', [SystemSettingController::class, 'update'])->name('settings.system.update');

    //Route for ProfileController
    Route::get('/profile', [ProfileController::class, 'showProfile'])->name('settings.profile');
    Route::post('/update-profile', [ProfileController::class, 'updateProfile'])->name('settings.update-profile');
    Route::post('/update-profile-password', [ProfileController::class, 'updatePassword'])->name('settings.update-password');

    //Route for MailSettingController
    Route::get('/mail-setting', [MailSettingController::class, 'index'])->name('settings.mail');
    Route::post('/mail-setting', [MailSettingController::class, 'update'])->name('settings.mail-update');

    //Route for DynamicPageController
    Route::get('/dynamic-page', [DynamicPageController::class, 'index'])->name('settings.dynamic-page.index');
    Route::get('/dynamic-page/create', [DynamicPageController::class, 'create'])->name('settings.dynamic-page.create');
    Route::post('/dynamic-page/store', [DynamicPageController::class, 'store'])->name('settings.dynamic-page.store');
    Route::get('/dynamic-page/edit/{id}', [DynamicPageController::class, 'edit'])->name('settings.dynamic-page.edit');
    Route::post('/dynamic-page/update/{id}', [DynamicPageController::class, 'update'])->name('settings.dynamic-page.update');
    Route::delete('/dynamic-page/delete/{id}', [DynamicPageController::class, 'destroy'])->name('settings.dynamic-page.destroy');
    Route::get('/dynamic-page/status/{id}', [DynamicPageController::class, 'status'])->name('settings.dynamic-page.status');

    //Route for StripeSettingController
    Route::get('/stripe-setting', [StripeSettingController::class, 'index'])->name('settings.stripe.index');
    Route::post('/stripe-setting', [StripeSettingController::class, 'update'])->name('settings.stripe.update');

    //Route for CustomScriptController
    Route::get('/custom-script', [CustomScriptController::class, 'index'])->name('settings.custom-script.index');
    Route::get('/custom-script/create', [CustomScriptController::class, 'create'])->name('settings.custom-script.create');
    Route::post('/custom-script/store', [CustomScriptController::class, 'store'])->name('settings.custom-script.store');
    Route::get('/custom-script/edit/{id}', [CustomScriptController::class, 'edit'])->name('settings.custom-script.edit');
    Route::post('/custom-script/update/{id}', [CustomScriptController::class, 'update'])->name('settings.custom-script.update');
    Route::get('/custom-script/status/{id}', [CustomScriptController::class, 'status'])->name('settings.custom-script.status');
    Route::delete('/custom-script/destroy/{id}', [CustomScriptController::class, 'destroy'])->name('settings.custom-script.destroy');
});
