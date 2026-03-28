<?php

use App\Http\Controllers\backend\AgentController as BackendAgentController;
use App\Http\Controllers\backend\AuthController as BackendAuthController;
use App\Http\Controllers\backend\AgentWorkflowController as BackendAgentWorkflowController;
use App\Http\Controllers\backend\CustomerController as BackendCustomerController;
use App\Http\Controllers\backend\DashboardController;
use App\Http\Controllers\backend\OrderController as BackendOrderController;
use App\Http\Controllers\backend\PropertyController as BackendPropertyController;
use App\Http\Controllers\backend\ReportController as BackendReportController;
use App\Http\Controllers\backend\TransactionController as BackendTransactionController;
use App\Http\Controllers\backend\UserManagementController as BackendUserManagementController;
use App\Http\Controllers\frontend\AboutController;
use App\Http\Controllers\frontend\AgentController;
use App\Http\Controllers\frontend\BlogController;
use App\Http\Controllers\frontend\ContactController;
use App\Http\Controllers\frontend\FHomeController;
use App\Http\Controllers\frontend\PropertyController;
use App\Http\Controllers\frontend\UserPropertyFlowController;
use App\Http\Controllers\frontend\AuthController as FrontendAuthController;
use Illuminate\Support\Facades\Route;

# Authentication
Route::controller(BackendAuthController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login');
    Route::post('/logout', 'logout')->name('logout');
});

#home
Route::controller(FHomeController::class)->group(function () {
    Route::get('/', 'index')->name('home.index');
});
#about
Route::controller(AboutController::class)->group(function () {
    Route::get('/about', 'index')->name('about.index');
});
#agents
Route::controller(AgentController::class)->group(function () {
    Route::get('/agents', 'index')->name('agent.index');
    Route::get('/agents/{agent}', 'show')->name('agent.show');
    Route::post('/agents/{agent}/contact', 'contact')->name('agent.contact');
});
#blog
Route::controller(BlogController::class)->group(function () {
    Route::get('/blog', 'index')->name('blog.index');
});
#contact
Route::controller(ContactController::class)->group(function () {
    Route::get('/contact', 'index')->name('contact.index');
});
#property
Route::controller(PropertyController::class)->group(function () {
    Route::get('/properties', 'index')->name('properties.index');
    Route::get('/properties/{property}', 'detail')->name('properties.detail');
    Route::post('/properties/{property}/inquiry', 'submitInquiry')->name('properties.inquiry.store');
});

Route::middleware('auth')->controller(UserPropertyFlowController::class)->group(function () {
    Route::post('/properties/{property}/favorite', 'toggleFavorite')->name('properties.favorite.toggle');
    Route::post('/properties/{property}/schedule-viewing', 'scheduleViewing')->name('properties.viewing.store');
    Route::post('/properties/{property}/order', 'submitOrder')->name('properties.order.store');
    Route::get('/favorites', 'favorites')->name('favorites.index');
});

# Customer Authentication
Route::controller(FrontendAuthController::class)->group(function () {
    Route::get('/customer/login', 'showLoginForm')->name('customer.login');
    Route::post('/customer/login', 'login')->name('customer.login.submit');
    Route::get('/customer/register', 'showRegisterForm')->name('customer.register');
    Route::post('/customer/register', 'register')->name('customer.register.submit');
    Route::get('/agent/register', 'showAgentRegisterForm')->name('agent.register');
    Route::post('/agent/register', 'registerAgent')->name('agent.register.submit');
    Route::post('/customer/logout', 'logout')->name('customer.logout');
});

// === End of Frontend ===

// === Backend Routes ===
Route::middleware('auth')->group(function () {
    #dashboard
    Route::controller(DashboardController::class)->group(function () {
        Route::get('/dashboard', 'index')->name('dashboard.index');
    });

    #property
    Route::controller(BackendPropertyController::class)->prefix('admin')->middleware('role:super-admin,admin,agent')->group(function () {
        Route::get('/property', 'index')->name('admin.property.index');
        Route::get('/property/create', 'create')->name('admin.property.create');
        Route::post('/property/store', 'store')->name('admin.property.store');
        Route::get('/property/edit/{id}', 'edit')->name('admin.property.edit');
        Route::put('/property/update/{id}', 'update')->name('admin.property.update');
        Route::get('/property/delete/{id}', 'destroy')->name('admin.property.delete');
    });

    Route::controller(BackendPropertyController::class)->prefix('admin')->middleware('role:super-admin,admin')->group(function () {
        Route::get('/properties/approvals', 'approvals')->name('admin.listings.approvals');
        Route::patch('/properties/{property}/status', 'updateStatus')->name('admin.listings.status');
    });

    Route::controller(BackendUserManagementController::class)->prefix('admin')->middleware('role:super-admin,admin')->group(function () {
        Route::get('/users', 'index')->name('admin.users.index');
    });

    Route::controller(BackendReportController::class)->prefix('admin')->middleware('role:super-admin,admin')->group(function () {
        Route::get('/reports', 'index')->name('admin.reports.index');
    });

    #agents
    Route::controller(BackendAgentController::class)->prefix('admin')->middleware('role:super-admin,admin')->group(function () {
        Route::get('/agents', 'index')->name('admin.agent.index');
        Route::get('/agents/create', 'create')->name('admin.agent.create');
        Route::post('/agents', 'store')->name('admin.agent.store');
        Route::get('/agents/{agent}/edit', 'edit')->name('admin.agent.edit');
        Route::put('/agents/{agent}', 'update')->name('admin.agent.update');
        Route::delete('/agents/{agent}', 'destroy')->name('admin.agent.destroy');
    });

    #customers
    Route::controller(BackendCustomerController::class)->prefix('admin')->middleware('role:super-admin,admin')->group(function () {
        Route::get('/customers', 'index')->name('admin.customer.index');
        Route::get('/customers/create', 'create')->name('admin.customer.create');
    });

    #orders
    Route::controller(BackendOrderController::class)->prefix('admin')->middleware('role:super-admin,admin,agent')->group(function () {
        Route::get('/orders', 'index')->name('admin.order.index');
    });

    Route::controller(BackendAgentWorkflowController::class)->prefix('agent')->middleware('role:agent')->group(function () {
        Route::get('/inquiries', 'inquiries')->name('agent.inquiries.index');
        Route::patch('/inquiries/{inquiry}/status', 'updateInquiryStatus')->name('agent.inquiries.status');
        Route::get('/viewings', 'scheduleViewings')->name('agent.viewings.index');
        Route::post('/viewings', 'storeViewing')->name('agent.viewings.store');
        Route::get('/deals', 'deals')->name('agent.deals.index');
    });

    #transactions
    Route::controller(BackendTransactionController::class)->prefix('admin')->middleware('role:super-admin,admin')->group(function () {
        Route::get('/transactions', 'index')->name('admin.transaction.index');
    });
});
