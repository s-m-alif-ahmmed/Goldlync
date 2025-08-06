<?php

use App\Http\Controllers\Api\Blog\BlogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\User\FAQController;
use App\Http\Controllers\Api\User\JobController;
use App\Http\Controllers\Api\Pro\ProviderJobController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\User\SearchController;
use App\Http\Controllers\Api\Pro\PortfolioController;
use App\Http\Controllers\Api\Message\MessageController;
use App\Http\Controllers\Api\Profile\ProfileController;
use App\Http\Controllers\Api\User\JobHistoryController;
use App\Http\Controllers\Api\Auth\SocialLoginController;
use App\Http\Controllers\Api\Pro\ManageAccountController;
use App\Http\Controllers\Api\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\CostEstimate\CostEstimateController;
use App\Http\Controllers\Api\ExploreProject\ExploreProjectController;
use App\Http\Controllers\Api\Message\ConversationController;
use App\Http\Controllers\Api\User\ServiceCategoryController;
use App\Http\Controllers\Api\Pro\CompanyInformationController;
use App\Http\Controllers\Api\User\ServiceSubCategoryController;
use App\Http\Controllers\Api\Order\OrderController;
use App\Http\Controllers\Api\Contact\ContactController;
use App\Http\Controllers\Api\DynamicPage\DynamicPageController;
use App\Http\Controllers\Api\CostEstimate\BudgetController;
use App\Http\Controllers\Api\CoinSystem\CoinPackageController;
use App\Http\Controllers\Api\CoinSystem\CoinPurchaseController;
use App\Http\Controllers\Api\Order\ReviewController;


Route::controller(AuthController::class)->group(function () {
    Route::post('login', 'login')->name('login');
    Route::post('register', 'register');
});

Route::controller(SocialLoginController::class)->group(function () {
    Route::post('/social/login', 'socialLogin');
});

Route::controller(ForgotPasswordController::class)->group(function () {
    Route::post('auth/forgot-password', 'sendResetCode');
    Route::post('auth/verify-otp', 'verifyOtp');
    Route::post('auth/reset-password', 'newPassword');
});

Route::controller(OrderController::class)->group(function(){
    Route::get('/providers/nearby','available_provider_in_radius');
    Route::get('/pro-details/{id}','proDetails');
});


Route::controller(ExploreProjectController::class)->group(function () {
    Route::get('explore-project/list', 'index');
});

Route::controller(CostEstimateController::class)->group(function () {
    Route::get('cost-estimate/all', 'index');
});

Route::controller(PortfolioController::class)->group(function () {
    Route::get('project/subcategory', 'subcategory');
});

Route::controller(ServiceCategoryController::class)->group(function () {
    Route::get('/service/category', 'index');
    Route::get('/service/category/{slug}', 'show');
});

Route::controller(ServiceSubCategoryController::class)->group(function () {
    Route::get('/service/sub-category', 'index');
    Route::get('/question/{slug}', 'sub_category');
});

Route::controller(SearchController::class)->group(function () {
    Route::get('/search/all', 'index');
    Route::get('/search/details/{id}/{title}', 'searchDetails');
});

Route::controller(FAQController::class)->group(function () {
    Route::get('/faq', 'index');
});

//Blog routes
Route::get('/blogs', [BlogController::class, 'index']);
Route::get('/blog/{id}', [BlogController::class, 'show']);

//Contact routes
Route::post('/contact', [ContactController::class, 'send']);

// Dynamic Pages routes
Route::get('/dynamic-page/list', [DynamicPageController::class, 'index']);
Route::get('/dynamic-page/show/{slug}', [DynamicPageController::class, 'show']);

// Budgets routes
Route::get('/budget/list', [BudgetController::class, 'index']);
Route::get('/budget/show/{id}', [BudgetController::class, 'show']);

