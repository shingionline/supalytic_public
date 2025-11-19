<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatController;
use App\Http\Controllers\WebController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\OzowController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GroupsController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PayfastController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\ArticleCategoryController;
use App\Http\Controllers\EmailController;

// site pages
Route::get('/', [WebController::class, 'index']);
Route::get('/get/benefits', [WebController::class, 'benefits']);
Route::get('/get/questions', [WebController::class, 'questions']);
Route::get('/get/steps', [WebController::class, 'steps']);
Route::get('/unsubscribe/{email}', [WebController::class, 'unsubscribe']);
Route::get('/security', [WebController::class, 'security']);
Route::get('/secret/{id}', [WebController::class, 'secret']);
Route::get('/payment-failed', [WebController::class, 'payment_failed']);
Route::get('/timezones', [WebController::class, 'timezones']);
Route::get('/mobile', [WebController::class, 'mobile']);
Route::get('/blog', [WebController::class, 'blog']);
Route::get('/demo', [WebController::class, 'demo']);
Route::get('/old', [WebController::class, 'old']);
Route::get('/new', [WebController::class, 'new']);
Route::get('/country', [WebController::class, 'country']);
Route::get('/affiliate-program', [WebController::class, 'affiliate']);

// emails
Route::prefix('/emails')->middleware('auth')->group(function () {
    Route::get('/', [EmailController::class, 'index']);
    Route::post('/list', [EmailController::class, 'list']);
});

//pages
Route::get('/privacy', [PageController::class, 'privacy']);
Route::get('/privacy-policy', function () { return redirect('/privacy', 301); });
Route::get('/terms-of-service', [PageController::class, 'terms']);

// billing
Route::prefix('/billing')->middleware('auth')->group(function () {
    Route::get('/', [BillingController::class, 'index']);
    Route::get('/get-cards',[BillingController::class, 'get_cards']);
    Route::post('/remove-card', [BillingController::class, 'remove_card']);
    Route::post('/new-card', [BillingController::class, 'new_card']);
});

// subscriptions - no auth
Route::prefix('/subscriptions')->group(function () {
    Route::get('/get-products',[SubscriptionController::class, 'get_products']);
});

// subscriptions - auth
Route::prefix('/subscriptions')->middleware('auth')->group(function () {
    Route::get('/', [SubscriptionController::class, 'index']);
    Route::get('/get',[SubscriptionController::class, 'get']);
    Route::get('/buy/{id}',[SubscriptionController::class, 'buy']);
    Route::post('/payment',[SubscriptionController::class, 'payment']); 
    Route::post('/update', [SubscriptionController::class, 'update']);
    Route::post('/cancel', [SubscriptionController::class, 'cancel']);
    Route::get('/stripe-key', [SubscriptionController::class, 'stripe_key']);
    Route::get('/check', [SubscriptionController::class, 'check']);
});

// websites - no auth
Route::prefix('/websites')->group(function () {
    Route::post('/visitors', [SiteController::class, 'visitors']);
    Route::post('/data', [SiteController::class, 'data']);
    Route::post('/graph', [SiteController::class, 'graph']);
    Route::post('/summary', [SiteController::class, 'summary']);

});

// websites - auth
Route::prefix('/websites')->middleware('auth')->group(function () {
    Route::get('/', [SiteController::class, 'index']);
    Route::post('/list', [SiteController::class, 'list']);
    Route::post('/new', [SiteController::class, 'new']);
    Route::post('/delete', [SiteController::class, 'delete']);
    Route::get('/view/{site_id}', [SiteController::class, 'view']);
    Route::get('/get/{id}', [SiteController::class, 'single']);
});

// contacts
Route::prefix('/contacts')->middleware('auth')->group(function () {
    Route::get('/', [ContactController::class, 'index']);
    Route::post('/get', [ContactController::class, 'get']);
    Route::post('/send-email', [ContactController::class, 'send_email']);
    Route::post('/unsubscribe', [ContactController::class, 'unsubscribe']);
    Route::post('/emails', [ContactController::class, 'emails']);
    Route::post('/update', [ContactController::class, 'update']);
    Route::post('/new', [ContactController::class, 'new']);
    Route::post('/delete', [ContactController::class, 'delete']);
});

Route::prefix('/contacts')->group(function () {
    Route::post('/process', [ContactController::class, 'process']);
    Route::post('/save', [ContactController::class, 'save']);
    Route::post('/agents', [ContactController::class, 'agents']);
});

// articles
Route::get('/article/{article_id}/{slug}', [ArticleController::class, 'article_page']);

// article categories
Route::get('/article-categories/get', [ArticleCategoryController::class, 'get_categories']);
Route::get('/article-categories/services', [ArticleCategoryController::class, 'get_services']);
Route::get('/article-category/{id}/{slug}', [ArticleCategoryController::class, 'category_page']);
Route::get('/article-subcategories/{category_id}', [ArticleCategoryController::class, 'get_sub_categories']);

