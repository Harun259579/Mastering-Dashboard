<?php

use App\Http\Controllers\API\Auth\AuthController;
use App\Http\Controllers\API\Auth\ResetPasswordController;
use App\Http\Controllers\API\CmsController;
use App\Http\Controllers\API\ContentController;
use App\Http\Controllers\API\FavoriteContentController;
use App\Http\Controllers\API\PaymentController;
use App\Http\Controllers\API\PlayContentFolderController;
use App\Http\Controllers\API\PlayListFolderController;
use App\Http\Controllers\API\StripeWebhookController;
use App\Http\Controllers\API\SuggestStoryController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\Web\Backend\Blog\BlogController;
use App\Http\Controllers\Web\Backend\ExchangeRate\CurrencyController;
use App\Http\Controllers\Web\Backend\ExchangeRate\ExchangeRateController;
use App\Http\Controllers\Web\Backend\ExchangeRate\ExchangeTypeController;
use App\Http\Controllers\Web\Backend\ExchangeRate\ProviderController;
use Illuminate\Support\Facades\Route;


// dev atik start
//Route for Auth Controller
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/verify-email', [AuthController::class, 'manualEmailVerify']);
Route::post('/logout', [AuthController::class, 'logout']);

//Route for ResetPasswordController
Route::post('forgot-password', [ResetPasswordController::class, 'forgotPassword']);
Route::post('verify-otp', [ResetPasswordController::class, 'verifyOtp']);
Route::post('reset-password', [ResetPasswordController::class, 'resetPassword']);


Route::middleware('auth:sanctum')->post('/change-password', [AuthController::class, 'changePassword']);

// dev atik End

// Route::post('/register-seller', [AuthController::class, 'registerSeller']);
Route::post('/verify/registration', [AuthController::class, 'verifyRegistrationOtp']);
Route::post('/resend/registration/otp', [AuthController::class, 'resendRegistrationOtp']);
Route::post('/complete-register', [AuthController::class, 'completeRegistration']);

Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);





//Route for blog controller
Route::get('/blogs', [BlogController::class, 'index']);


Route::post('stripe/webhook', [StripeWebhookController::class, 'handle']);

//Route for authenticated users
Route::middleware('auth:api')->group(function () {

    Route::controller(PaymentController::class)->group(function () {
        Route::post('song-request', 'songRequest')->name('songRequest');
    });

    /// user profile data data
    Route::post('/profile/update', [UserController::class, 'updateProfile']);
    Route::post('/profile/update-avatar', [UserController::class, 'uploadAvatar']);
    Route::get('/profile', [UserController::class, 'getProfile']);
    Route::post('/chnage-password', [AuthController::class, 'changePassword']);
    Route::post('/suggest-story', [SuggestStoryController::class, 'suggestStory']);

    /// Content data all  ///public content  /// private content
    Route::get('content/category-data', [ContentController::class, 'categoryData']);
    Route::get('category/{id}/contents', [ContentController::class, 'categoryContents']);
    Route::get('category/contents/index', [ContentController::class, 'categoryContentsIndex']);

    /// user favorite content data /// index-fetch-delete
    Route::post('favorite/{id}/store', [FavoriteContentController::class, 'favoriteStore']);
    Route::get('/my-favorited-contents', [FavoriteContentController::class, 'myFavoritedContents']);

    /// play list folder
    Route::post('folder-create', [PlayListFolderController::class, 'folderCreate']);
    Route::get('folder-fetch', [PlayListFolderController::class, 'folderFetch']);

    /// play user folder wwise content
    Route::post('folder/{folder_id}/add-content/{content_id}', [PlayContentFolderController::class, 'addContentToFolder']);
    Route::post('folder/{folder_id}/remove-contents', [PlayContentFolderController::class, 'removeContentsFromFolder']);

    /// user delete account
    Route::post('delete-account', [UserController::class, 'deleteAccount']);
});

//ALL GET APIS

/* Route::get('/currency', [CurrencyController::class, 'index']);
Route::get('/exchange-type', [ExchangeTypeController::class, 'index']);
Route::get('/fintech', [ProviderController::class, 'index']);
Route::get('/exchange-rate', [ExchangeRateController::class, 'index']);
Route::get('/cms/{page}/newsletter', [CmsController::class, 'getNewsletterSection']); */
