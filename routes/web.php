<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth;
use App\Http\Controllers\Publics;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;

/*
  |--------------------------------------------------------------------------
  | Web Routes
  |--------------------------------------------------------------------------
  |
  | Here is where you can register web routes for your application. These
  | routes are loaded by bootstrap/app.php within a group which
  | contains the "web" middleware group. Now create something great!
  |
 */

/* Public Routes */
// home page
Route::get('/', [Publics\HomeController::class, 'index']);
Route::get('{locale}', [Publics\HomeController::class, 'index'])
        ->where('locale', implode('|', Config::get('app.locales')));

// open one product
Route::get('{any}-{id}', [Publics\ProductsController::class, 'productPreview'])->where('id', '[\d+]+')->where('any', '(.*)');
Route::get('{locale}/{any}-{id}', [Publics\ProductsController::class, 'productPreview'])
        ->where('locale', implode('|', Config::get('app.locales')))->where('id', '[\d+]+')->where('any', '(.*)');

// open all products
Route::get('products', [Publics\ProductsController::class, 'index']);
Route::get('{locale}/products', [Publics\ProductsController::class, 'index'])
        ->where('locale', implode('|', Config::get('app.locales')));

// open all products with categorie
Route::get('category/{category}', [Publics\ProductsController::class, 'index'])->where('category', '(.*)');
Route::get('{locale}/category/{category}', [Publics\ProductsController::class, 'index'])
        ->where('locale', implode('|', Config::get('app.locales')))->where('category', '(.*)');


// checkout please
Route::get('checkout', [Publics\CheckoutController::class, 'index']);
Route::get('{locale}/checkout', [Publics\CheckoutController::class, 'index'])
        ->where('locale', implode('|', Config::get('app.locales')));

// checkout post req
Route::post('checkout', [Publics\CheckoutController::class, 'setOrder']);
Route::post('{locale}/checkout', [Publics\CheckoutController::class, 'setOrder'])
        ->where('locale', implode('|', Config::get('app.locales')));

// open contacts
Route::get('contacts', [Publics\ContactsController::class, 'index']);
Route::get('{locale}/contacts', [Publics\ContactsController::class, 'index'])
        ->where('locale', implode('|', Config::get('app.locales')));

// send message from contacts
Route::post('contacts', [Publics\ContactsController::class, 'sendMessage']);
Route::post('{locale}/contacts', [Publics\ContactsController::class, 'sendMessage'])
        ->where('locale', implode('|', Config::get('app.locales')));

// save fast order
Route::post('fast-order', [Publics\CheckoutController::class, 'setFastOrder']);
Route::post('{locale}/fast-order', [Publics\CheckoutController::class, 'setFastOrder'])
        ->where('locale', implode('|', Config::get('app.locales')));

// add product to cart from add button (ajax)
Route::post('addProduct', [Publics\CartController::class, 'addProduct']);
// get products and cart html
Route::post('getGartProducts', [Publics\CartController::class, 'renderCartProductsWithHtml']);
// get products and cart html
Route::post('removeProductQuantity', [Publics\CartController::class, 'removeProductQuantity']);
// get products and cart html for checkout page
Route::post('getProductsForCheckoutPage', [Publics\CartController::class, 'getProductsForCheckoutPage']);
// remove product from cart
Route::post('removeProduct', [Publics\CartController::class, 'removeProduct']);