// ozow
Route::prefix('/ozow')->group(function () {
    Route::post('/button', [OzowController::class, 'button']);
    Route::post('/notify', [OzowController::class, 'notify']);
});

// payfast
Route::prefix('/payfast')->group(function () {
    Route::post('/button', [PayfastController::class, 'button']);
    Route::post('/notify', [PayfastController::class, 'notify']);
});

// categories
Route::prefix('/category')->group(function () {
    Route::get('/list', [CategoryController::class, 'list']);
    Route::get('/all', [CategoryController::class, 'all']);
    Route::get('/{id}/{slug}', [CategoryController::class, 'view']);
    Route::post('/update', [CategoryController::class, 'update']);
});

// categories
Route::prefix('/cat')->group(function () {
    Route::get('/list/{id}', [CatController::class, 'list']);
    Route::get('/{id}/{slug}', [CatController::class, 'view']);
});

// groups
Route::prefix('/groups')->middleware('auth')->group(function () {
    Route::get('/', [GroupsController::class, 'view']);
});

// authentication
Route::get('login', [AuthController::class, 'index'])->name('login')->middleware(['guest']);
Route::get('login/token/{token}', [AuthController::class, 'login_token'])->middleware(['guest']);
Route::get('logout', [AuthController::class, 'logout'])->name('logout');
Route::post('login-post', [AuthController::class, 'login_post']);
Route::post('security-post', [AuthController::class, 'security_post']);
Route::get('register', [AuthController::class, 'register'])->middleware(['guest']);
Route::post('register-post', [AuthController::class, 'register_post']);
Route::post('register-email', [AuthController::class, 'register_email']);
Route::get('/auth/redirect', [AuthController::class, 'redirect']);
Route::match(['get', 'post'], '/auth/callback', [AuthController::class, 'callback']);

// links
Route::prefix('/links')->group(function () {
    Route::post('/get', [LinkController::class, 'get']);
});

// articles
Route::prefix('/articles')->middleware('auth')->group(function () {
    Route::get('/', [ArticleController::class, 'index']);
    Route::get('/edit/{id}', [ArticleController::class, 'edit']);
    Route::post('/save', [ArticleController::class, 'save']);
    Route::post('/upload-image', [ArticleController::class, 'upload_image']);
    Route::post('/upload-banner', [ArticleController::class, 'upload_banner']);
    Route::post('/upload-seller-image', [ArticleController::class, 'upload_seller_image']);
    Route::post('/get', [ArticleController::class, 'get']);
    Route::post('/getnew', [ArticleController::class, 'getnew']);
    Route::post('/new', [ArticleController::class, 'new']);
    Route::post('/change-status', [ArticleController::class, 'change_status']);
    Route::post('/update-schedule', [ArticleController::class, 'update_schedule']);
    Route::post('/remove-schedule', [ArticleController::class, 'remove_schedule']);
    Route::get('/info/{article_id}', [ArticleController::class, 'article_info']);
    Route::post('/content-image', [ArticleController::class, 'content_image']);
});

// profile
Route::prefix('/profile')->middleware('auth')->group(function () {
    Route::get('/', [ProfileController::class, 'index']);
    Route::get('/get', [ProfileController::class, 'get']);
    Route::get('/edit', [ProfileController::class, 'edit']);
    Route::get('/edit-banking', [ProfileController::class, 'edit_banking']);
    Route::post('/getinfo', [ProfileController::class, 'getinfo']);
    Route::post('/save', [ProfileController::class, 'save']);
    Route::post('/timezone', [ProfileController::class, 'timezone']);
    Route::get('/display-name/{project_id}', [ProfileController::class, 'displayname']);
    Route::get('/checklist/{user_id}', [ProfileController::class, 'checklist']);
    Route::post('/upload', [ProfileController::class, 'upload']);
    Route::post('/upload-logo', [ProfileController::class, 'upload_logo']);
    Route::post('/payout-confirmation', [ProfileController::class, 'payout_confirmation']);
});

// help
Route::prefix('/help')->middleware('auth')->group(function () {
    Route::get('/', [HelpController::class, 'index']);
    Route::post('/send', [HelpController::class, 'send']);
});

// transactions
Route::prefix('/transactions')->middleware('auth')->group(function () {
    Route::get('/', [TransactionController::class, 'index']);
    Route::get('/get',[TransactionController::class, 'get']);
    Route::get('/get/{id}', [TransactionController::class, 'get']);
});

// visitors
Route::prefix('/visitors')->group(function () {
    Route::get('/', [VisitorController::class, 'index'])->middleware('auth');
    Route::post('/save', [VisitorController::class, 'save']);
    Route::post('/get', [VisitorController::class, 'get'])->middleware('auth');
});

// accounts
Route::prefix('/accounts')->middleware('auth')->group(function () {
    Route::get('/', [UserController::class, 'index']);
    Route::get('/list', [UserController::class, 'list']);
    Route::post('/affiliate', [UserController::class, 'affiliate']);
    Route::get('/view/{id}', [UserController::class, 'view']);
});
