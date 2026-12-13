
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Order;

// ==================================================
// CUSTOMER CONTROLLERS
// ==================================================
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\ProductController as CustomerProductController;
use App\Http\Controllers\Customer\MerchantController as CustomerMerchantController;
use App\Http\Controllers\Customer\NotificationController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\EcoPointController;
use App\Http\Controllers\Customer\MenuAIController;
use App\Http\Controllers\Customer\PromoController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Customer\AddressController;

// ==================================================
// MERCHANT CONTROLLERS
// ==================================================
use App\Http\Controllers\Merchant\DashboardController;
use App\Http\Controllers\Merchant\ProductController;
use App\Http\Controllers\Merchant\ReportController;
use App\Http\Controllers\Merchant\OrderController;
use App\Http\Controllers\Merchant\ProfileController as MerchantProfileController;

// ==================================================
// DRIVER CONTROLLERS
// ==================================================
use App\Http\Controllers\Driver\DashboardController as DriverDashboardController;
use App\Http\Controllers\Driver\OrderController as DriverOrderController;
use App\Http\Controllers\Driver\ProfileController as DriverProfileController;
use App\Http\Controllers\Driver\TrackingController as DriverTrackingController;

// ==================================================
// ADMIN CONTROLLERS
// ==================================================
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\MerchantController as AdminMerchantController;
use App\Http\Controllers\Admin\MerchantVerificationController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\DriverVerificationController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SettingController;


// ==================================================
// 1. HALAMAN UTAMA
// ==================================================

Route::get('/', function () {
    return view('mealora.dashboard');
})->name('home');


// ==================================================
// 2. ROUTE PENGGUNA LOGIN
// ==================================================

