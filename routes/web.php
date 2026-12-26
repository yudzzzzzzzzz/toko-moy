<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GmailController;

// ==================== LANDING PAGE ====================
Route::get('/', [GmailController::class, 'landing'])->name('landing');

// ==================== LOGIN & LOGOUT ====================
Route::get('/login', [GmailController::class, 'showLogin'])->name('login');
Route::post('/login', [GmailController::class, 'processLogin'])->name('login.process');
Route::get('/logout', [GmailController::class, 'logout'])->name('logout');

// ==================== REGISTER ====================
Route::get('/register', [GmailController::class, 'register'])->name('register');
Route::post('/register/manual', [GmailController::class, 'registerManual'])->name('register.manual');
Route::post('/register/generate', [GmailController::class, 'generateAccount'])->name('register.generate');
Route::post('/save-new-account', [GmailController::class, 'saveNewAccount'])->name('save.new.account');
Route::get('/success-register', [GmailController::class, 'showSuccess'])->name('register.success');

// ==================== VERIFY ====================
Route::get('/verify', [GmailController::class, 'showVerify'])->name('verify.show');
Route::post('/verify', [GmailController::class, 'processVerify'])->name('verify.process');
Route::post('/verify/resend', [GmailController::class, 'resendCode'])->name('verify.resend');

// ==================== STOR & TUGAS (USER) ====================
Route::get('/stor', [GmailController::class, 'create'])->name('gmail.create');
Route::post('/stor', [GmailController::class, 'store'])->name('gmail.store');
Route::post('/tarik-saldo', [GmailController::class, 'tarikSaldo'])->name('tarik.saldo');
Route::get('/riwayat-stor', [GmailController::class, 'riwayatStor'])->name('riwayat.stor');
Route::get('/riwayat-narik', [GmailController::class, 'riwayatNarik'])->name('riwayat.narik');
Route::get('/panduan', [GmailController::class, 'panduan'])->name('panduan');

// Tugas Rating Maps (Kerja)
Route::get('/tugas-rating', [GmailController::class, 'showMapRating'])->name('map.rating');
Route::post('/tugas-rating', [GmailController::class, 'submitMapRating'])->name('map.rating.submit');

// Beli Jasa Rating Maps
Route::get('/beli-rating', [GmailController::class, 'showBeliRating'])->name('beli.rating');
Route::post('/beli-rating', [GmailController::class, 'createBeliRating'])->name('beli.rating.create');
Route::get('/pembayaran-rating/{id}', [GmailController::class, 'showPembayaranRating'])->name('pembayaran.rating');
Route::post('/pembayaran-rating/{id}/upload', [GmailController::class, 'uploadBuktiRating'])->name('pembayaran.rating.upload');
Route::post('/pembayaran-rating/{id}/cancel', [GmailController::class, 'cancelOrderRating'])->name('pembayaran.rating.cancel');

// Beli Website Web Store (BARU)
Route::get('/beli-website', [GmailController::class, 'showBeliWebsite'])->name('beli.website');
Route::post('/beli-website', [GmailController::class, 'createBeliWebsite'])->name('beli.website.create');
Route::get('/pembayaran-website/{id}', [GmailController::class, 'showPembayaranWebsite'])->name('pembayaran.website');
Route::post('/pembayaran-website/{id}/upload', [GmailController::class, 'uploadBuktiWebsite'])->name('pembayaran.website.upload');
Route::post('/pembayaran-website/{id}/cancel', [GmailController::class, 'cancelOrderWebsite'])->name('pembayaran.website.cancel');

// ==================== PENGATURAN AKUN & PANDUAN (USER) ====================
Route::get('/pengaturan-akun', [GmailController::class, 'accountSettings'])->name('account.settings');
Route::post('/update-akun', [GmailController::class, 'updateAccount'])->name('account.update');
Route::get('/panduan-lupa-password', [GmailController::class, 'forgotPasswordGuide'])->name('guide.forgot');
Route::get('/fake-gmail', [GmailController::class, 'fakeGmail'])->name('fake.gmail');
Route::post('/fake-gmail/reset', [GmailController::class, 'fakeReset'])->name('fake.reset');

// ==================== API ====================
Route::get('/api/get-user-email', function() { return response()->json(['email' => session('user_email')]); });

// ==================== ADMIN (URL TERSEMBUNYI) ====================
Route::get('/moy-gateway-xyz123', [GmailController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/moy-gateway-xyz123', [GmailController::class, 'processAdminLogin'])->name('admin.login.process');
Route::get('/moy-admin-dashboard-2026', [GmailController::class, 'adminDashboard'])->name('admin.dashboard');
Route::post('/moy-admin-action-2026', [GmailController::class, 'updateStatus'])->name('admin.updateStatus');
Route::get('/moy-user-control-2026', [GmailController::class, 'userControl'])->name('admin.userControl');
Route::post('/moy-update-balance', [GmailController::class, 'updateUserBalance'])->name('admin.updateBalance');
Route::post('/moy-change-password', [GmailController::class, 'changePassword'])->name('admin.changePassword');
Route::post('/moy-delete-user', [GmailController::class, 'deleteUser'])->name('admin.deleteUser');
Route::get('/moy-withdrawal-control-2026', [GmailController::class, 'withdrawalControl'])->name('admin.withdrawalControl');
Route::post('/moy-update-withdrawal', [GmailController::class, 'updateWithdrawalStatus'])->name('admin.updateWithdrawal');
Route::post('/moy-update-price', [GmailController::class, 'updatePrice'])->name('admin.updatePrice');
Route::post('/admin/send-reset/{user_id}', [GmailController::class, 'sendResetPassword'])->name('admin.sendReset');
Route::get('/api/check-reset', [GmailController::class, 'checkReset'])->name('api.checkReset');

// Toggle Status Storan Gmail Global
Route::post('/admin/toggle-global-storan', [GmailController::class, 'toggleGlobalStoranStatus'])->name('admin.toggleGlobalStoran');

// Toggle Status Tugas Rating Maps
Route::post('/admin/toggle-map-rating', [GmailController::class, 'toggleMapRatingStatus'])->name('admin.toggleMapRating');

// Action untuk Tugas Rating Maps Admin
Route::post('/moy-admin-map-action-2026', [GmailController::class, 'updateMapRatingStatus'])->name('admin.updateMapRating');

// Action untuk Beli Rating Maps Admin
Route::post('/moy-admin-beli-rating-action', [GmailController::class, 'updateBeliRatingStatus'])->name('admin.updateBeliRating');

// Action untuk Beli Website Admin (BARU)
Route::post('/moy-admin-website-action', [GmailController::class, 'updateBeliWebsiteStatus'])->name('admin.updateBeliWebsite');

// Update Link Tugas Rating Aktif
Route::post('/admin/update-active-map-link', [GmailController::class, 'updateActiveMapLink'])->name('admin.updateActiveMapLink');