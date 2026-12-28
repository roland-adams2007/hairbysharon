
<?php

use App\Http\Controllers\LoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('marketing.index');
});

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/', function () {
        return redirect()->route('admin.login');
    })->name('index');

    Route::middleware('guest')->group(function () {
        Route::view('/login', 'admin.auth.login')->name('login');

        Route::post('/login', [LoginController::class, 'login'])
            ->middleware('throttle:login')
            ->name('login.submit');
    });

    Route::middleware(['auth', 'can:admin'])->group(function () {
        Route::view('/dashboard', 'admin.dashboard')->name('dashboard');

        Route::view('/orders', 'admin.orders.index')->name('orders');

        Route::view('/orders/{id}', 'admin.orders.show')
            ->whereNumber('id')
            ->name('orders.show');

        Route::view('/products', 'admin.products.index')->name('products');

        Route::view('/products/{id}', 'admin.products.show')
            ->whereNumber('id')
            ->name('products.show');

        Route::post('/logout', function (Request $request) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login');
        })->name('logout');
    });
});
