<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PriceReportReviewController;
use App\Http\Controllers\PriceReportController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssistantController;

Route::get('/assistant', [AssistantController::class, 'index'])->name('assistant.index');
Route::post('/assistant/ask', [AssistantController::class, 'ask'])->name('assistant.ask');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

Route::get('/reports/create', [PriceReportController::class, 'create'])->name('reports.create');
Route::post('/reports', [PriceReportController::class, 'store'])->name('reports.store');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/catalog', [CategoryController::class, 'index'])->name('catalog.index');
    Route::post('/categories', [CategoryController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroyCategory'])->name('categories.destroy');
    Route::post('/products', [CategoryController::class, 'storeProduct'])->name('products.store');
    Route::patch('/products/{product}/price', [CategoryController::class, 'updateProductPrice'])->name('products.price.update');

    Route::get('/reports', [PriceReportReviewController::class, 'index'])->name('reports.index');
    Route::post('/reports/{report}/approve', [PriceReportReviewController::class, 'approve'])->name('reports.approve');
    Route::post('/reports/{report}/reject', [PriceReportReviewController::class, 'reject'])->name('reports.reject');
});