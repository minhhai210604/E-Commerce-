<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\UserController;
use App\Http\Controllers\Frontend\LoginController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\AccountController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\AjaxController;
use App\Http\Controllers\MailController;


Route::get('/', function () {
    return view('welcome');
});
Route::get('/test',[MailController::class,'index']);

// Route::get('admin/dashboard', [DashboardController::class, 'index']);
// Route::get('admin/profile', [UserController::class, 'index']);

Auth::routes();
Route::group([
    'prefix'=>'frontend',
    'middleware'=>['member']
], function(){
    // Route::get('/home', [App\Http\Controllers\Frontend\HomeController::class, 'index'])->name('home');
    Route::get('/register', [UserController::class, 'index']);
    Route::post('/register', [UserController::class, 'insert']);
    Route::get('/login', [LoginController::class, 'index'])->name('frontend.login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::group([
    'prefix'=>'frontend',
], function(){  
    Route::get('/home', [HomeController::class, 'home']);
    Route::post('/logout', function () {
        Auth::logout();
        return redirect()->route('frontend.login');
    })->name('frontend.logout');

    Route::get('/forget-password',[UserController::class,'showForgetPass']);
    Route::post('/forget-password',[UserController::class,'forgetPass']);
    Route::get('/reset-password',[UserController::class,'showResetForm']);
    Route::post('/reset-password',[UserController::class,'resetPassword']);


    Route::post('/blog/rate/ajax',[BlogController::class,'rate'])->middleware('auth');
    Route::post('/blog/cmt/ajax',[BlogController::class,'comment']);

    Route::get('/blog',[BlogController::class,'index'])->name('frontend.blog');
    Route::get('/blog-detail/{id}',[BlogController::class,'detail']);
    Route::get('/blog-detail/{id}',[BlogController::class,'show'])->name('frontend.blog-detail');

    Route::get('/product-detail/{id}',[ProductController::class,'show']);

    Route::post('/get-cart-id',[AjaxController::class,'getCartId'])->name('get-cart-id');
    Route::get('/cart',[CartController::class,'index']);
    Route::post('/updateCart',[CartController::class,'updateCart'])->name('updateCart');
    Route::get('/checkout',[CartController::class,'showCheckout']);
    Route::post('/order', [CartController::class, 'order'])->name('frontend.order');

    Route::post('/search', [ProductController::class, 'searchProduct'])->name('frontend.search');
    
    Route::get('/search-advance', [ProductController::class, 'viewSearchAdvance']);
    Route::post('/search-advance', [ProductController::class, 'searchAdvance'])->name('frontend.search-advance');
    Route::post('/search-price-range', [ProductController::class, 'searchPriceRange'])->name('search-price-range');

});

Route::group([
    'prefix'=>'frontend',
    'middleware'=>['memberIsLogin']
], function(){

    Route::get('/account/update',[AccountController::class, 'index'])->name('frontend.update-profile');
    Route::post('/account/update',[AccountController::class, 'update']);

    Route::get('/account/my-product',[AccountController::class, 'viewMyProduct']);
    Route::get('/account/add-product',[AccountController::class, 'viewAddProduct']);
    Route::post('/account/add-product',[AccountController::class, 'addProduct']);
    Route::get('/account/edit-product/{id}',[AccountController::class, 'editProduct']);
    Route::post('/account/edit-product/{id}',[AccountController::class, 'updateProduct']);
    Route::get('/account/delete-product/{id}',[AccountController::class, 'delete']);
});


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
// Route::get('/home', [App\Http\Controllers\Frontend\HomeController::class, 'index'])->name('home');

Route::group([
    'prefix'=>'admin',
    'middleware'=>['admin']
], function(){
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/profile', [AdminUserController::class, 'index']);
    Route::post('/profile', [AdminUserController::class, 'update']);
    
    Route::get('/country', [CountryController::class, 'index']);
    Route::get('/add-country', [CountryController::class, 'add']);
    Route::post('/add-country', [CountryController::class, 'insert']);
    Route::get('country/delete/{id}', [CountryController::class, 'delete']);

    Route::get('/brand', [BrandController::class, 'index']);
    Route::get('/add-brand', [BrandController::class, 'add']);
    Route::post('/add-brand', [BrandController::class, 'insert']);
    Route::get('brand/delete/{id}', [BrandController::class, 'delete']);

    Route::get('/category', [CategoryController::class, 'index']);
    Route::get('/add-category', [CategoryController::class, 'add']);
    Route::post('/add-category', [CategoryController::class, 'insert']);
    Route::get('category/delete/{id}', [CategoryController::class, 'delete']);
    
    Route::get('/list_blog', [AdminBlogController::class, 'index']);
    Route::get('/add_blog', [AdminBlogController::class, 'add']);
    Route::post('/add_blog', [AdminBlogController::class, 'insert']);
    Route::get('/edit_blog/{id}', [AdminBlogController::class, 'edit']);
    Route::post('/edit_blog/{id}', [AdminBlogController::class, 'update']);
    Route::get('/delete_blog/{id}', [AdminBlogController::class, 'delete']);

    Route::get('/user-management',[AdminController::class, 'index']);
    Route::get('/user-management/edit/{id}',[AdminController::class, 'showEditUser']);
    Route::post('/user-management/edit/{id}',[AdminController::class, 'editUser']);
    Route::get('/user-management/delete/{id}',[AdminController::class, 'delete']);
});