Route::middleware(['auth'])->group(function () {

    // ==================================================
    // CUSTOMER
    // ==================================================

    Route::get('/customer/dashboard', [
        CustomerDashboardController::class,
        'index'
    ])->name('customer.dashboard');


    // PRODUK CUSTOMER
    Route::prefix('products')
        ->name('customer.products.')
        ->controller(CustomerProductController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{identifier}', 'show')->name('show');
        });


    // MERCHANT CUSTOMER
    Route::prefix('merchants')
        ->name('customer.merchants.')
        ->controller(CustomerMerchantController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{identifier}', 'show')->name('show');
        });


    // ==================================================
    // KERANJANG CUSTOMER
    // ==================================================

    Route::prefix('cart')
        ->name('customer.cart.')
        ->controller(CartController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::post('/add', 'store')->name('store');

            Route::patch('/{cart}', 'update')
                ->whereNumber('cart')
                ->name('update');

            Route::delete('/{cart}', 'destroy')
                ->whereNumber('cart')
                ->name('destroy');

            Route::post('/apply-voucher', 'applyVoucher')
                ->name('apply-voucher');

            Route::delete('/remove-voucher', 'removeVoucher')
                ->name('remove-voucher');
        });


    // ==================================================
    // MANAJEMEN ALAMAT CUSTOMER
    // ==================================================

    Route::prefix('addresses')
        ->name('customer.addresses.')
        ->controller(AddressController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::post('/', 'store')->name('store');

            Route::put('/{address}', 'update')
                ->whereNumber('address')
                ->name('update');

            Route::delete('/{address}', 'destroy')
                ->whereNumber('address')
                ->name('destroy');

            Route::patch('/{address}/default', 'setDefault')
                ->whereNumber('address')
                ->name('default');
        });


    // ==================================================
    // CHECKOUT CUSTOMER
    // ==================================================

    Route::get('/checkout', [
        CheckoutController::class,
        'index'
    ])->name('checkout');

    Route::post('/checkout', [
        CheckoutController::class,
        'store'
    ])->name('checkout.store');


    // ==================================================
    // PESANAN CUSTOMER
    // ==================================================

    Route::get('/my-orders', function (Request $request) {

        $orders = Order::with([
            'orderItems.product',
            'merchant'
        ])
        ->where('user_id', auth()->id())

        ->when($request->filled('status'), function ($query) use ($request) {
            $query->where('status', $request->status);
        })

        ->when($request->filled('search'), function ($query) use ($request) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('order_number', 'like', "%{$search}%")

                  ->orWhereHas('merchant', function ($merchantQuery) use ($search) {
                      $merchantQuery->where('store_name', 'like', "%{$search}%");
                  });

            });
        })

        ->latest()
        ->paginate(10);

        return view(
            'mealora.customer.orders.index',
            compact('orders')
        );

    })->name('orders.index');


    // DETAIL PESANAN CUSTOMER
    Route::get('/my-orders/{order}', function ($order) {

        $order = Order::with([
            'orderItems.product',
            'merchant',
            'driver',
            'payments'
        ])
        ->where('user_id', auth()->id())
        ->findOrFail($order);

        return view(
            'mealora.customer.orders.show',
            compact('order')
        );

    })->whereNumber('order')->name('customer.orders.show');


    // TRACKING PESANAN CUSTOMER
    Route::get('/my-orders/{order}/tracking', function ($order) {

        $order = Order::with([
            'orderItems.product',
            'merchant',
            'driver'
        ])
        ->where('user_id', auth()->id())
        ->findOrFail($order);

        return view(
            'mealora.customer.orders.tracking',
            compact('order')
        );

    })->whereNumber('order')->name('customer.orders.tracking');


    // ==================================================
    // FITUR CUSTOMER
    // ==================================================

    Route::get('/menu-ai', [
        MenuAIController::class,
        'index'
    ])->name('customer.menu-ai.index');


    Route::get('/eco-food', function () {
        return view('mealora.customer.eco-food.index');
    })->name('customer.eco-food.index');


    Route::get('/eco-points', [
        EcoPointController::class,
        'index'
    ])->name('customer.eco-points.index');


    // KOMUNITAS
    Route::prefix('komunitas')
        ->name('customer.komunitas.')
        ->group(function () {

            Route::get('/', function () {
                return view('mealora.customer.komunitas.index');
            })->name('index');

            Route::get('/create', function () {
                return view('mealora.customer.komunitas.create');
            })->name('create');

            Route::get('/{post}', function ($post) {
                return view(
                    'mealora.customer.komunitas.show',
                    compact('post')
                );
            })->whereNumber('post')->name('show');
        });


    // PROMO CUSTOMER
    Route::get('/promo', [
        PromoController::class,
        'index'
    ])->name('customer.promo.index');


    // ==================================================
    // PROFIL CUSTOMER
    // ==================================================

    Route::get('/profile', function () {
        return view('mealora.customer.profile.index');
    })->name('customer.profile.index');


    Route::post('/profile/photo', [
        ProfileController::class,
        'uploadPhoto'
    ])->name('customer.profile.photo');


    Route::put('/profile', [
        ProfileController::class,
        'update'
    ])->name('customer.profile.update');


    Route::put('/profile/address', [
        ProfileController::class,
        'updateAddress'
    ])->name('customer.profile.address');


    // ==================================================
    // NOTIFIKASI CUSTOMER
    // ==================================================

    Route::prefix('notifications')
        ->name('notifications.')
        ->controller(NotificationController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::post('/read-all', 'markAllRead')
                ->name('read-all');

            Route::post('/{notification}/read', 'markRead')
                ->name('read');
        });


    // ==================================================
    // DRIVER
    // ==================================================

    Route::get('/driver/verification-status', function () {

        $user = auth()->user();

        abort_unless(
            $user->isDriver() && $user->driver,
            403,
            'Akses hanya untuk akun Driver.'
        );

        $driver = $user->driver;

        if ($driver->status === 'active') {
            return redirect()->route('driver.dashboard');
        }

        return view(
            'mealora.driver.verification.status',
            compact('user', 'driver')
        );

    })->name('driver.verification.status');


    // OPERASIONAL DRIVER
    Route::prefix('driver')
        ->name('driver.')
        ->middleware(['driver'])
        ->group(function () {

            Route::get('/dashboard', [
                DriverDashboardController::class,
                'index'
            ])->name('dashboard');


            
// PESANAN DRIVER
Route::prefix('pesanan')
    ->name('orders.')
    ->controller(DriverOrderController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/riwayat', 'history')
            ->name('history');

        Route::get('/{order}', 'show')
            ->whereNumber('order')
            ->name('show');

        Route::post('/{order}/terima', 'accept')
            ->whereNumber('order')
            ->name('accept');

        Route::patch('/{order}/ambil', 'pickup')
            ->whereNumber('order')
            ->name('pickup');

        Route::patch('/{order}/antar', 'startDelivery')
            ->whereNumber('order')
            ->name('deliver');

        Route::patch('/{order}/selesai', 'complete')
            ->whereNumber('order')
            ->name('complete');
    });



            // PROFIL DRIVER
            Route::get('/profil', [
                DriverProfileController::class,
                'edit'
            ])->name('profile.edit');

            Route::put('/profil', [
                DriverProfileController::class,
                'update'
            ])->name('profile.update');


            // LOKASI DRIVER
            Route::post('/lokasi', [
                DriverTrackingController::class,
                'updateLocation'
            ])->name('location.update');

        });


    // ==================================================
    // MERCHANT
    // ==================================================

    Route::prefix('merchant')
        ->name('merchant.')
        ->middleware(['merchant'])
        ->group(function () {

            // STATUS VERIFIKASI MERCHANT
            Route::get('/verification-status', function () {

                $user = auth()->user();
                $merchant = $user->merchant;

                abort_unless(
                    $merchant,
                    403,
                    'Data toko tidak ditemukan.'
                );

                if ($merchant->status === 'active') {
                    return redirect()->route('merchant.dashboard');
                }

                return view(
                    'mealora.merchant.verification-status',
                    compact('merchant')
                );

            })->name('verification.status');


            // DASHBOARD MERCHANT
            Route::get('/dashboard', [
                DashboardController::class,
                'index'
            ])->name('dashboard');


            // MENU / PRODUK MERCHANT
            Route::prefix('menu')
                ->name('products.')
                ->controller(ProductController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::get('/create', 'create')
                        ->name('create');

                    Route::post('/', 'store')
                        ->name('store');

                    Route::get('/{product}/edit', 'edit')
                        ->name('edit');

                    Route::put('/{product}', 'update')
                        ->name('update');

                    Route::delete('/{product}', 'destroy')
                        ->name('destroy');
                });


            // PESANAN MERCHANT
            Route::prefix('pesanan')
                ->name('orders.')
                ->controller(OrderController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::get('/{order}', 'show')
                        ->name('show');

                    Route::patch('/{order}/status', 'updateStatus')
                        ->name('status.update');
                });


            // LAPORAN MERCHANT
            Route::prefix('laporan')
                ->name('reports.')
                ->controller(ReportController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::get('/transaksi', 'transactions')
                        ->name('transactions');
                });


            // ==================================================
            // PROFIL MERCHANT
            // ==================================================

            // LIHAT PROFIL
            Route::get('/profil', function () {

                $user = auth()->user();
                $merchant = $user->merchant;

                abort_unless(
                    $merchant,
                    403,
                    'Data toko tidak ditemukan.'
                );

                return view(
                    'mealora.merchant.profile.index',
                    compact('user', 'merchant')
                );

            })->name('profile.index');


            // HALAMAN EDIT PROFIL
            Route::get('/profil/edit', [
                MerchantProfileController::class,
                'edit'
            ])->name('profile.edit');


            // SIMPAN PERUBAHAN PROFIL
            Route::put('/profil', [
                MerchantProfileController::class,
                'update'
            ])->name('profile.update');

        });


    // ==================================================
    // ADMIN
    // ==================================================

    Route::prefix('admin')
        ->name('admin.')
        ->middleware(['admin'])
        ->group(function () {

            // DASHBOARD ADMIN
            Route::get('/dashboard', [
                AdminDashboardController::class,
                'index'
            ])->name('dashboard');


            // DATA PENGGUNA
                Route::prefix('pengguna')
            ->name('users.')
            ->controller(UserController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');

                Route::get('/{user}', 'show')->name('show');

                Route::get('/{user}/edit', 'edit')->name('edit');

                Route::put('/{user}', 'update')->name('update');

                // Tambahkan route DELETE ini:
                Route::delete('/{user}', 'destroy')->name('destroy');
            });





            // DATA MERCHANT
            Route::prefix('mitra')
                ->name('merchants.')
                ->controller(AdminMerchantController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::get('/{merchant}', 'show')
                        ->name('show');

                    Route::get('/{merchant}/edit', 'edit')
                        ->name('edit');

                    Route::put('/{merchant}', 'update')
                        ->name('update');

                    Route::delete('/{merchant}', 'destroy')
                        ->name('destroy');
                });


            // VERIFIKASI MERCHANT
            Route::prefix('verifikasi')
                ->name('verifikasi.')
                ->controller(MerchantVerificationController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::get('/{id}', 'show')
                        ->name('show');

                    Route::patch('/{id}/approve', 'approve')
                        ->name('approve');

                    Route::patch('/{id}/reject', 'reject')
                        ->name('reject');
                });


            // VERIFIKASI DRIVER
            Route::prefix('driver-verifikasi')
                ->name('driver-verifikasi.')
                ->controller(DriverVerificationController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::get('/{driver}', 'show')
                        ->name('show');

                    Route::patch('/{driver}/approve', 'approve')
                        ->name('approve');

                    Route::patch('/{driver}/reject', 'reject')
                        ->name('reject');
                });


            // DATA DRIVER
            Route::prefix('driver')
                ->name('drivers.')
                ->controller(DriverController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::get('/{driver}', 'show')
                        ->name('show');

                    Route::get('/{driver}/edit', 'edit')
                        ->name('edit');

                    Route::put('/{driver}', 'update')
                        ->name('update');

                    Route::delete('/{driver}', 'destroy')
                        ->name('destroy');
                });


            // PESANAN ADMIN
            Route::prefix('pesanan')
                ->name('orders.')
                ->controller(AdminOrderController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::get('/{order}', 'show')
                        ->name('show');

                    Route::patch('/{order}/status', 'updateStatus')
                        ->name('status.update');
                });


            // KATEGORI
            Route::prefix('kategori')
                ->name('categories.')
                ->controller(CategoryController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::get('/create', 'create')
                        ->name('create');

                    Route::post('/', 'store')
                        ->name('store');

                    Route::get('/{category}/edit', 'edit')
                        ->name('edit');

                    Route::put('/{category}', 'update')
                        ->name('update');

                    Route::delete('/{category}', 'destroy')
                        ->name('destroy');
                });


            // PRODUK ADMIN
            Route::prefix('produk')
                ->name('products.')
                ->controller(AdminProductController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::get('/{product}', 'show')
                        ->name('show');

                    Route::patch('/{product}/availability', 'updateAvailability')
                        ->name('availability.update');

                    Route::delete('/{product}', 'destroy')
                        ->name('destroy');
                });


            // LAPORAN ADMIN
            Route::prefix('laporan')
                ->name('reports.')
                ->controller(AdminReportController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::get('/transaksi', 'transactions')
                        ->name('transactions');
                });


            // PENGATURAN ADMIN
            Route::prefix('pengaturan')
                ->name('settings.')
                ->controller(SettingController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');

                    Route::put('/', 'update')
                        ->name('update');
                });

        });

});


// ==================================================
// 3. LOGIN DAN REGISTRASI LARAVEL BREEZE
// ==================================================

require __DIR__ . '/auth.php';
