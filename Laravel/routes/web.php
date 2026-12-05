<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CategoryController;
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

Route::group(['middleware' => ['web', 'categories']], function () {
    // Главная страница
    Route::get('/', function () {
        $promotions = \App\Promotion::all();

        return view('lists.index', compact('promotions'));
    });

    // Страницы "О нас" и "Помощь"
    Route::get('/lists/about', function () {
        return view('lists.about');
    })->name('about');

    Route::get('/lists/help', function () {
        return view('lists.help');
    })->name('help');

    // Акции
    Route::get('/promotions/{slug}', [PromoController::class, 'show'])->name('promo.show');

    // Аутентификация
    Route::get('/register', function () {
        return view('guest/register');
    })->name('register');

    Route::post('/registration', [AuthController::class, 'registration'])->name('registration');

    Route::get('/auth', function () {
        return view('guest/login');
    })->name('auth');

    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Профиль пользователя
    Route::get('/profile', [UserController::class, 'index'])->name('profile');
    Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('client.edit-profile');
    Route::post('/profile/update', [UserController::class, 'updateProfile'])->name('client.update-profile');

    Route::get('/client/change-password', [UserController::class, 'showChangePasswordForm'])->name('client.change-password');
    Route::post('/client/update-password', [UserController::class, 'updatePassword'])->name('client.update-password');

    // Каталог
    Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
    Route::get('/catalog/new-catalog', function () {
        return view('catalog.new-catalog');
    });
    Route::get('/catalog/{slug}', [CatalogController::class, 'category'])->name('catalog.category');
    Route::get('/catalog/{categorySlug}/{slug}', [CatalogController::class, 'showProduct'])->name('catalog.showProduct');

    // Корзина
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

    // Оформление заказа
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/place', [CheckoutController::class, 'place'])->name('checkout.place');
    Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');

    //Поиск
    Route::get('/search', [SearchController::class, 'index'])->name('search');
    // Категории
    Route::resource('categories', CategoryController::class);

    // Товары
    Route::resource('products', ProductController::class);
    // Админка
    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.index')
        ->middleware(['auth', 'admin']);

    // Администрирование
    Route::group(['middleware' => ['auth', 'admin']], function () {
        Route::get('/catalog/add-category', [CatalogController::class, 'showAddCategoryForm'])->name('catalog.addCategoryForm');
        Route::post('/catalog/add-category', [CatalogController::class, 'addCategory'])->name('catalog.addCategory');
        Route::post('/catalog/delete-category/{id}', [CatalogController::class, 'deleteCategory'])->name('catalog.deleteCategory');

        Route::get('/product/add-product', [ProductController::class, 'showAddProductForm'])->name('product.addProductForm');
        Route::post('/product/add-product', [ProductController::class, 'addProduct'])->name('product.addProduct');
        Route::post('/product/delete-product/{id}', [ProductController::class, 'deleteProduct'])->name('product.deleteProduct');
    });

    // Карта сайта
    Route::get('/sitemap.xml', function () {
        return response()->view('sitemap.xml')->header('Content-Type', 'application/xml');
    });
});



