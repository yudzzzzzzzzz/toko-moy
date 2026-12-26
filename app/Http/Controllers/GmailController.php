<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GmailAccount;
use App\Models\Withdrawal;
use App\Models\Setting;
use App\Models\MapRating;
use App\Models\MapRatingOrder;
use App\Models\WebStoreOrder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use App\Mail\VerificationCodeMail;

class GmailController extends Controller
{
    // ==================== HELPER ====================
    private function getPricePerGmail() { $setting = Setting::where('key', 'price_per_gmail')->first(); return $setting ? (int) $setting->value : 2000; }
    private function getGlobalStoranStatus() { $setting = Setting::where('key', 'storan_status')->first(); return $setting ? $setting->value : 'open'; }
    private function getMapRatingStatus() { $setting = Setting::where('key', 'map_rating_status')->first(); return $setting ? $setting->value : 'open'; }
    private function checkUserAuth() {
        if (!session('logged_in') && !session('register_email')) return false;
        if (session('login_time') && (now()->timestamp - session('login_time')) > 7200) { session()->flush(); return false; }
        return true;
    }

    // ==================== LANDING PAGE ====================
    public function landing() {
        if (session('logged_in') || session('register_email')) return redirect()->route('gmail.create');
        return view('landing');
    }

    // ==================== LOGIN & LOGOUT ====================
    public function showLogin() { if (session('is_admin')) return redirect()->route('admin.dashboard'); return view('login'); }
    public function processLogin(Request $request) {
        $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        $key = 'login:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) { $seconds = RateLimiter::availableIn($key); return redirect()->back()->with('error_email', "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik."); }
        RateLimiter::hit($key, 60);
        $account = GmailAccount::where('email', $request->email)->first();
        $genericError = 'Email atau password salah.';
        if (!$account || $account->status === 'admin') return redirect()->back()->with('error_email', $genericError);
        try {
            if (Crypt::decryptString($account->password) !== $request->password) return redirect()->back()->with('error_password', $genericError);
            $request->session()->regenerate();
            session(['logged_in' => true, 'user_email' => $account->email, 'user_id' => $account->id, 'register_email' => $account->email, 'login_time' => now()->timestamp]);
            return redirect()->route('gmail.create')->with('success', 'Login berhasil!');
        } catch (\Exception $e) { return redirect()->back()->with('error_password', $genericError); }
    }
    public function logout(Request $request) { session()->forget(['logged_in', 'is_admin', 'admin_name', 'user_email', 'user_id', 'register_email', 'login_time']); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect()->route('login')->with('success', 'Berhasil logout.'); }

    // ==================== ADMIN LOGIN ====================
    public function showAdminLogin() { if (session('is_admin')) return redirect()->route('admin.dashboard'); return view('admin-login'); }
    public function processAdminLogin(Request $request) {
        $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        $key = 'admin_login:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) { $seconds = RateLimiter::availableIn($key); return redirect()->back()->with('error_email', "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik."); }
        RateLimiter::hit($key, 300);
        $account = GmailAccount::where('email', $request->email)->first();
        $genericError = 'Kredensial tidak valid.';
        if (!$account || $account->status !== 'admin') return redirect()->back()->with('error_email', $genericError);
        try {
            if (Crypt::decryptString($account->password) !== $request->password) return redirect()->back()->with('error_password', $genericError);
            $request->session()->regenerate();
            session(['is_admin' => true, 'admin_name' => 'yudzz', 'user_email' => $account->email, 'admin_login_time' => now()->timestamp]);
            RateLimiter::clear($key);
            return redirect()->route('admin.dashboard')->with('success', 'Login admin berhasil.');
        } catch (\Exception $e) { return redirect()->back()->with('error_password', $genericError); }
    }

