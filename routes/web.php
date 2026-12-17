<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\FrontController;
use App\Http\Controllers\Web\AdminController;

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

Route::match(['GET','POST'],'/',[FrontController::class,'login'])->name('login');
Route::match(['GET','POST'],'/signup',[FrontController::class,'signup'])->name('signup');
Route::post('logout',[FrontController::class,'logout'])->name('logout');
Route::match(['get','post'], 'change-password',[AdminController::class,'changePassword'])->name('change-password');
Route::group(['middleware' => ['auth', 'admin']], function(){
    Route::prefix('admin')->group(function () {
        Route::get('/', [AdminController::class,'dashboard']);
        Route::get('{model}/', [AdminController::class,'view'])->name('view');
        Route::post('delete/{model}/{id}/', [AdminController::class,'delete'])->name('delete');
        Route::post('edit/{model}/{id}/', [AdminController::class,'edit'])->name('edit');
        Route::get('view-pdf/{model}/{id}/', [AdminController::class,'viewPdf'])->name('view-pdf');
        Route::match(['GET','POST'],'add/card/',[AdminController::class,'addCard'])->name('addCard');

    });

});

Route::group(['middleware' => ['auth']], function(){
    Route::get('/user/dashboard',[FrontController::class,'userDashboard']);
    Route::get('/user/card',[FrontController::class,'userView'])->name('userView');
    Route::match(['GET','POST'],'user/add/card/',[AdminController::class,'addCard'])->name('userAddCard');
    Route::post('user/delete/{model}/{id}/', [AdminController::class,'delete'])->name('cardDelete');
    Route::get('user/view-pdf/{model}/{id}/', [AdminController::class,'viewPdf'])->name('user-view-pdf');

});
