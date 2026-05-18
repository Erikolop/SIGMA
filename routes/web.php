<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\auth\AuthController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ActivitylogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;

/*
|--------------------------------------------------------------------------
| Web Routes - SIGMA Project
|--------------------------------------------------------------------------
*/

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/', fn() => redirect()->route('login'));

    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard (role-based redirect)
    Route::get('/dashboard', [StaffController::class, 'dashboard'])->name('viewDashboard');

    // Item routes (accessible by both Admin & Staff)
    Route::get('/items',              [ItemController::class, 'Item'])->name('Item');
    Route::post('/items/add',         [ItemController::class, 'addItems'])->name('addItems');
    Route::post('/items/edit/{id}',   [ItemController::class, 'editItem'])->name('editItem');
    Route::post('/items/delete/{id}', [ItemController::class, 'deleteItem'])->name('deleteItem');
    Route::post('/items/bulk-delete', [ItemController::class, 'bulkDeleteItems'])->name('bulkDeleteItems');

    // Staff routes
    Route::get('/staff/dashboard',        [StaffController::class, 'dashboard'])->name('staffDashboard');
    Route::get('/staff/item-management',  [StaffController::class, 'itemManagement'])->name('staffItemManagement');
    Route::post('/staff/item-process',    [StaffController::class, 'itemProcess'])->name('itemProcess');
    Route::get('/staff/activity-log',     [StaffController::class, 'activityLog'])->name('staffActivityLog');

    // Admin-only routes
    Route::middleware('admin')->group(function () {

        // Admin Dashboard
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('adminDashboard');

        // Staff Management
        Route::get('/admin/staff-management',        [AdminController::class, 'staffManagement'])->name('staffManagement');
        Route::post('/admin/staff/add',              [AdminController::class, 'addStaff'])->name('addStaff');
        Route::post('/admin/staff/edit/{id}',        [AdminController::class, 'editStaff'])->name('editStaff');
        Route::post('/admin/staff/delete/{id}',      [AdminController::class, 'deleteStaff'])->name('deleteStaff');
        Route::post('/admin/staff/bulk-delete',      [AdminController::class, 'bulkDeleteStaff'])->name('bulkDeleteStaff');

        // Category Management
        Route::get('/admin/category-management',              [CategoryController::class, 'categoryManagement'])->name('categoryManagement');
        Route::post('/admin/category/add',                    [CategoryController::class, 'addCategory'])->name('addCategory');
        Route::post('/admin/category/edit/{id}',              [CategoryController::class, 'editCategory'])->name('editCategory');
        Route::post('/admin/category/delete/{id}',            [CategoryController::class, 'deleteCategory'])->name('deleteCategory');
        Route::post('/admin/category/bulk-delete',            [CategoryController::class, 'bulkDeleteCategories'])->name('bulkDeleteCategories');

        // Category Detail
        Route::get('/admin/category/{id}/detail',             [CategoryController::class, 'detailCategory'])->name('detailCategory');
        Route::post('/admin/category/{categoryId}/item/edit/{id}', [CategoryController::class, 'editItemFromDetail'])->name('editItemFromDetail');

        // Item Management (Admin)
        Route::get('/admin/item-management', [ItemController::class, 'Item'])->name('adminItemManagement');

        // Activity Log (Admin)
        Route::get('/admin/activity-log', [ActivitylogController::class, 'activitylog'])->name('adminActivityLog');
    });
});
