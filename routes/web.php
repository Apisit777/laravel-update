<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductImageController;
use App\Http\Controllers\ProductOtherController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Tool\ToolController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Login
Route::get('/register', [AuthController::class, 'register']);
Route::post('/register', [AuthController::class, 'registerPost'])->name('register');
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/checkLogin', [AuthController::class, 'checkLogin'])->name('checkLogin');
Route::get('/post', [AuthController::class, 'index'])->name('post');

// Users login
// Route::get('/api_bypass_login_user', [AuthController::class, 'apiByPassLoginUser'])->name('api_bypass_login_user');
Route::post('/api_bypass_login_user', [AuthController::class, 'apiByPassLoginUser'])->name('api_bypass_login_user');
// By pass login for developer
Route::get('/api_bypass_login', [AuthController::class, 'apiByPassLogin'])->name('api_bypass_login');

// Switch role
Route::get('/switch_role', [HomeController::class, 'role'])->name('switch_role');
Route::post('/role_bypass', [HomeController::class, 'roleByPass'])->name('role_bypass');

Route::get('search_school', [HomeController::class, 'index']);
Route::post('search_school', [HomeController::class, 'search_school'])->name('search_school');

Route::get('images', [ProductImageController::class, 'index'])->name('images');
Route::post('images_upload', [ProductImageController::class, 'store'])->name('images_upload');

Route::get('/', function () {
    return view('welcome');
});


// ====================================================================================================================================

// Route::middleware('auth')->group(function() {
Route::group(['middleware' => ['auth', 'check.permission']], function () {

    Route::get('/pd_other', [ProductOtherController::class, 'index'])->name('pd_other_index');
    Route::get('/product_line', [ProductOtherController::class, 'productLine'])->name('product_line');
    Route::get('/product_type', [ProductOtherController::class, 'productType'])->name('product_type');
    Route::get('/product_Other_category', [ProductOtherController::class, 'productOtherCategory'])->name('product_Other_category');

    // Main Menu Js
    Route::group(['prefix' => 'js', 'as' => 'js.'], function () {
        // productLine
        Route::get('/manage_product_line', [ToolController::class, 'manageProductLine'])->name('manage_product_line');
        Route::post('/product_line_check_id', [ToolController::class, 'productLineCheckId'])->name('product_line_check_id');
        Route::post('/product_line_check_name', [ToolController::class, 'productLineCheckName'])->name('product_line_check_name');
        Route::post('/list_product_line', [ToolController::class, 'listProductLine'])->name('list_product_line');
        // productType
        Route::get('/manage_product_type', [ToolController::class, 'manageProductType'])->name('manage_product_type');
    });

// Logout
    Route::get('/logout', [AuthController::class, 'apiByPassLogout'])->name('logout');
});