/* Administration Routes */
Route::middleware(['auth'])->group(function () { // check for autherization
    Route::get('admin', [Admin\DashboardController::class, 'index']);
    Route::get('{locale}/admin', [Admin\DashboardController::class, 'index'])
            ->where('locale', implode('|', Config::get('app.locales')));
//////////////
    Route::get('admin/publish', [Admin\PublishController::class, 'index'])->where('locale', implode('|', Config::get('app.locales')));
    Route::get('{locale}/admin/publish', [Admin\PublishController::class, 'index']);
//////////////
    Route::get('admin/edit/pruduct/{number}', [Admin\PublishController::class, 'index'])->where('locale', implode('|', Config::get('app.locales')));
    Route::get('{locale}/admin/edit/pruduct/{number}', [Admin\PublishController::class, 'index']);
//////////////
    Route::post('admin/publish', [Admin\PublishController::class, 'setProduct'])->where('locale', implode('|', Config::get('app.locales')));
    Route::post('{locale}/admin/publish', [Admin\PublishController::class, 'setProduct']);
//////////////
    Route::post('admin/edit/pruduct/{number}', [Admin\PublishController::class, 'setProduct'])->where('locale', implode('|', Config::get('app.locales')));
    Route::post('{locale}/admin/edit/pruduct/{number}', [Admin\PublishController::class, 'setProduct']);
//////////////
    Route::get('admin/products', [Admin\ProductsController::class, 'index'])->where('locale', implode('|', Config::get('app.locales')));
    Route::get('{locale}/admin/products', [Admin\ProductsController::class, 'index']);
//////////////
    Route::get('admin/categories', [Admin\ProductsCategoryController::class, 'index'])->where('locale', implode('|', Config::get('app.locales')));
    Route::get('{locale}/admin/categories', [Admin\ProductsCategoryController::class, 'index']);
//////////////
    Route::post('admin/categories', [Admin\ProductsCategoryController::class, 'setCategory'])->where('locale', implode('|', Config::get('app.locales')));
    Route::post('{locale}/admin/categories', [Admin\ProductsCategoryController::class, 'setCategory']);
//////////////
    Route::post('admin/categories/{number}', [Admin\ProductsCategoryController::class, 'setCategory'])->where('locale', implode('|', Config::get('app.locales')));
    Route::post('{locale}/admin/categories/{number}', [Admin\ProductsCategoryController::class, 'setCategory']);
//////////////
    Route::get('admin/delete/product/{number}', [Admin\ProductsController::class, 'deleteProduct'])->where('locale', implode('|', Config::get('app.locales')));
    Route::get('{locale}/admin/delete/product/{number}', [Admin\ProductsController::class, 'deleteProduct']);
//////////////
    Route::get('admin/delete/categories', [Admin\ProductsCategoryController::class, 'deleteCategories'])->where('locale', implode('|', Config::get('app.locales')));
    Route::get('{locale}/admin/delete/categories', [Admin\ProductsCategoryController::class, 'deleteCategories']);
//////////////
    Route::get('admin/users', [Admin\UsersController::class, 'index'])->where('locale', implode('|', Config::get('app.locales')));
    Route::get('{locale}/admin/users', [Admin\UsersController::class, 'index']);
//////////////
    Route::post('admin/users', [Admin\UsersController::class, 'setUser'])->where('locale', implode('|', Config::get('app.locales')));
    Route::post('{locale}/admin/users', [Admin\UsersController::class, 'setUser']);
//////////////
    Route::get('admin/carousel', [Admin\CarouselController::class, 'index'])->where('locale', implode('|', Config::get('app.locales')));
    Route::get('{locale}/admin/carousel', [Admin\CarouselController::class, 'index']);
//////////////
    Route::post('admin/carousel', [Admin\CarouselController::class, 'setSlider'])->where('locale', implode('|', Config::get('app.locales')));
    Route::post('{locale}/admin/carousel', [Admin\CarouselController::class, 'setSlider']);
//////////////
    Route::get('admin/delete/user/{userId}', [Admin\UsersController::class, 'deleteUser'])->where('locale', implode('|', Config::get('app.locales')));
    Route::get('{locale}/admin/delete/user/{userId}', [Admin\UsersController::class, 'deleteUser']);
//////////////
    Route::get('admin/delete/slider/{id}', [Admin\CarouselController::class, 'deleteSlider'])->where('locale', implode('|', Config::get('app.locales')));
    Route::get('{locale}/admin/delete/slider/{id}', [Admin\CarouselController::class, 'deleteSlider']);
//////////////
    Route::get('admin/orders', [Admin\OrdersController::class, 'index'])->where('locale', implode('|', Config::get('app.locales')));
    Route::get('{locale}/admin/orders', [Admin\OrdersController::class, 'index']);
//////////////
    Route::get('admin/fast/ord/is/viewed/{id}', [Admin\OrdersController::class, 'markFastOrder'])->where('locale', implode('|', Config::get('app.locales')));
    Route::get('{locale}/admin/fast/ord/is/viewed/{id}', [Admin\OrdersController::class, 'markFastOrder']);
//////////////
    Route::post('admin/removeGalleryImage', [Admin\PublishController::class, 'removeGalleryImage']);
//////////////
    Route::post('admin/changeOrderStatus', [Admin\OrdersController::class, 'changeStatus']);
});

// Authentication Routes...
Route::get('login', [Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [Auth\LoginController::class, 'login']);
Route::get('logout', [Admin\UsersController::class, 'logout']);

// Password Reset Routes...
Route::post('password/email', [Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset', [Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/reset', [Auth\ResetPasswordController::class, 'reset']);
Route::get('password/reset/{token}', [Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