    // ==================== REGISTER ====================
    public function register() { return view('register'); }
    public function registerManual(Request $request) {
        $request->validate(['email' => 'required|email', 'password' => 'required|string|min:6']);
        if (GmailAccount::where('email', $request->email)->first()) return redirect()->back()->with('error', 'Email ini sudah terdaftar!');
        $verifyCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        session(['pending_email' => $request->email, 'pending_password' => $request->password, 'verify_code' => $verifyCode, 'pending_ip' => $request->ip()]);
        Mail::to($request->email)->send(new VerificationCodeMail($verifyCode));
        return redirect()->route('verify.show')->with('success', 'Kode verifikasi dikirim.');
    }
    public function generateAccount() {
        $randomEmail = Str::lower(Str::random(8)) . '@yudzz.id';
        $randomPassword = Str::random(12);
        while (GmailAccount::where('email', $randomEmail)->exists()) $randomEmail = Str::lower(Str::random(8)) . '@yudzz.id';
        $account = GmailAccount::create(['email' => $randomEmail, 'password' => Crypt::encryptString($randomPassword), 'status' => 'pending', 'ip_address' => request()->ip()]);
        return response()->json(['success' => true, 'email' => $randomEmail, 'password' => $randomPassword, 'id' => $account->id]);
    }
    public function saveNewAccount(Request $request) { session(['new_account_email' => $request->email, 'new_account_password' => $request->password]); return response()->json(['success' => true]); }
    public function showSuccess() { if (!session('new_account_email')) return redirect()->route('register'); return view('success-register'); }

    // ==================== VERIFY ====================
    public function showVerify() { if (!session('pending_email')) return redirect()->route('register'); return view('verify'); }
    public function processVerify(Request $request) {
        $request->validate(['code' => 'required|digits:6']);
        if ($request->code == session('verify_code')) {
            GmailAccount::create(['email' => session('pending_email'), 'password' => Crypt::encryptString(session('pending_password')), 'status' => 'pending', 'ip_address' => session('pending_ip')]);
            session(['register_email' => session('pending_email'), 'register_password' => session('pending_password'), 'register_type' => 'manual']);
            session()->forget(['pending_email', 'pending_password', 'verify_code', 'pending_ip']);
            return redirect()->route('gmail.create')->with('success', 'Email berhasil diverifikasi!');
        }
        return back()->withErrors(['code' => 'Kode verifikasi salah.']);
    }
    public function resendCode() {
        if (!session('pending_email')) return response()->json(['error' => 'Error'], 400);
        $verifyCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        session(['verify_code' => $verifyCode]);
        Mail::to(session('pending_email'))->send(new VerificationCodeMail($verifyCode));
        return response()->json(['success' => 'Kode baru dikirim']);
    }

    // ==================== STOR (USER) ====================
    public function create() {
        if (!$this->checkUserAuth()) return redirect()->route('login');
        $user = GmailAccount::where('email', session('user_email'))->first();
        $saldo = $user ? $user->saldo : 0;
        $pricePerGmail = $this->getPricePerGmail();
        $storanStatus = $this->getGlobalStoranStatus();
        return view('stor', compact('saldo', 'pricePerGmail', 'storanStatus'));
    }
    public function store(Request $request) {
        if (!$this->checkUserAuth()) return redirect()->route('login');
        if ($this->getGlobalStoranStatus() === 'closed') return redirect()->back()->with('error_stor', 'Maaf storan sedang penuh, mohon tunggu sampai open');
        $request->validate(['emails' => 'required|array|min:1|max:50', 'emails.*' => 'required|email', 'password' => 'required|string|min:6']);
        foreach ($request->emails as $email) { GmailAccount::create(['email' => $email, 'password' => Crypt::encryptString($request->password), 'status' => 'pending', 'pengirim' => session('user_email')]); }
        return redirect()->route('gmail.create')->with('success_stor', 'Kamu berhasil stor, tunggu dibales admin ya.');
    }
    public function tarikSaldo(Request $request) {
        if (!$this->checkUserAuth()) return redirect()->route('login');
        $request->validate(['ewallet' => 'required|string', 'nomor' => 'required|string', 'atas_nama' => 'required|string', 'nominal' => 'required|integer|min:1000']);
        $user = GmailAccount::where('email', session('user_email'))->first();
        if (!$user || $user->saldo < 1000) return back()->with('error_tarik', 'Saldo lu ga cukup, stor an dulu sana!');
        if ($user->saldo < $request->nominal) return back()->with('error_tarik', 'Saldo lu ga cukup! Saldo kamu hanya Rp ' . number_format($user->saldo));
        $user->saldo -= $request->nominal; $user->save();
        Withdrawal::create(['user_email' => session('user_email'), 'ewallet' => $request->ewallet, 'nomor' => $request->nomor, 'atas_nama' => $request->atas_nama, 'nominal' => $request->nominal, 'status' => 'pending']);
        return back()->with('success_tarik', 'Berhasil, silahkan tunggu penarikan diproses admin.');
    }
    public function riwayatStor() { if (!$this->checkUserAuth()) return redirect()->route('login'); return view('riwayat-stor', ['riwayatStor' => GmailAccount::where('pengirim', session('user_email'))->latest()->get()]); }
    public function riwayatNarik() { if (!$this->checkUserAuth()) return redirect()->route('login'); return view('riwayat-narik', ['riwayatTarik' => Withdrawal::where('user_email', session('user_email'))->latest()->get()]); }
    public function panduan() { if (!$this->checkUserAuth()) return redirect()->route('login'); return view('panduan'); }

