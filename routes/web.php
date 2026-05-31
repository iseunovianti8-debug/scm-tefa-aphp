<?php

use App\Http\Controllers\AbsensiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\layouts\WithoutMenu;
use App\Http\Controllers\layouts\WithoutNavbar;
use App\Http\Controllers\layouts\Fluid;
use App\Http\Controllers\layouts\Container;
use App\Http\Controllers\layouts\Blank;
use App\Http\Controllers\pages\AccountSettingsAccount;
use App\Http\Controllers\pages\AccountSettingsNotifications;
use App\Http\Controllers\pages\AccountSettingsConnections;
use App\Http\Controllers\pages\MiscError;
use App\Http\Controllers\pages\MiscUnderMaintenance;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\authentications\RegisterBasic;
use App\Http\Controllers\authentications\ForgotPasswordBasic;
use App\Http\Controllers\cards\CardBasic;
use App\Http\Controllers\DistribusiController;
use App\Http\Controllers\user_interface\Accordion;
use App\Http\Controllers\user_interface\Alerts;
use App\Http\Controllers\user_interface\Badges;
use App\Http\Controllers\user_interface\Buttons;
use App\Http\Controllers\user_interface\Carousel;
use App\Http\Controllers\user_interface\Collapse;
use App\Http\Controllers\user_interface\Dropdowns;
use App\Http\Controllers\user_interface\Footer;
use App\Http\Controllers\user_interface\ListGroups;
use App\Http\Controllers\user_interface\Modals;
use App\Http\Controllers\user_interface\Navbar;
use App\Http\Controllers\user_interface\Offcanvas;
use App\Http\Controllers\user_interface\PaginationBreadcrumbs;
use App\Http\Controllers\user_interface\Progress;
use App\Http\Controllers\user_interface\Spinners;
use App\Http\Controllers\user_interface\TabsPills;
use App\Http\Controllers\user_interface\Toasts;
use App\Http\Controllers\user_interface\TooltipsPopovers;
use App\Http\Controllers\user_interface\Typography;
use App\Http\Controllers\extended_ui\PerfectScrollbar;
use App\Http\Controllers\extended_ui\TextDivider;
use App\Http\Controllers\icons\Boxicons;
use App\Http\Controllers\form_elements\BasicInput;
use App\Http\Controllers\form_elements\InputGroups;
use App\Http\Controllers\form_layouts\VerticalForm;
use App\Http\Controllers\form_layouts\HorizontalForm;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\layouts\CategoriesController;
use App\Http\Controllers\layouts\InventoryController;
use App\Http\Controllers\layouts\PemasokController;
use App\Http\Controllers\layouts\ProductController;
use App\Http\Controllers\layouts\ProduksiController;
use App\Http\Controllers\layouts\SupplierController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\LaporanKeuanganController;
use App\Http\Controllers\tables\Basic as TablesBasic;

Route::middleware(['auth'])->group(function () {

  // Main Page Route
  Route::get('/dashboard', [Analytics::class, 'index'])->name('dashboard');

  // Supplier
  Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier');
  Route::delete('/supplier/{id}', [SupplierController::class, 'destroy'])->name('supplier.destroy');

  // Source
  Route::get('/pemasok/{unit}', [PemasokController::class, 'index'])->name('pemasok');
  Route::delete('/pemasok/{id}', [PemasokController::class, 'destroy'])->name('pemasok.destroy');

  // Inventory
  Route::get('/inventory/{unit}', [InventoryController::class, 'index'])->name('inventory');
  Route::delete('/inventory/{id}', [InventoryController::class, 'destroy'])->name('inventory.destroy');
  Route::delete('/bahan-keluar/{id}', [InventoryController::class, 'bahan_keluar'])->name('bahan-keluar.destroy');

  // Category
  Route::get('/category', [CategoriesController::class, 'index'])->name('category');
  Route::delete('/category/{id}', [CategoriesController::class, 'destroy'])->name('category.destroy');

  // Produksi
  Route::get('/produksi/{unit}', [ProduksiController::class, 'index'])->name('produksi');
  Route::delete('/produksi/{id}', [ProduksiController::class, 'destroy'])->name('produksi.destroy');
  Route::delete('/distribusi/{id}', [ProduksiController::class, 'delete'])->name('distribusi.destroy');

  // Product
  Route::get('/product', [ProductController::class, 'index'])->name('distribusi');
  Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product.destroy');

  // Penjualan - per unit tefa
  Route::get('/penjualan/{unit}', [PenjualanController::class, 'index'])->name('penjualan');
  Route::delete('/penjualan/{id}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');

  // Laporan Keuangan
  Route::get('/laporan', [LaporanKeuanganController::class, 'index'])->name('laporan.index');
  Route::post('/laporan/generate', [LaporanKeuanganController::class, 'generate'])->name('laporan.generate');
  Route::get('/laporan/export-pdf', [LaporanKeuanganController::class, 'exportPdf'])->name('laporan.exportPdf');

  // Absensi
  Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi');
  Route::get('/absensi/data', [AbsensiController::class, 'getData'])->name('absensi.data'); // ← TAMBAH INI
  Route::delete('/absensi/{id}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');
  Route::get('/absensi/export-pdf', [AbsensiController::class, 'exportPdf'])->name('absensi.export-pdf');

});

// Web buyer
Route::get('/tefa-aphp/product', [LandingPageController::class, 'product'])->name('tefa-aphp.product');
Route::get('/tefa-aphp/', [LandingPageController::class, 'index'])->name('tefa-aphp');
Route::get('/tefa-aphp/cart', [LandingPageController::class, 'cart'])->name('tefa-aphp.cart');
Route::get('/tefa-aphp/about', [LandingPageController::class, 'about'])->name('tefa-aphp.about');
Route::get('/tefa-aphp/contact', [LandingPageController::class, 'contact'])->name('tefa-aphp.contact');
Route::post('/tefa-aphp/cart/{id}', [LandingPageController::class, 'addToCart'])->name('cart.add');
Route::get('/checkout', [LandingPageController::class, 'checkout'])->name('checkout');
Route::post('/order/store', [LandingPageController::class, 'store'])->name('order.store');
Route::get('/payment/{order}', [LandingPageController::class, 'create'])->name('payment.create');
Route::get('/order/success/{id}', [LandingPageController::class, 'success'])->name('checkout.success');

// Authentication
Route::get('/', function () {
  return redirect()->route('login');
});
Route::get('/login', [LoginBasic::class, 'index'])->name('login');
Route::post('/login', [LoginBasic::class, 'authenticate'])->name('login.process');
Route::post('/logout', [LoginBasic::class, 'logout'])->name('logout');
Route::get('/register', [RegisterBasic::class, 'index'])->name('register');
Route::post('/register', [RegisterBasic::class, 'store'])->name('register.process');
Route::get('/auth/forgot-password-basic', [ForgotPasswordBasic::class, 'index'])->name('auth-reset-password-basic');

// Dashboard roles
Route::get('/dashboard-user', function () { return 'Dashboard User'; })->name('dashboard.user');
Route::get('/dashboard-guru', function () { return 'Dashboard Guru'; })->name('dashboard.guru');
Route::get('/dashboard-siswa', function () { return 'Dashboard Siswa'; })->name('dashboard.siswa');