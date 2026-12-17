<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\LoginController; 
use App\Http\Controllers\Customer\UserController ;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Customer\InquiryController as CustomerInquiry; 
use App\Http\Controllers\Admin\InquiryController as AdminInquiry;
use App\Http\Controllers\EsewaController;

Route::get('/',[UserController::class,'homepage']);

Route::group(['prefix'=>'user'],function(){
    Route::group(['middleware'=>'guest'],function(){
        Route::get('loginpage',[LoginController::class,'loginpage'])->name('account.loginpage');
        Route::get('registerpage',[LoginController::class,'registerpage'])->name('account.registerpage'); 
        Route::post('login',[LoginController::class,'login'])->name('account.login');
        Route::post('register',[LoginController::class,'register'])->name('account.register');

    });
    Route::group(['middleware'=>'auth'],function(){
        Route::get('dashboard',[UserController::class,'dashboard'])->name('account.dashboard');
        Route::get('home',[UserController::class,'homepage'])->name('account.homepage'); 
        Route::get('logout',[LoginController::class,'logout'])->name('account.logout'); 
        Route::get('shop',[UserController::class,'shoppage'])->name('account.shoppage');
        Route::get('aboutus',[UserController::class,'aboutuspage'])->name('account.aboutuspage');
        Route::get('contact-us',[UserController::class,'contactuspage'])->name('account.contactuspage');
        Route::post('contact',[UserController::class,'contactus'])->name('account.contact');
        Route::get('/inquiry/start/{cakeId}',[CustomerInquiry::class,'startInquiry'])->name('account.startChat');
        Route::get('/inquiry/{id}/chat',[CustomerInquiry::class,'showChat'])->name('account.showchat');
        Route::post('/inquiry/{id}/message',[CustomerInquiry::class,'sendMessage'])->name('account.sendMessage');
        Route::get('chatlist',[CustomerInquiry::class,'chatlist'])->name('account.chatlist');
        Route::get('/cake/{id}',[UserController::class,'showCake'])->name('account.showcake');
        Route::post('/cake/{id}/PostReview',[Usercontroller::class,'storeReview'])->name('account.storeReview'); 
        Route::get('/cart', [UserController::class, 'cartPage'])->name('account.cart');
        Route::post('/addtoCart/{id}',[UserController::class,'addToCart'])->name('account.addToCart');
        Route::put('/cart/update/{id}', [UserController::class, 'updateCart'])->name('account.cartUpdate');
        Route::delete('/cart/remove/{id}', [UserController::class, 'removeItem'])->name('account.cartremove');
        Route::post('/place/order',[UserController::class,'placeOrder'])->name('account.placeOrder');
        Route::get('/orders/{id}',[UserController::class,'viewOrder'])->name('account.viewOrder');
        Route::get('/my-orders',[UserController::class,'myOrders'])->name('account.myOrders');
        Route::get('/profile',[UserController::class,'profile'])->name('account.profile');
        Route::put('update-profile-info',[UserController::class,'updateInfo'])->name('account.update-info');
        Route::post('update-password',[UserController::class,'updatePass'])->name('account.update-pass');
        Route::get('/payment/esewa/success', [EsewaController::class, 'success'])->name('esewa.success');
        Route::get('/payment/esewa/failure', [EsewaController::class, 'failure'])->name('esewa.failure');

    });
});
Route::group(['prefix'=>'admin'],function(){
    Route::group(['middleware'=>'admin.guest'],function(){
        Route::get('loginpage',[AdminController::class,'loginpage'])->name('admin.loginpage');
        Route::post('login',[AdminController::class,'login'])->name('admin.login'); 
    });
    Route::group(['middleware'=>'admin.auth'],function(){
        Route::get('dashboard',[AdminController::class,'dashboard'])->name('admin.dashboard');
        Route::get('logout',[AdminController::class,'logout'])->name('admin.logout');
        Route::get('cake',[AdminController::class,'cakespage'])->name('admin.cakes');
        Route::get('addCake',[AdminController::class,'addcakepage'])->name('admin.addcakepage');
        Route::post('storecake',[AdminController::class,'storecake'])->name('admin.storecake');
        Route::put('/update/cake/{id}',[AdminController::class,'editcake'])->name('admin.updateCake');
        Route::delete('/delete/cake/{id}',[AdminController::class,'deleteCake'])->name('admin.deleteCake');
        Route::put('/update/category/{id}')->name('admin.updateCategory');
        Route::delete('/delete/category/{id}')->name('admin.deleteCategory');
        Route::get('categories',[AdminController::class,'categoriespage'])->name('admin.Categories');
        Route::get('addCategory',[AdminController::class,'addCategorypage'])->name('admin.addCategorypage');
        Route::post('storecategory',[AdminController::class,'storeCategory'])->name('admin.storeCategory');
        Route::get('/inquiry/{id}/chat',[AdminInquiry::class,'showChat'])->name('admin.showchat');
        Route::post('/inquiry/{id}/chat',[AdminInquiry::class,'sendMessage'])->name('admin.sendMessage');
        Route::get('user-reviews',[AdminController::class,'reviewspage'])->name('admin.reviewspage');
        Route::delete('/delete/review/{id}',[AdminController::class,'deleteReview'])->name('admin.deleteReview');
        Route::get('contactus-messages',[AdminController::class,'contactusMessagePage'])->name('admin.contactus');
        Route::get('cake-inquiries',[AdminInquiry::class,'chatList'])->name('admin.inquiriespage');
        Route::get('orders',[AdminController::class,'orderspage'])->name('admin.orderspage');
        Route::get('/view-order/{id}',[AdminController::class,'viewOrder'])->name('admin.viewOrder');
        Route::post('/order/update-status/{id}',[AdminController::class,'orderStatus'])->name('admin.updateOrderStatus');
        Route::post('/start-chat/{id}',[AdminInquiry::class,'startChat'])->name('admin.StartChat');
    });
});