    // ==================== TUGAS RATING MAPS (USER - KERJA) ====================
    public function showMapRating() {
        if (!$this->checkUserAuth()) return redirect()->route('login');
        $riwayat = MapRating::where('user_email', session('user_email'))->latest()->get();
        $mapStatus = $this->getMapRatingStatus();
        return view('map-rating', compact('riwayat', 'mapStatus'));
    }
    public function submitMapRating(Request $request) {
        if (!$this->checkUserAuth()) return redirect()->route('login');
        if ($this->getMapRatingStatus() === 'closed') return back()->with('error_map', 'Tugas rating maps sedang ditutup.');
        $request->validate([
            'location_link' => 'required|url',
            'account_count' => 'required|integer|min:1',
            'photos' => 'required|array|min:1',
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);
        $photoPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('map_proofs', 'public');
                $photoPaths[] = $path;
            }
        }
        MapRating::create([
            'user_email' => session('user_email'),
            'location_link' => $request->location_link,
            'account_count' => $request->account_count,
            'price' => $request->account_count * 500,
            'photos' => json_encode($photoPaths),
            'status' => 'pending'
        ]);
        return back()->with('success_map', 'Tugas rating berhasil dikirim! Menunggu verifikasi admin.');
    }

    // ==================== BELI JASA RATING MAPS (USER) ====================
    public function showBeliRating() {
        if (!$this->checkUserAuth()) return redirect()->route('login');
        $pendingOrder = MapRatingOrder::where('user_email', session('user_email'))->where('payment_status', 'pending')->where('expires_at', '>', now())->first();
        if ($pendingOrder) return redirect()->route('pembayaran.rating', $pendingOrder->id);
        $riwayat = MapRatingOrder::where('user_email', session('user_email'))->whereIn('payment_status', ['paid', 'approved', 'rejected', 'expired', 'cancelled'])->latest()->get();
        $activeLink = Setting::where('key', 'active_map_rating_link')->first()->value ?? null;
        return view('beli-rating', compact('riwayat', 'activeLink'));
    }
    public function createBeliRating(Request $request) {
        if (!$this->checkUserAuth()) return redirect()->route('login');
        $activeLink = Setting::where('key', 'active_map_rating_link')->first()->value ?? null;
        if (!$activeLink) return back()->with('error_beli', 'Tidak ada tugas rating aktif saat ini.');
        $request->validate(['rating_count' => 'required|integer|min:1|max:1000', 'notes' => 'nullable|string|max:500']);
        $totalPrice = $request->rating_count * 2000;
        $order = MapRatingOrder::create(['user_email' => session('user_email'), 'location_link' => $activeLink, 'rating_count' => $request->rating_count, 'total_price' => $totalPrice, 'notes' => $request->notes, 'payment_status' => 'pending', 'expires_at' => now()->addMinutes(30)]);
        return redirect()->route('pembayaran.rating', $order->id);
    }
    public function showPembayaranRating($id) {
        if (!$this->checkUserAuth()) return redirect()->route('login');
        $order = MapRatingOrder::where('id', $id)->where('user_email', session('user_email'))->first();
        if (!$order) return redirect()->route('beli.rating')->with('error_beli', 'Order tidak ditemukan.');
        if ($order->payment_status === 'pending' && now()->greaterThan($order->expires_at)) { $order->payment_status = 'expired'; $order->save(); return redirect()->route('beli.rating')->with('error_beli', 'Waktu pembayaran telah habis. Order dibatalkan otomatis.'); }
        return view('pembayaran-rating', compact('order'));
    }
    public function uploadBuktiRating(Request $request, $id) {
        if (!$this->checkUserAuth()) return redirect()->route('login');
        $order = MapRatingOrder::where('id', $id)->where('user_email', session('user_email'))->where('payment_status', 'pending')->first();
        if (!$order) return back()->with('error_beli', 'Order tidak valid atau sudah diproses.');
        if (now()->greaterThan($order->expires_at)) { $order->payment_status = 'expired'; $order->save(); return back()->with('error_beli', 'Waktu pembayaran telah habis.'); }
        $request->validate(['bukti' => 'required|image|mimes:jpeg,png,jpg|max:2048']);
        $path = $request->file('bukti')->store('bukti_pembayaran', 'public');
        $order->payment_proof = $path; $order->payment_status = 'paid'; $order->save();
        return back()->with('success_beli', 'Bukti pembayaran berhasil dikirim! Menunggu verifikasi admin.');
    }
    public function cancelOrderRating($id) {
        if (!$this->checkUserAuth()) return redirect()->route('login');
        $order = MapRatingOrder::where('id', $id)->where('user_email', session('user_email'))->where('payment_status', 'pending')->first();
        if (!$order) return back()->with('error_beli', 'Order tidak valid atau sudah diproses.');
        $order->payment_status = 'cancelled'; $order->save();
        return redirect()->route('beli.rating')->with('success_beli', 'Pesanan berhasil dibatalkan.');
    }

    // ==================== BELI WEBSITE WEB STORE (USER) ====================
    public function showBeliWebsite() {
        if (!$this->checkUserAuth()) return redirect()->route('login');
        $pendingOrder = WebStoreOrder::where('user_email', session('user_email'))->where('payment_status', 'pending')->where('expires_at', '>', now())->first();
        if ($pendingOrder) return redirect()->route('pembayaran.website', $pendingOrder->id);
        $riwayat = WebStoreOrder::where('user_email', session('user_email'))->whereIn('payment_status', ['paid', 'approved', 'rejected', 'expired', 'cancelled'])->latest()->get();
        return view('beli-website', compact('riwayat'));
    }
    public function createBeliWebsite(Request $request) {
        if (!$this->checkUserAuth()) return redirect()->route('login');
        $request->validate(['notes' => 'nullable|string|max:1000']);
        $order = WebStoreOrder::create(['user_email' => session('user_email'), 'notes' => $request->notes, 'total_price' => 350000, 'payment_status' => 'pending', 'expires_at' => now()->addMinutes(30)]);
        return redirect()->route('pembayaran.website', $order->id);
    }
    public function showPembayaranWebsite($id) {
        if (!$this->checkUserAuth()) return redirect()->route('login');
        $order = WebStoreOrder::where('id', $id)->where('user_email', session('user_email'))->first();
        if (!$order) return redirect()->route('beli.website')->with('error_web', 'Order tidak ditemukan.');
        if ($order->payment_status === 'pending' && now()->greaterThan($order->expires_at)) { $order->payment_status = 'expired'; $order->save(); return redirect()->route('beli.website')->with('error_web', 'Waktu pembayaran telah habis. Order dibatalkan otomatis.'); }
        return view('pembayaran-website', compact('order'));
    }
    public function uploadBuktiWebsite(Request $request, $id) {
        if (!$this->checkUserAuth()) return redirect()->route('login');
        $order = WebStoreOrder::where('id', $id)->where('user_email', session('user_email'))->where('payment_status', 'pending')->first();
        if (!$order) return back()->with('error_web', 'Order tidak valid atau sudah diproses.');
        if (now()->greaterThan($order->expires_at)) { $order->payment_status = 'expired'; $order->save(); return back()->with('error_web', 'Waktu pembayaran telah habis.'); }
        $request->validate(['bukti' => 'required|image|mimes:jpeg,png,jpg|max:2048']);
        $path = $request->file('bukti')->store('bukti_pembayaran_web', 'public');
        $order->payment_proof = $path; $order->payment_status = 'paid'; $order->save();
        return back()->with('success_web', 'Bukti pembayaran berhasil dikirim! Menunggu verifikasi admin.');
    }
    public function cancelOrderWebsite($id) {
        if (!$this->checkUserAuth()) return redirect()->route('login');
        $order = WebStoreOrder::where('id', $id)->where('user_email', session('user_email'))->where('payment_status', 'pending')->first();
        if (!$order) return back()->with('error_web', 'Order tidak valid atau sudah diproses.');
        $order->payment_status = 'cancelled'; $order->save();
        return redirect()->route('beli.website')->with('success_web', 'Pesanan berhasil dibatalkan.');
    }

    // ==================== PENGATURAN AKUN & PANDUAN LUPA PW ====================
    public function accountSettings() { if (!$this->checkUserAuth()) return redirect()->route('login'); $user = GmailAccount::where('email', session('user_email'))->first(); return view('pengaturan-akun', compact('user')); }
    public function updateAccount(Request $request) {
        if (!$this->checkUserAuth()) return redirect()->route('login');
        $request->validate(['old_password' => 'required|string', 'nama' => 'nullable|string|max:50', 'new_password' => 'nullable|string|min:6|confirmed'], ['old_password.required' => 'Password lama wajib diisi.', 'new_password.min' => 'Password baru minimal 6 karakter.', 'new_password.confirmed' => 'Konfirmasi password tidak cocok.']);
        $user = GmailAccount::where('email', session('user_email'))->first();
        if (!$user) return back()->with('error', 'Data akun tidak ditemukan.');
        try {
            $decryptedOldPw = Crypt::decryptString($user->password);
            if ($decryptedOldPw !== $request->old_password) return back()->with('error', 'Password lama yang kamu masukkan salah! Coba lagi.');
        } catch (\Exception $e) { return back()->with('error', 'Terjadi kesalahan sistem saat memverifikasi password.'); }
        $adaPerubahan = false;
        if ($request->filled('nama') && $request->nama !== $user->nama) { $user->nama = $request->nama; $adaPerubahan = true; }
        if ($request->filled('new_password')) { $user->password = Crypt::encryptString($request->new_password); $adaPerubahan = true; }
        if (!$adaPerubahan) return back()->with('warning', 'Tidak ada perubahan yang dilakukan.');
        $user->save();
        return back()->with('success', 'Akun berhasil diperbarui!');
    }
    public function forgotPasswordGuide() { if (!$this->checkUserAuth()) return redirect()->route('login'); return view('panduan-lupa-password'); }
    public function fakeGmail() { if (!session('user_email')) return redirect()->route('login'); return view('fake-gmail', ['userEmail' => session('user_email')]); }
    public function fakeReset(Request $request) { return response()->json(['success' => true, 'message' => 'Password berhasil direset (Simulasi)']); }

    // ==================== ADMIN DASHBOARD ====================
    public function adminDashboard() {
        if (!session('is_admin')) return redirect()->route('admin.login');
        if (session('admin_login_time') && (now()->timestamp - session('admin_login_time')) > 1800) { session()->forget(['is_admin', 'admin_name', 'admin_login_time']); return redirect()->route('admin.login')->with('error_email', 'Sesi admin berakhir.'); }
        $storans = GmailAccount::whereNotNull('pengirim')->latest()->get();
        $mapRatings = MapRating::latest()->get();
        $beliRatings = MapRatingOrder::where('payment_status', 'paid')->latest()->get();
        $beliWebsites = WebStoreOrder::where('payment_status', 'paid')->latest()->get();
        $activeMapLink = Setting::where('key', 'active_map_rating_link')->first()->value ?? '';
        return view('admin', compact('storans', 'mapRatings', 'beliRatings', 'beliWebsites', 'activeMapLink'));
    }

    // ==================== ADMIN: UPDATE STATUS STORAN (BARU: SALDO & CATATAN) ====================
    public function updateStatus(Request $request) {
        if (!session('is_admin')) return redirect()->route('admin.login');
        $request->validate([
            'id' => 'required|integer', 
            'status' => 'required|in:pending,approved,rejected',
            'saldo_input' => 'nullable|integer|min:0',
            'admin_notes' => 'nullable|string|max:1000'
        ]);
        
        $account = GmailAccount::whereNotNull('pengirim')->find($request->id);
        if ($account) {
            $oldStatus = $account->status; 
            $account->status = $request->status;
            $account->admin_notes = $request->admin_notes;
            $account->save();
            
            $user = GmailAccount::where('email', $account->pengirim)->first();
            if ($user) {
                if ($request->status === 'approved' && $oldStatus !== 'approved') { 
                    if ($request->filled('saldo_input') && $request->saldo_input > 0) {
                        $user->saldo += $request->saldo_input;
                    } else {
                        $user->saldo += $this->getPricePerGmail();
                    }
                    $user->save(); 
                } elseif ($request->status !== 'approved' && $oldStatus === 'approved') { 
                    $user->saldo = max(0, $user->saldo - $this->getPricePerGmail()); 
                    $user->save(); 
                }
            }
        }
        return redirect()->route('admin.dashboard')->with('success', 'Status storan berhasil diperbarui.');
    }

    // ==================== ADMIN: CONTROL USER ====================
    public function userControl() { if (!session('is_admin')) return redirect()->route('admin.login')->with('error_email', 'Akses ditolak.'); $users = GmailAccount::where('status', '!=', 'admin')->latest()->get(); return view('user-control', compact('users')); }
    public function updateUserBalance(Request $request) { if (!session('is_admin')) return redirect()->route('admin.login'); $request->validate(['user_id' => 'required|exists:gmail_accounts,id', 'action' => 'required|in:add,subtract', 'amount' => 'required|integer|min:1']); $user = GmailAccount::find($request->user_id); if ($user) { if ($request->action === 'add') $user->saldo += $request->amount; else $user->saldo = max(0, $user->saldo - $request->amount); $user->save(); } return back()->with('success', 'Saldo user berhasil diperbarui.'); }
    public function changePassword(Request $request) { if (!session('is_admin')) return redirect()->route('admin.login'); $request->validate(['user_id' => 'required|exists:gmail_accounts,id', 'new_password' => 'required|string|min:6']); $user = GmailAccount::find($request->user_id); if ($user) { $user->password = Crypt::encryptString($request->new_password); $user->save(); } return back()->with('success', 'Password user berhasil diubah.'); }
    public function deleteUser(Request $request) { if (!session('is_admin')) return redirect()->route('admin.login'); $request->validate(['user_id' => 'required|exists:gmail_accounts,id']); $user = GmailAccount::find($request->user_id); if ($user) { $user->delete(); } return back()->with('success', 'Akun user berhasil dihapus.'); }

    // ==================== ADMIN: KONTROL PENARIKAN ====================
    public function withdrawalControl() { if (!session('is_admin')) return redirect()->route('admin.login')->with('error_email', 'Akses ditolak.'); $withdrawals = Withdrawal::latest()->get(); return view('withdrawal-control', compact('withdrawals')); }
    public function updateWithdrawalStatus(Request $request) {
        if (!session('is_admin')) return redirect()->route('admin.login');
        $request->validate(['withdrawal_id' => 'required|exists:withdrawals,id', 'status' => 'required|in:pending,success,rejected']);
        $withdrawal = Withdrawal::find($request->withdrawal_id);
        if ($withdrawal) {
            $oldStatus = $withdrawal->status; $withdrawal->status = $request->status; $withdrawal->save();
            if ($request->status === 'rejected' && $oldStatus !== 'rejected') { $user = GmailAccount::where('email', $withdrawal->user_email)->first(); if ($user) { $user->saldo += $withdrawal->nominal; $user->save(); } } 
            elseif ($request->status === 'success' && $oldStatus === 'rejected') { $user = GmailAccount::where('email', $withdrawal->user_email)->first(); if ($user && $user->saldo >= $withdrawal->nominal) { $user->saldo -= $withdrawal->nominal; $user->save(); } }
        }
        return back()->with('success', 'Status penarikan berhasil diperbarui.');
    }

    // ==================== ADMIN: UPDATE HARGA ====================
    public function updatePrice(Request $request) { if (!session('is_admin')) return redirect()->route('admin.login'); $request->validate(['price' => 'required|integer|min:100|max:100000']); $setting = Setting::where('key', 'price_per_gmail')->first(); if ($setting) { $setting->value = $request->price; $setting->save(); } else { Setting::create(['key' => 'price_per_gmail', 'value' => $request->price]); } return back()->with('success', 'Harga storan berhasil diubah menjadi Rp ' . number_format($request->price)); }

    // ==================== ADMIN: KIRIM LUPA PASSWORD ====================
    public function sendResetPassword($user_id) { if (!session('is_admin')) return redirect()->route('admin.login'); $user = GmailAccount::find($user_id); if (!$user) return back()->with('error', 'User tidak ditemukan'); $token = Str::random(32); $user->reset_token = $token; $user->reset_expires_at = now()->addMinutes(30); $user->save(); return back()->with('success', 'Link reset password berhasil dikirim ke ' . $user->email); }
    public function checkReset(Request $request) { $email = $request->query('email'); if (!$email) return response()->json(['hasReset' => false]); $user = GmailAccount::where('email', $email)->first(); if (!$user || !$user->reset_token) return response()->json(['hasReset' => false]); if (now()->greaterThan($user->reset_expires_at)) { $user->reset_token = null; $user->reset_expires_at = null; $user->save(); return response()->json(['hasReset' => false]); } return response()->json(['hasReset' => true, 'token' => $user->reset_token, 'expires_at' => $user->reset_expires_at->toDateTimeString()]); }

    // ==================== ADMIN: TOGGLE STORAN GLOBAL ====================
    public function toggleGlobalStoranStatus() {
        if (!session('is_admin')) return redirect()->route('admin.login');
        $setting = Setting::where('key', 'storan_status')->first();
        $newStatus = 'open';
        if ($setting && $setting->value === 'open') $newStatus = 'closed';
        if ($setting) { $setting->value = $newStatus; $setting->save(); } else { Setting::create(['key' => 'storan_status', 'value' => $newStatus]); }
        return back()->with('success', 'Status storan Gmail berhasil diubah menjadi ' . strtoupper($newStatus));
    }

    // ==================== ADMIN: TOGGLE TUGAS RATING MAPS ====================
    public function toggleMapRatingStatus() {
        if (!session('is_admin')) return redirect()->route('admin.login');
        $setting = Setting::where('key', 'map_rating_status')->first();
        $newStatus = 'open';
        if ($setting && $setting->value === 'open') $newStatus = 'closed';
        if ($setting) { $setting->value = $newStatus; $setting->save(); } else { Setting::create(['key' => 'map_rating_status', 'value' => $newStatus]); }
        return back()->with('success', 'Status tugas rating maps berhasil diubah menjadi ' . strtoupper($newStatus));
    }

    // ==================== ADMIN: ACTION TUGAS RATING MAPS (KERJA) ====================
    public function updateMapRatingStatus(Request $request) {
        if (!session('is_admin')) return redirect()->route('admin.login');
        $request->validate(['id' => 'required|integer', 'status' => 'required|in:pending,approved,rejected']);
        $rating = MapRating::find($request->id);
        if ($rating) {
            $oldStatus = $rating->status; $rating->status = $request->status; $rating->save();
            $user = GmailAccount::where('email', $rating->user_email)->first();
            if ($user) {
                if ($request->status === 'approved' && $oldStatus !== 'approved') { $user->saldo += $rating->price; $user->save(); } 
                elseif ($request->status !== 'approved' && $oldStatus === 'approved') { $user->saldo = max(0, $user->saldo - $rating->price); $user->save(); }
            }
        }
        return back()->with('success', 'Status tugas rating berhasil diperbarui.');
    }

    // ==================== ADMIN: ACTION BELI RATING MAPS ====================
    public function updateBeliRatingStatus(Request $request) {
        if (!session('is_admin')) return redirect()->route('admin.login');
        $request->validate(['id' => 'required|integer', 'status' => 'required|in:paid,approved,rejected']);
        $order = MapRatingOrder::find($request->id);
        if ($order) { $order->payment_status = $request->status; $order->save(); }
        return back()->with('success', 'Status order beli rating berhasil diperbarui.');
    }

    // ==================== ADMIN: UPDATE LINK TUGAS RATING AKTIF ====================
    public function updateActiveMapLink(Request $request) {
        if (!session('is_admin')) return redirect()->route('admin.login');
        $request->validate(['active_link' => 'nullable|url']);
        $link = $request->active_link;
        $setting = Setting::where('key', 'active_map_rating_link')->first();
        if ($setting) { $setting->value = $link; $setting->save(); } else { Setting::create(['key' => 'active_map_rating_link', 'value' => $link]); }
        return back()->with('success', 'Link tugas rating aktif berhasil diperbarui.');
    }

    // ==================== ADMIN: ACTION BELI WEBSITE (BARU: DENGAN CATATAN) ====================
    public function updateBeliWebsiteStatus(Request $request) {
        if (!session('is_admin')) return redirect()->route('admin.login');
        $request->validate([
            'id' => 'required|integer', 
            'status' => 'required|in:paid,approved,rejected',
            'admin_notes' => 'nullable|string|max:1000'
        ]);
        
        $order = WebStoreOrder::find($request->id);
        if ($order) { 
            $order->payment_status = $request->status;
            $order->admin_notes = $request->admin_notes;
            $order->save(); 
        }
        return back()->with('success', 'Status order website berhasil diperbarui.');
    }
}