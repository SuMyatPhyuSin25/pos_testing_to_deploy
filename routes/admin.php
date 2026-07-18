<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\ProfileController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\OrderController as ControllersOrderController;

Route::group( ['prefix'=>'admin', 'middleware'=>'admin'], function(){

    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('admin#dashboard');

    Route::group(['prefix'=>'category'], function(){

        Route::get('list', [CategoryController::class, 'categoryList'])->name('category#list');

        Route::post('create', [CategoryController::class, 'createCategory'])->name('category#create');

        Route::get('delete/{id}', [CategoryController::class, 'deleteCategory'])->name('category#delete');

        Route::get('edit/{id}', [CategoryController::class, 'editCategory'])->name('category#edit');

        Route::post('update/{id}', [CategoryController::class, 'updateCategory'])->name('category#update');
        
        Route::get('update/{id}', [CategoryController::class, 'updateCategory'])->name('category#update');

    });

    Route::group(['prefix'=>'product'], function(){

        Route::get('add', [ProductController::class, 'addProduct'])->name('product#add');

        Route::post('create', [ProductController::class, 'createProduct'])->name('product#create');

        Route::get('list/{action?}', [ProductController::class, 'productList'])->name('product#list');

        Route::get('delete/{id}', [ProductController::class, 'deleteProduct'])->name('product#delete');

        Route::get('edit/{id}', [ProductController::class, 'editProduct'])->name('product#edit');

        Route::post('update', [ProductController::class, 'updateProduct'])->name('product#update');

        Route::get('detail/{id}', [ProductController::class, 'detailProduct'])->name('product#detail');
    
    });

    Route::group(['prefix'=>'profile'], function(){

        Route::get('change/password', [ProfileController::class, 'changePasswordPage'])->name('profile#change#password');

        Route::post('change/password', [ProfileController::class, 'changePassword'])->name('profile#change#profile');

        Route::get('edit', [ProfileController::class, 'editProfile'])->name('edit#profile');

        Route::post('update', [ProfileController::class, 'updateProfile'])->name('profile#update');
    });

    // Route::get('new/admin', function(){

    //     return "add new admin";

    // })->name('addNewAdmin')->middleware('superadmin');


    Route::group(['middleware'=>'superadmin', 'prefix'=>'account'], function(){

        Route::get('create/admin', [AdminController::class, 'createAdminPage'])->name('addNewAdminPage');
        Route::post('create/admin', [AdminController::class, 'createAdmin'])->name('addNewAdmin');
        Route::get('admin/list', [AdminController::class, 'adminList'])->name('account#adminList');
        Route::get('admin/delete{id}', [AdminController::class, 'deleteAdminAccount'])->name('account#delete');
        Route::get('user/list', [AdminController::class, 'userList'])->name('account#userList');
        Route::get('user/delete/{id}', [AdminController::class,'deleteUserAccount'])->name('userAccount#delete');

        // Route::prefix('payment', function(){
        //     Route::post('createPayment', [PaymentController::class, 'createPayment'])->name('payment#create');
        //    Route::get('createPayment', [PaymentController::class, 'showCreatePaymentForm'])->name('payment#form');


        // });
      
        
    });

    Route::group(['middleware'=>'superadmin', 'prefix'=>'payment'], function(){

          Route::post('createPayment', [PaymentController::class, 'createPayment'])->name('payment#create');
           Route::get('createPayment', [PaymentController::class, 'showCreatePaymentForm'])->name('payment#form');


    });

    Route::group([ 'prefix'=>'order'], function(){

    Route::get('orderList', [OrderController::class, 'orderList'])->name('order#List');

    Route::get('orderDetail/{orderCode}', [OrderController::class, 'orderDetail'])->name('orderDetail');

    Route::get('orderReject', [OrderController::class, 'orderReject'])->name('orderReject');
    Route::get('orderStatusChange', [OrderController::class, 'orderStatusChange'])->name('orderStatusChange');
    Route::get('orderConfirm', [OrderController::class, 'orderConfirm'])->name('orderConfirm');




    });

    
    Route::group(['prefix'=> 'sale'], function(){

     Route::get('saleInfo', [OrderController::class, 'saleInfo'])->name('saleInfo');
    });

    
 
});