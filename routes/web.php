<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaunchController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes([
    'register' => false, // Enable registration routes
    'reset' => false,    // Enable password reset routes
    'verify' => false,  // Disable email verification routes
    'forgot' => false,  // Disable forgot password routes

]);

Route::get('/home', [HomeController::class, 'index'])->name('home');


Route::middleware('auth')->group(function(){
    Route::get('/idms', function () {
        return view('idms.idms');
    })->name('idms');

    Route::get('/hams', function () {
        return view('hams.hams');
    })->name('hams');

    Route::get('/launch/{url}',[LaunchController::class,'launch'])->name('launch');


    // Role Routes
    Route::group(['as'=>'role.','prefix'=>'role/'], function(){
        Route::get('/', [RoleController::class, 'index'])->name('index');
        Route::get('create', [RoleController::class, 'create'])->name('create');
        Route::post('store', [RoleController::class, 'store'])->name('store');
        Route::get('edit/{id}', [RoleController::class, 'edit'])->name('edit');
        Route::put('update/{id}', [RoleController::class, 'update'])->name('update');
        Route::post('delete', [RoleController::class, 'delete'])->name('delete');
    });

    // User Routes
    Route::group(['as'=>'user.','prefix'=>'user/'], function(){
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::post('store-or-update', [UserController::class, 'store_or_update_data'])->name('store.or.update');
        Route::post('view', [UserController::class, 'view'])->name('view');
        Route::post('edit', [UserController::class, 'edit'])->name('edit');
        Route::post('update', [UserController::class, 'update'])->name('update');
        Route::post('delete', [UserController::class, 'delete'])->name('delete');
        Route::post('bulk-delete', 'UserController@bulk_delete')->name('bulk.delete');
    });

});