Route::middleware(['auth:api'])->group(function () {

    Route::controller(AuthController::class)->group(function () {
        Route::post('logout', 'logout');
        Route::post('refresh', 'refresh');
    });

    Route::controller(ProfileController::class)->group(function () {
        Route::get('profile', 'profile');
        Route::put('profile/update', 'edit_profile');
    });

    Route::controller(CompanyInformationController::class)->group(function () {
        Route::get('company-information', 'index');
        Route::post('company-information/create', 'store');
        Route::post('company-information/update', 'update');
    });

    Route::controller(ServiceSubCategoryController::class)->group(function () {
        Route::post('service/question/answer', 'answer_store');
        Route::get('test/{id}', 'all_question_answer');
    });

    Route::controller(JobController::class)->group(function () {
        Route::get('service/job/all', 'index');
        Route::get('service/workers/category/{category}', 'related_worker');
        Route::get('service/workers/{category}', 'related_worker');
        Route::get('service/job_details/{id}', 'job_details');
        Route::get('service/services/{id}', 'services');
        Route::put('service/update', 'service_update');
        Route::delete('service/profile/destroy/{id}', 'profile_destroy');
    });

    Route::controller(ManageAccountController::class)->group(function () {
        Route::delete('user/delete', 'destroy');
    });

    Route::controller(PortfolioController::class)->group(function () {
        Route::get('project/all', 'index');
        Route::post('project/store', 'store');
    });

    Route::controller(JobHistoryController::class)->group(function () {
        Route::get('job/complete/list', 'complete_job');
        Route::get('job/pending/list', 'pending_job');
        Route::get('job/cancel/list', 'cancel_job');   
        Route::put('cancel_order/{id}', 'cancel_order');
    });

    // Conversations
    Route::prefix('conversations')->controller(ConversationController::class)->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('/{id}', 'show');
    });
    Route::controller(MessageController::class)->group(function () {
        Route::get('/conversations/{id}/messages', 'index');
        Route::post('/conversations/{id}/messages', 'store');
    });

    Route::controller(OrderController::class)->group(function(){
        Route::post('/user/assign-order','assign_order');
    });

    // Provider Jobs routes
    Route::get('/provider/jobs/opportunity', [ProviderJobController::class, 'get_opportunity']);
    Route::get('/provider/jobs/show/{id}', [ProviderJobController::class, 'show']);
    Route::get('/provider/jobs/leads', [ProviderJobController::class, 'get_leads']);
    Route::get('/provider/assigned-jobs', [ProviderJobController::class, 'assignedJob']);
    Route::get('/provider/purchase-job/{orderId}', [ProviderJobController::class, 'purchaseJob']);
    Route::get('/provider/purchase-job/status-complete/{orderId}', [ProviderJobController::class, 'jobStatus']);
    Route::get('/provider/request-review/{orderId}', [ProviderJobController::class, 'requestReview']);
    Route::post('/provider/purchase-job/refund-request/{orderId}', [ProviderJobController::class, 'refundRequestJob']);

    // Provider Jobs routes
    Route::get('/provider/purchased-job/pending', [ProviderJobController::class, 'purchasedJobPending']);
    Route::get('/provider/purchased-job/completed', [ProviderJobController::class, 'purchasedJobCompleted']);
    Route::get('/provider/purchased-job/cancel', [ProviderJobController::class, 'purchasedJobCancelled']);

    // Job Reviews routes
    Route::get('/provider/request-review/{orderId}', [ReviewController::class, 'requestReview']);
    Route::post('/provider/review/store/{orderId}', [ReviewController::class, 'reviewStore']);
    Route::get('/pro_reviews', [ReviewController::class, 'pro_review']);

    // Coin Packages routes
    Route::get('/coin-package/list', [CoinPackageController::class, 'index']);
    Route::get('/coin-package/show/{id}', [CoinPackageController::class, 'show']);

    // Coin Purchase routes
    Route::post('/payment-intent', [CoinPurchaseController::class, 'createPaymentIntent']);
    Route::post('/purchase-coin', [CoinPurchaseController::class, 'purchaseCoin'])->name('subscribe');
    Route::post('/cancel-purchase', [CoinPurchaseController::class, 'cancelPurchase'])->name('purchase.cancel');

    // Coin Packages routes
    Route::get('/user-coin-check', [CoinPurchaseController::class, 'userCoinCheck'])->name('user.coin.check');

});

Route::get('/order/success', [CoinPurchaseController::class, 'checkoutSuccess'])->name('order.success');

