<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Karyawan;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\{
    AccountController,
    CategoryController,
    FaultController,
    GoogleController,
    ItemController,
    LoanController,
    OtherController,
    ProfileController,
    MaintenanceController,
    KaryawanController,
    DashboardController
};

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/
Route::get('/', [ItemController::class, 'indexPublic'])->name('utama');

/*
|--------------------------------------------------------------------------
| Login & Register
|--------------------------------------------------------------------------
*/
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

/*
|--------------------------------------------------------------------------
| Google OAuth
|--------------------------------------------------------------------------
*/
Route::controller(GoogleController::class)->group(function () {
    Route::get('auth/google', 'redirectToGoogle')->name('auth.google');
    Route::get('callback/google', 'handleGoogleCallback');
});

/*
|--------------------------------------------------------------------------
| Nonaktifkan verifikasi email default Laravel
|--------------------------------------------------------------------------
*/
Auth::routes(['verify' => false]);

/*
|--------------------------------------------------------------------------
| API Autocomplete Email Karyawan
|--------------------------------------------------------------------------
*/
Route::get('/api/search-email', function (Request $request) {
    $query = $request->get('query', '');
    $emails = Karyawan::where('email', 'like', $query . '%')->pluck('email');
    return response()->json($emails);
})->name('api.search.email');

/*
|--------------------------------------------------------------------------
| Routes yang Memerlukan Login
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Logout
    Route::post('/logout', [OtherController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Loan / Peminjaman
    |--------------------------------------------------------------------------
    */
    Route::prefix('loan')->group(function () {
        Route::get('/', [LoanController::class, 'index'])->name('loan.index');

        // hanya admin/superadmin
        Route::middleware('checkRole:admin,superadmin')->group(function () {
            Route::get('/create', [LoanController::class, 'create'])->name('loan.create');
            Route::post('/', [LoanController::class, 'store'])->name('loan.store');
            Route::post('/verify/{id}', [LoanController::class, 'verify'])->name('loan.verify');
            Route::post('/complete-return/{id}', [LoanController::class, 'completeReturn'])->name('loan.completeReturn');
        });

        // umum (user bisa akses)
        Route::get('/kembali', [LoanController::class, 'kembaliEmailForm'])->name('loan.kembali.email');
        Route::post('/kembali/search', [LoanController::class, 'kembaliByEmail'])->name('loan.kembali.search');
        Route::post('/return', [LoanController::class, 'return'])->name('loan.return');

        // ✅ Export PDF & Excel (semua user boleh)
        Route::get('/export/pdf', [LoanController::class, 'exportPdf'])->name('loan.export.pdf');
        Route::get('/export/excel', [LoanController::class, 'exportExcel'])->name('loan.export.excel');
    });

    /*
    |--------------------------------------------------------------------------
    | Item Management
    |--------------------------------------------------------------------------
    */
    Route::prefix('item')->group(function () {
        Route::get('/', [ItemController::class, 'index'])->name('item.index');
        Route::get('/create', [ItemController::class, 'create'])->name('item.create')->middleware('checkRole:superadmin,admin');
        Route::post('/', [ItemController::class, 'store'])->name('item.store')->middleware('checkRole:superadmin,admin');
        Route::get('/{id}/edit', [ItemController::class, 'edit'])->name('item.edit')->middleware('checkRole:superadmin,admin');
        Route::put('/{id}', [ItemController::class, 'update'])->name('item.update')->middleware('checkRole:superadmin,admin');
        Route::get('/{id}', [ItemController::class, 'show'])->name('item.show');
        Route::delete('/{id}', [ItemController::class, 'destroy'])->name('item.destroy')->middleware('checkRole:superadmin,admin');
    });

    /*
    |--------------------------------------------------------------------------
    | Fault / Kerusakan Barang
    |--------------------------------------------------------------------------
    */
    Route::prefix('fault')->middleware('checkRole:admin,superadmin')->group(function () {
        Route::get('/', [FaultController::class, 'index'])->name('fault.index');
        Route::get('/create', [FaultController::class, 'create'])->name('fault.create');
        Route::post('/', [FaultController::class, 'store'])->name('fault.store');
        Route::get('/{fault}/edit', [FaultController::class, 'edit'])->name('fault.edit');
        Route::put('/{fault}', [FaultController::class, 'update'])->name('fault.update');
        Route::delete('/{fault}', [FaultController::class, 'destroy'])->name('fault.destroy');
        Route::get('/download/pdf', [FaultController::class, 'downloadPdf'])->name('fault.downloadPdf');
    });

    /*
    |--------------------------------------------------------------------------
    | Chart (Admin & Super Admin Only)
    |--------------------------------------------------------------------------
    */
    Route::get('/chart', [OtherController::class, 'chart'])->name('chart')->middleware('checkRole:superadmin,admin');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Prefix /admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'checkRole:superadmin,admin'])->prefix('admin')->group(function () {
    Route::resource('maintenance', MaintenanceController::class);
    Route::get('maintenance/create/{item}', [MaintenanceController::class, 'createFromItem'])->name('maintenance.createFromItem');
    Route::get('maintenance/history/{item}', [MaintenanceController::class, 'history'])->name('maintenance.history');

    Route::resource('category', CategoryController::class);
    Route::get('/downloadcategorypdf', [CategoryController::class, 'download'])->name('category.download');

    Route::get('/downloaditempdf', [ItemController::class, 'download'])->name('item.download');

    Route::resource('account', AccountController::class);
    Route::get('/downloaduserspdf', [AccountController::class, 'download'])->name('account.download');
});

/*
|--------------------------------------------------------------------------
| Karyawan Management
|--------------------------------------------------------------------------
*/
Route::prefix('karyawan')->middleware(['auth', 'checkRole:superadmin,admin'])->group(function () {
    Route::get('/', [KaryawanController::class, 'index'])->name('karyawan.index');
    Route::get('/create', [KaryawanController::class, 'create'])->name('karyawan.create');
    Route::post('/store', [KaryawanController::class, 'store'])->name('karyawan.store');
    Route::get('/{karyawan}/edit', [KaryawanController::class, 'edit'])->name('karyawan.edit');
    Route::put('/{karyawan}', [KaryawanController::class, 'update'])->name('karyawan.update');
    Route::delete('/{karyawan}', [KaryawanController::class, 'destroy'])->name('karyawan.destroy');
});

/*
|--------------------------------------------------------------------------
| Tes Kirim Email
|--------------------------------------------------------------------------
*/
Route::get('/tes-email', function () {
    Mail::raw('Halo Galeh, ini email percobaan dari Laravel 🚀', function ($message) {
        $message->to('galehpamungkas145@gmail.com')->subject('Tes Kirim Email Laravel');
    });

    return '✅ Email sudah dicoba dikirim, cek inbox/spam!';
});
