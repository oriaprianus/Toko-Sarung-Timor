<?php

use App\Http\Controllers\DashboardProductController;
use App\Models\Pesanan;
use App\Models\product;
use Illuminate\Support\Arr;
use App\Models\PesananDetail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\PesananDetailController;
use App\Http\Controllers\DashboardUserController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::get('/', [HomeController::class, 'index']);

// route pesanan 
Route::get('/product/{product:id}', [ProductController::class, 'index'])->middleware('auth');
// Route::post('/products/{product:id}', [ProductController::class, 'pesan']);  // routes pesanan produk

// Route keranja 
Route::get('/pesanan/', [PesananController::class, 'index']);
Route::post('/pesanan/{product:id}', [PesananController::class, 'pesan']);
Route::get('/pesanan/{pesanan:id}', [PesananController::class, 'edit']);
Route::put('/pesanan/{pesanan:id}', [PesananController::class, 'update']);
Route::delete('/pesanan/{pesanan:id}', [PesananController::class, 'delete']);

// Route untuk update status pesanan
Route::put('/pesanan/{pesanan}/status', [PesananController::class, 'updateStatus'])->name('pesanan.updateStatus');

Route::put('/pesananDetail/{pesananDetail}/status', [PesananDetailController::class, 'updateStatus'])->name('pesananDetail.updateStatus');

// pesanan detail 
Route::get('/dashboard/pesanan', [PesananDetailController::class, 'dashboard'])->name('dashboard.pesanan');

Route::get('pesananDetail', [PesananDetailController::class, 'index'])->name('pesananDetail.index');
Route::post('pesananDetail/{pesanan:id}', [PesananDetailController::class, 'store']);
Route::get('pesananDetail/{pesananDetail}', [PesananDetailController::class, 'show']);
Route::get('pesananDetail/{pesananDetail}/edit', [PesananDetailController::class, 'edit']);
Route::put('pesananDetail/{pesananDetail}', [PesananDetailController::class, 'update']);
Route::delete('pesananDetail/{pesananDetail}', [PesananDetailController::class, 'destroy']);

Route::get('profil', [ProfilController::class, 'index'])->name('profil.index');
Route::get('profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
Route::put('profil', [ProfilController::class, 'update'])->name('profil.update');



// login user 
Route::get('/login', [LoginController::class, 'index'])->name('index')->middleware('guest');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// registrasi user 
Route::get('/register', [RegisterController::class, 'index']);
Route::post('/register', [RegisterController::class, 'store']);

// membuat controller untuk dashboard
Route::get('/dashboard', function () {
  return view('dashboard.index');
});


# product
Route::get('dashboard/produk', [DashboardProductController::class, 'index']);
Route::get('dashboard/produk/{produk:id}/edit', [DashboardProductController::class, 'edit']);
Route::put('dashboard/produk/{produk}', [DashboardProductController::class, 'update']);
Route::get('dashboard/produk/create', [DashboardProductController::class, 'create']);
Route::post('dashboard/produk', [DashboardProductController::class, 'store']);

#user
Route::get('dashboard/User', [DashboardUserController::class, 'index']);


// // Admin Authentication Routes
// Route::prefix('admin')->group(function () {
//   Route::get('login', [AdminController::class, 'showLoginForm'])->name('admin.login');
//   Route::post('login', [AdminController::class, 'login'])->name('admin.login.submit');
//   Route::post('logout', [AdminController::class, 'logout'])->name('admin.logout');

//   Route::middleware('admin.auth')->group(function () {
//     Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
//     // Tambahkan route lain untuk admin di sini
//   });
// });
