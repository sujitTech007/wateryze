<?php

use App\Http\Controllers\AdminAccountController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminContactMessageController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminNewsletterSubscriberController;
use App\Http\Controllers\AdminOperationsController;
use App\Http\Controllers\AdminServiceRequestController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\SubscriptionPurchaseController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Middleware\EnsureUserAuthenticated;
use App\Http\Middleware\EnsureWaterMonitoringSubscription;
use Illuminate\Support\Facades\Route;

Route::controller(FrontController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/service', 'service')->name('service');
    Route::get('/industry', 'industry')->name('industry');
    Route::get('/subscription', 'subscription')->name('subscription');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/solution', 'solution')->name('solution');
    Route::post('/contact', 'submitContact')->middleware('throttle:5,1')->name('contact.submit');
    Route::post('/newsletter/subscribe', 'subscribeNewsletter')->middleware('throttle:5,1')->name('newsletter.subscribe');
    Route::post('/service/request', 'submitServiceRequest')->middleware('throttle:5,1')->name('service-request.submit');
    Route::get('/terms-condition', 'terms')->name('terms');
    Route::get('/privacy-policy', 'privacy')->name('privacy');
    Route::get('/faq', 'faq')->name('faq');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.forgot');
    Route::post('/forgot-password', [AuthController::class, 'sendPasswordResetOtp'])
        ->middleware('throttle:5,1')
        ->name('password.forgot.send');
    Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])->name('password.reset.form');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->middleware('throttle:5,1')
        ->name('password.reset.update');
    Route::get('/signup', [AuthController::class, 'showRegistrationForm'])->name('signup');
    Route::post('/signup', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('signup.store');
    Route::get('/verify-otp', [AuthController::class, 'showOtpForm'])->name('otp.show');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:5,1')->name('otp.verify');
    Route::post('/verify-otp/resend', [AuthController::class, 'resendOtp'])->middleware('throttle:3,1')->name('otp.resend');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');



Route::prefix('user')
    ->name('user.')
    ->middleware(EnsureUserAuthenticated::class)
    ->controller(UserDashboardController::class)
    ->group(function () {
        Route::get('/subscription', [SubscriptionPurchaseController::class, 'index'])->name('subscription');
        Route::get('/invoices/{invoice}/download', [SubscriptionPurchaseController::class, 'downloadInvoice'])
            ->whereNumber('invoice')
            ->name('invoices.download');
        Route::post('/subscription/{plan}/checkout', [SubscriptionPurchaseController::class, 'checkout'])
            ->whereNumber('plan')
            ->middleware('throttle:5,1')
            ->name('subscription.checkout');
        Route::post('/subscription/checkout/abandon', [SubscriptionPurchaseController::class, 'abandonPendingCheckout'])
            ->middleware('throttle:5,1')
            ->name('subscription.abandon');
        Route::get('/subscription/checkout/success', [SubscriptionPurchaseController::class, 'success'])->name('subscription.success');
        Route::get('/subscription/checkout/cancelled', [SubscriptionPurchaseController::class, 'cancelled'])->name('subscription.cancelled');
        Route::post('/subscription/cancel', [SubscriptionPurchaseController::class, 'cancel'])->middleware('throttle:5,1')->name('subscription.cancel');
        Route::post('/subscription/resume', [SubscriptionPurchaseController::class, 'resume'])->middleware('throttle:5,1')->name('subscription.resume');
        Route::get('/trash', 'trash')->name('trash');
        Route::post('/trash/{type}/{id}/restore', 'restoreTrashedRecord')
            ->whereIn('type', ['sites', 'chemical-usages', 'reminders'])
            ->whereNumber('id')
            ->name('trash.restore');
        Route::delete('/trash/{type}/{id}', 'permanentlyDeleteTrashedRecord')
            ->whereIn('type', ['sites', 'chemical-usages', 'reminders'])
            ->whereNumber('id')
            ->name('trash.force-delete');
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::get('/water-monitoring', 'waterMonitoring')->middleware(EnsureWaterMonitoringSubscription::class)->name('water-monitoring');
        Route::get('/water-monitoring/apis/create', 'createSensorApiConnection')->middleware(EnsureWaterMonitoringSubscription::class)->name('water-monitoring.apis.create');
        Route::post('/water-monitoring/apis', 'storeSensorApiConnection')->middleware(EnsureWaterMonitoringSubscription::class)->name('water-monitoring.apis.store');
        Route::get('/water-monitoring/apis/{connection}/edit', 'editSensorApiConnection')->middleware(EnsureWaterMonitoringSubscription::class)->name('water-monitoring.apis.edit');
        Route::put('/water-monitoring/apis/{connection}', 'updateSensorApiConnection')->middleware(EnsureWaterMonitoringSubscription::class)->name('water-monitoring.apis.update');
        Route::delete('/water-monitoring/apis/{connection}', 'deleteSensorApiConnection')->middleware(EnsureWaterMonitoringSubscription::class)->name('water-monitoring.apis.destroy');
        Route::post('/water-monitoring/apis/{connection}/sync', 'syncSensorApiConnection')->middleware([EnsureWaterMonitoringSubscription::class, 'throttle:10,1'])->name('water-monitoring.apis.sync');
        Route::get('/water-monitoring/export', 'exportWaterReadings')->middleware(EnsureWaterMonitoringSubscription::class)->name('water-monitoring.export');
        Route::get('/water-monitoring/{reading}', 'viewWaterReading')->middleware(EnsureWaterMonitoringSubscription::class)->name('water-monitoring.view');
        Route::delete('/water-monitoring/{reading}', 'deleteWaterReading')->middleware(EnsureWaterMonitoringSubscription::class)->name('water-monitoring.destroy');
        Route::get('/chemical-kits', 'chemicalKits')->name('chemical-kits.index');
        Route::get('/chemical-kits/create', 'createChemicalKitUsage')->name('chemical-kits.create');
        Route::get('/chemical-kits/{usage}/edit', 'editChemicalUsage')->name('chemical-kits.edit');
        Route::get('/chemical-kits/{usage}', 'viewChemicalUsage')->name('chemical-kits.view');
        Route::post('/chemical-kits', 'storeChemicalUsage')->name('chemical-kits.store');
        Route::put('/chemical-kits/{usage}', 'updateChemicalUsage')->name('chemical-kits.update');
        Route::delete('/chemical-kits/{usage}', 'deleteChemicalUsage')->name('chemical-kits.destroy');
        Route::get('/compliance', 'compliance')->middleware(EnsureWaterMonitoringSubscription::class)->name('compliance');
        Route::get('/audit-report', 'auditReport')->middleware(EnsureWaterMonitoringSubscription::class)->name('audit-report');
        Route::get('/audit-report/export', 'exportAuditReport')->middleware(EnsureWaterMonitoringSubscription::class)->name('audit-report.export');
        Route::get('/schedule', 'schedule')->name('schedule');
        Route::get('/schedule/create', 'createReminder')->name('schedule.create');
        Route::get('/schedule/{reminder}/edit', 'editReminder')->name('schedule.edit');
        Route::get('/schedule/{reminder}', 'viewReminder')->name('schedule.view');
        Route::post('/schedule', 'storeReminder')->name('schedule.store');
        Route::put('/schedule/{reminder}', 'updateReminder')->name('schedule.update');
        Route::delete('/schedule/{reminder}', 'deleteReminder')->name('schedule.destroy');
        Route::get('/reports', 'reports')->middleware(EnsureWaterMonitoringSubscription::class)->name('reports.index');
        Route::get('/reports/export', 'exportAuditReport')->middleware(EnsureWaterMonitoringSubscription::class)->name('reports.export');
        Route::get('/reports/view/{reading?}', 'viewReport')->middleware(EnsureWaterMonitoringSubscription::class)->name('reports.view');
        Route::get('/site-locations', 'siteLocations')->name('site-locations');
        Route::get('/site-locations/create', 'createSite')->name('site-locations.create');
        Route::post('/site-locations/check-name', 'checkSiteNameAvailability')->name('site-locations.check-name');
        Route::get('/site-locations/{site}/edit', 'editSite')->name('site-locations.edit');
        Route::get('/site-locations/{site}', 'viewSite')->name('site-locations.view');
        Route::post('/site-locations', 'storeSite')->name('site-locations.store');
        Route::put('/site-locations/{site}', 'updateSite')->name('site-locations.update');
        Route::delete('/site-locations/{site}', 'deleteSite')->name('site-locations.destroy');
        Route::get('/notifications', 'notifications')->name('notifications');
        Route::put('/notifications/read-all', 'markAllNotificationsRead')->name('notifications.read-all');
        Route::put('/notifications/{notification}/read', 'markNotificationRead')->name('notifications.read');
        Route::delete('/notifications/{notification}', 'dismissNotification')->name('notifications.dismiss');
        Route::get('/profile', 'profile')->name('profile');
        Route::put('/profile', 'updateProfile')->name('profile.update');
        Route::get('/settings', 'settings')->name('settings');
        Route::put('/settings', 'updateSettings')->name('settings.update');
        Route::put('/settings/password', 'updatePassword')->name('settings.password');
    });

Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
    Route::get('/contact-messages', [AdminContactMessageController::class, 'index'])->name('contact-messages.index');
    Route::get('/service-requests', [AdminServiceRequestController::class, 'index'])->name('service-requests.index');
    Route::get('/newsletter-subscribers', [AdminNewsletterSubscriberController::class, 'index'])->name('newsletter-subscribers.index');

    Route::controller(AdminDashboardController::class)->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::get('/water-usage', 'waterUsage')->name('water-usage');
        Route::get('/chemical-usage', 'chemicalUsage')->name('chemical-usage');
        Route::get('/compliance', 'compliance')->name('compliance');
        Route::get('/reports', 'reports')->name('reports');
    });

    Route::controller(AdminUserController::class)->prefix('users')->name('users.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{user}/edit', 'edit')->whereNumber('user')->name('edit');
        Route::get('/{user}', 'show')->whereNumber('user')->name('show');
        Route::put('/{user}', 'update')->whereNumber('user')->name('update');
        Route::delete('/{user}', 'destroy')->whereNumber('user')->name('destroy');
    });
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::get('/login', [AdminAuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->middleware('auth:admin')->name('logout');
});


Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
    $modules = [
        ['key' => 'kit-deliveries', 'path' => 'kit-delivery', 'name' => 'kit-delivery'],
        ['key' => 'subscriptions', 'path' => 'subscriptions', 'name' => 'subscriptions'],
        ['key' => 'subscription-plans', 'path' => 'subscription-plans', 'name' => 'subscription-plans'],
        ['key' => 'invoices', 'path' => 'billing', 'name' => 'billing'],
        ['key' => 'partner-labs', 'path' => 'partner-labs', 'name' => 'partner-labs'],
        ['key' => 'technicians', 'path' => 'technicians', 'name' => 'technicians'],
    ];

    foreach ($modules as $module) {
        Route::get('/'.$module['path'], [AdminOperationsController::class, 'index'])
            ->defaults('module', $module['key'])
            ->name($module['name']);
        Route::get('/'.$module['path'].'/create', [AdminOperationsController::class, 'create'])
            ->defaults('module', $module['key'])
            ->name($module['name'].'.create');
        Route::post('/'.$module['path'], [AdminOperationsController::class, 'store'])
            ->defaults('module', $module['key'])
            ->name($module['name'].'.store');
        Route::get('/'.$module['path'].'/{record}/edit', [AdminOperationsController::class, 'edit'])
            ->whereNumber('record')
            ->defaults('module', $module['key'])
            ->name($module['name'].'.edit');
        Route::get('/'.$module['path'].'/{record}', [AdminOperationsController::class, 'show'])
            ->whereNumber('record')
            ->defaults('module', $module['key'])
            ->name($module['name'].'.show');
        Route::put('/'.$module['path'].'/{record}', [AdminOperationsController::class, 'update'])
            ->whereNumber('record')
            ->defaults('module', $module['key'])
            ->name($module['name'].'.update');
        Route::delete('/'.$module['path'].'/{record}', [AdminOperationsController::class, 'destroy'])
            ->whereNumber('record')
            ->defaults('module', $module['key'])
            ->name($module['name'].'.destroy');
    }

    Route::get('/settings', [AdminAccountController::class, 'settings'])->name('settings');
    Route::put('/settings', [AdminAccountController::class, 'updateSettings'])->name('settings.update');
    Route::put('/settings/password', [AdminAccountController::class, 'updatePassword'])->name('settings.password');
    Route::get('/profile', [AdminAccountController::class, 'profile'])->name('profile');
    Route::put('/profile', [AdminAccountController::class, 'updateProfile'])->name('profile.update');
});
