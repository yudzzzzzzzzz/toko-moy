<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - moy gmail</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .input-premium { transition: all 0.3s; }
        .input-premium:focus { box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.3); border-color: rgba(99, 102, 241, 0.6); }
        .glow-bg { background: radial-gradient(circle at 50% 0%, rgba(99, 102, 241, 0.15) 0%, transparent 60%); }
        .brand-gradient { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .sidebar { transition: transform 0.3s ease-in-out; }
        .sidebar-hidden { transform: translateX(-100%); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.5s ease-out forwards; }
    </style>
</head>
<body class="bg-slate-950 text-white min-h-screen relative overflow-x-hidden">

    <div class="absolute top-0 left-0 w-full h-full glow-bg pointer-events-none"></div>

    <!-- HEADER -->
    <header class="sticky top-0 z-40 bg-slate-900/80 backdrop-blur-md border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 brand-gradient rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <span class="font-bold bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">moy gmail</span>
                    <span class="text-xs text-red-400 ml-2 font-semibold">ADMIN</span>
                </div>
            </div>
            <a href="{{ route('logout') }}" class="text-sm text-slate-400 hover:text-red-400 transition-colors flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Keluar
            </a>
        </div>
    </header>

    <!-- SIDEBAR -->
    <div id="sidebar" class="sidebar sidebar-hidden fixed inset-y-0 left-0 z-50 w-64 bg-slate-900/95 backdrop-blur-xl border-r border-slate-800 pt-20 px-4">
        <nav class="space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white border border-transparent' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                Inbox Storan
            </a>
            <a href="{{ route('admin.withdrawalControl') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all {{ request()->routeIs('admin.withdrawalControl') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white border border-transparent' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Kontrol Penarikan
            </a>
            <a href="{{ route('admin.userControl') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all {{ request()->routeIs('admin.userControl') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white border border-transparent' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Control Akun User
            </a>
        </nav>
    </div>
    <div id="sidebar-overlay" onclick="toggleSidebar()" class="hidden fixed inset-0 bg-black/50 z-40 backdrop-blur-sm"></div>

    <!-- MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-4 py-8 relative z-10 space-y-8">
        
        @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm flex items-center gap-3 animate-fade-in">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        <div class="mb-8 animate-fade-in">
            <h1 class="text-3xl font-bold text-white mb-2">Selamat datang, <span class="bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">admin {{ session('admin_name') }}</span> 👋</h1>
            <p class="text-slate-400">Dashboard admin untuk mengelola storan Gmail, tugas rating maps, dan order website.</p>
        </div>

        <!-- KONTROL HARGA & 2 STATUS TOGGLE -->
        <div class="grid md:grid-cols-3 gap-6 animate-fade-in">
            <!-- 1. Kontrol Harga Storan -->
            <div class="glass rounded-2xl p-6 border border-amber-500/20">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-amber-500/20 border border-amber-500/30 flex items-center justify-center">
                        <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white">Harga Storan</h3>
                        <p class="text-xs text-slate-400">Per Gmail</p>
                    </div>
                </div>
                <form action="{{ route('admin.updatePrice') }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="number" name="price" required min="100" max="100000" value="{{ \App\Models\Setting::where('key', 'price_per_gmail')->first()->value ?? 2000 }}" class="input-premium flex-1 px-3 py-2 bg-slate-900/60 border border-slate-700/50 rounded-lg text-white text-sm focus:outline-none">
                    <button type="submit" class="px-4 py-2 bg-amber-600 hover:bg-amber-500 text-white text-sm font-medium rounded-lg transition-all">Update</button>
                </form>
            </div>

            <!-- 2. Status Storan Gmail -->
            <div class="glass rounded-2xl p-6 border border-indigo-500/20">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-indigo-500/20 border border-indigo-500/30 flex items-center justify-center">
                        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white">Status Storan Gmail</h3>
                        <p class="text-xs text-slate-400">Buka/tutup akses storan</p>
                    </div>
                </div>
                <form action="{{ route('admin.toggleGlobalStoran') }}" method="POST">
                    @csrf
                    @php $storanStatus = \App\Models\Setting::where('key', 'storan_status')->first()->value ?? 'open'; @endphp
                    <button type="submit" class="w-full py-2.5 {{ $storanStatus === 'open' ? 'bg-emerald-600 hover:bg-emerald-500' : 'bg-red-600 hover:bg-red-500' }} text-white font-bold rounded-lg transition-all flex items-center justify-center gap-2 uppercase tracking-wider text-sm shadow-lg">
                        <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                        {{ $storanStatus === 'open' ? 'OPEN' : 'CLOSED' }}
                    </button>
                </form>
                <p class="text-xs text-slate-500 mt-2 text-center">
                    {{ $storanStatus === 'open' ? '✅ User bisa stor' : '🚫 User tidak bisa stor' }}
                </p>
            </div>

            <!-- 3. Status Tugas Rating Maps -->
            <div class="glass rounded-2xl p-6 border border-orange-500/20">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-orange-500/20 border border-orange-500/30 flex items-center justify-center">
                        <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white">Status Tugas Rating</h3>
                        <p class="text-xs text-slate-400">Buka/tutup tugas maps</p>
                    </div>
                </div>
                <form action="{{ route('admin.toggleMapRating') }}" method="POST">
                    @csrf
                    @php $mapStatus = \App\Models\Setting::where('key', 'map_rating_status')->first()->value ?? 'open'; @endphp
                    <button type="submit" class="w-full py-2.5 {{ $mapStatus === 'open' ? 'bg-emerald-600 hover:bg-emerald-500' : 'bg-red-600 hover:bg-red-500' }} text-white font-bold rounded-lg transition-all flex items-center justify-center gap-2 uppercase tracking-wider text-sm shadow-lg">
                        <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                        {{ $mapStatus === 'open' ? 'OPEN' : 'CLOSED' }}
                    </button>
                </form>
                <p class="text-xs text-slate-500 mt-2 text-center">
                    {{ $mapStatus === 'open' ? '✅ User bisa kerjakan tugas' : '🚫 Tidak ada tugas' }}
                </p>
            </div>
        </div>

        <!-- 4. Link Tugas Rating Aktif -->
        <div class="glass rounded-2xl p-6 border border-yellow-500/20 animate-fade-in">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-yellow-500/20 border border-yellow-500/30 flex items-center justify-center">
                    <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white">Link Tugas Rating Aktif</h3>
                    <p class="text-xs text-slate-400">Tentukan link Google Maps yang akan dirating oleh user</p>
                </div>
            </div>
            <form action="{{ route('admin.updateActiveMapLink') }}" method="POST" class="flex flex-col sm:flex-row gap-3">
                @csrf
                <input type="url" name="active_link" value="{{ $activeMapLink }}" placeholder="https://maps.app.goo.gl/..." class="input-premium flex-1 px-4 py-3 bg-slate-900/60 border border-slate-700/50 rounded-xl text-white text-sm focus:outline-none">
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-yellow-600 to-orange-600 hover:from-yellow-500 hover:to-orange-500 text-white font-semibold rounded-xl shadow-lg transition-all flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Update Link
                </button>
            </form>
        </div>

        <!-- STATS -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 animate-fade-in" style="animation-delay:0.1s;">
            <div class="glass p-6 rounded-2xl"><p class="text-slate-400 text-sm mb-1">Total Storan Gmail</p><p class="text-3xl font-bold text-white">{{ $storans->count() }}</p></div>
            <div class="glass p-6 rounded-2xl"><p class="text-slate-400 text-sm mb-1">Tugas Rating Maps</p><p class="text-3xl font-bold text-orange-400">{{ $mapRatings->count() }}</p></div>
            <div class="glass p-6 rounded-2xl"><p class="text-slate-400 text-sm mb-1">Order Rating Maps</p><p class="text-3xl font-bold text-yellow-400">{{ $beliRatings->count() }}</p></div>
            <div class="glass p-6 rounded-2xl"><p class="text-slate-400 text-sm mb-1">Order Website</p><p class="text-3xl font-bold text-cyan-400">{{ $beliWebsites->count() }}</p></div>
        </div>

        <!-- ==================== INBOX STORAN GMAIL ==================== -->
        <div class="space-y-4 animate-fade-in" style="animation-delay:0.2s;">
            <h2 class="text-xl font-semibold text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                Pesan Storan Gmail Masuk
            </h2>

            @forelse($storans as $storan)
            <div class="glass rounded-2xl p-6 hover:border-indigo-500/30 transition-all">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4 pb-4 border-b border-slate-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold">{{ strtoupper(substr($storan->pengirim, 0, 1)) }}</div>
                        <div>
                            <p class="text-xs text-slate-500">Dikirim oleh (User)</p>
                            <p class="font-medium text-white">{{ $storan->pengirim }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xs text-slate-500">{{ $storan->created_at->format('d M Y, H:i') }}</span>
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $storan->status == 'approved' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : ($storan->status == 'rejected' ? 'bg-red-500/20 text-red-400 border border-red-500/30' : 'bg-amber-500/20 text-amber-400 border border-amber-500/30') }}">
                            {{ $storan->status == 'approved' ? 'Diterima' : ($storan->status == 'rejected' ? 'Ditolak' : 'Menunggu') }}
                        </span>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6 mb-5">
                    <div>
                        <label class="block text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Gmail Disetor</label>
                        <div class="flex items-center gap-2 p-3 bg-slate-900/50 rounded-xl border border-slate-800">
                            <svg class="w-5 h-5 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span class="text-white font-mono text-sm flex-1 break-all">{{ $storan->email }}</span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Password</label>
                        <div class="flex items-center gap-2 p-3 bg-slate-900/50 rounded-xl border border-slate-800">
                            <svg class="w-5 h-5 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                            <span class="text-white font-mono text-sm flex-1 break-all">{{ \Illuminate\Support\Facades\Crypt::decryptString($storan->password) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Action Admin (BARU: SALDO & CATATAN) -->
                @if($storan->status !== 'approved' && $storan->status !== 'rejected')
                <div class="space-y-4 pt-4 border-t border-slate-800">
                    <!-- Pilihan Saldo -->
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Pilihan Saldo</label>
                            <div class="flex gap-2">
                                <label class="flex-1 flex items-center gap-2 p-3 bg-slate-900/50 rounded-lg border border-slate-700 cursor-pointer hover:border-indigo-500/50 transition-all">
                                    <input type="radio" name="saldo_type_{{ $storan->id }}" value="auto" checked onchange="toggleSaldoInput({{ $storan->id }})" class="w-4 h-4 text-indigo-600">
                                    <div>
                                        <p class="text-xs text-white font-medium">Otomatis</p>
                                        <p class="text-[10px] text-slate-500">Rp {{ number_format(\App\Models\Setting::where('key', 'price_per_gmail')->first()->value ?? 2000) }}</p>
                                    </div>
                                </label>
                                <label class="flex-1 flex items-center gap-2 p-3 bg-slate-900/50 rounded-lg border border-slate-700 cursor-pointer hover:border-indigo-500/50 transition-all">
                                    <input type="radio" name="saldo_type_{{ $storan->id }}" value="manual" onchange="toggleSaldoInput({{ $storan->id }})" class="w-4 h-4 text-indigo-600">
                                    <div>
                                        <p class="text-xs text-white font-medium">Manual</p>
                                        <p class="text-[10px] text-slate-500">Input sendiri</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Nominal Saldo (Rp)</label>
                            <input type="number" name="saldo_input_{{ $storan->id }}" id="saldo_input_{{ $storan->id }}" value="{{ \App\Models\Setting::where('key', 'price_per_gmail')->first()->value ?? 2000 }}" class="input-premium w-full px-3 py-2 bg-slate-900/60 border border-slate-700/50 rounded-lg text-white text-sm focus:outline-none" readonly>
                        </div>
                    </div>

                    <!-- Form Catatan Admin -->
                    <div>
                        <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Catatan Admin (Opsional)</label>
                        <textarea name="admin_notes_{{ $storan->id }}" rows="2" placeholder="Contoh: Gmail sudah diverifikasi, saldo masuk otomatis..." class="input-premium w-full px-3 py-2 bg-slate-900/60 border border-slate-700/50 rounded-lg text-white text-sm focus:outline-none resize-none"></textarea>
                    </div>
                    
                    <div class="flex flex-wrap gap-2">
                        <form action="{{ route('admin.updateStatus') }}" method="POST" class="inline flex-1">
                            @csrf 
                            <input type="hidden" name="id" value="{{ $storan->id }}"> 
                            <input type="hidden" name="status" value="approved">
                            <input type="hidden" name="admin_notes" id="admin_notes_approved_{{ $storan->id }}" value="">
                            <input type="hidden" name="saldo_input" id="saldo_input_hidden_{{ $storan->id }}" value="{{ \App\Models\Setting::where('key', 'price_per_gmail')->first()->value ?? 2000 }}">
                            <button type="submit" onclick="prepareSubmit({{ $storan->id }}, 'approved')" class="w-full px-4 py-2 bg-emerald-600/20 hover:bg-emerald-600/30 border border-emerald-500/30 text-emerald-400 rounded-xl text-sm font-medium transition-all flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Terima
                            </button>
                        </form>
                        <form action="{{ route('admin.updateStatus') }}" method="POST" class="inline flex-1">
                            @csrf 
                            <input type="hidden" name="id" value="{{ $storan->id }}"> 
                            <input type="hidden" name="status" value="rejected">
                            <input type="hidden" name="admin_notes" id="admin_notes_rejected_{{ $storan->id }}" value="">
                            <button type="submit" onclick="prepareSubmit({{ $storan->id }}, 'rejected'); return confirm('Yakin tolak storan ini?')" class="w-full px-4 py-2 bg-red-600/20 hover:bg-red-600/30 border border-red-500/30 text-red-400 rounded-xl text-sm font-medium transition-all flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg> Tolak
                            </button>
                        </form>
                    </div>
                </div>
                @endif
            </div>
            @empty
            <div class="glass rounded-2xl p-12 text-center"><p class="text-slate-400">Belum ada storan Gmail dari user.</p></div>
            @endforelse
        </div>

        <!-- ==================== INBOX TUGAS RATING MAPS ==================== -->
        <div class="space-y-4 animate-fade-in" style="animation-delay:0.3s; margin-top: 2rem;">
            <h2 class="text-xl font-semibold text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Pesan Tugas Rating Maps
            </h2>
            @forelse($mapRatings as $rating)
            @php $photos = json_decode($rating->photos, true) ?? []; @endphp
            <div class="glass rounded-2xl p-6 hover:border-orange-500/30 transition-all border-l-4 border-l-orange-500/50">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4 pb-4 border-b border-slate-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-orange-500/20 flex items-center justify-center text-orange-400 font-bold">{{ strtoupper(substr($rating->user_email, 0, 1)) }}</div>
                        <div><p class="text-xs text-slate-500">Dikirim oleh (User)</p><p class="font-medium text-white">{{ $rating->user_email }}</p></div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xs text-slate-500">{{ $rating->created_at->format('d M Y, H:i') }}</span>
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $rating->status == 'approved' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : ($rating->status == 'rejected' ? 'bg-red-500/20 text-red-400 border border-red-500/30' : 'bg-amber-500/20 text-amber-400 border border-amber-500/30') }}">
                            {{ $rating->status == 'approved' ? 'Diterima' : ($rating->status == 'rejected' ? 'Ditolak' : 'Menunggu') }}
                        </span>
                    </div>
                </div>
                <div class="grid md:grid-cols-2 gap-6 mb-5">
                    <div>
                        <label class="block text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Link Lokasi Google Maps</label>
                        <div class="p-3 bg-slate-900/50 rounded-xl border border-slate-800"><a href="{{ $rating->location_link }}" target="_blank" class="text-indigo-400 hover:text-indigo-300 text-sm font-medium break-all flex items-center gap-2"><svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>{{ $rating->location_link }}</a></div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Detail Pengerjaan</label>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="p-3 bg-slate-900/50 rounded-xl border border-slate-800 text-center"><p class="text-xs text-slate-500 mb-1">Jumlah Akun</p><p class="text-lg font-bold text-white">{{ $rating->account_count }}</p></div>
                            <div class="p-3 bg-emerald-900/20 rounded-xl border border-emerald-500/30 text-center"><p class="text-xs text-emerald-400 mb-1">Total Harga</p><p class="text-lg font-bold text-emerald-400">Rp {{ number_format($rating->price, 0, ',', '.') }}</p></div>
                        </div>
                    </div>
                </div>
                @if(count($photos) > 0)
                <div class="mb-5">
                    <label class="block text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Foto Bukti Rating ({{ count($photos) }} Foto)</label>
                    <div class="flex flex-wrap gap-3">
                        @foreach($photos as $photo)
                        <a href="{{ asset('storage/' . $photo) }}" target="_blank" class="group relative block w-24 h-24 rounded-xl overflow-hidden border border-slate-700 hover:border-orange-500 transition-all"><img src="{{ asset('storage/' . $photo) }}" alt="Bukti Rating" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"><div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg></div></a>
                        @endforeach
                    </div>
                </div>
                @endif
                <div class="flex flex-wrap gap-2">
                    @if($rating->status !== 'approved')<form action="{{ route('admin.updateMapRating') }}" method="POST" class="inline" onsubmit="return confirm('ACC tugas ini? Saldo user akan ditambah Rp {{ number_format($rating->price) }}');">@csrf <input type="hidden" name="id" value="{{ $rating->id }}"> <input type="hidden" name="status" value="approved"><button type="submit" class="px-4 py-2 bg-emerald-600/20 hover:bg-emerald-600/30 border border-emerald-500/30 text-emerald-400 rounded-xl text-sm font-medium transition-all flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> ACC (+Rp {{ number_format($rating->price) }})</button></form>@endif
                    @if($rating->status !== 'rejected')<form action="{{ route('admin.updateMapRating') }}" method="POST" class="inline" onsubmit="return confirm('Tolak tugas ini? Saldo user akan dikurangi jika sebelumnya ACC.');">@csrf <input type="hidden" name="id" value="{{ $rating->id }}"> <input type="hidden" name="status" value="rejected"><button type="submit" class="px-4 py-2 bg-red-600/20 hover:bg-red-600/30 border border-red-500/30 text-red-400 rounded-xl text-sm font-medium transition-all flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg> Tolak</button></form>@endif
                </div>
            </div>
            @empty
            <div class="glass rounded-2xl p-12 text-center"><p class="text-slate-400">Belum ada tugas rating maps dari user.</p></div>
            @endforelse
        </div>

        <!-- ==================== ORDER BELI RATING MAPS ==================== -->
        <div class="space-y-4 animate-fade-in" style="animation-delay:0.4s; margin-top: 2rem;">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-white flex items-center gap-2"><svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>Order Beli Jasa Rating Maps</h2>
                <span class="px-3 py-1 rounded-full bg-yellow-500/10 text-yellow-400 text-xs font-bold border border-yellow-500/20">{{ $beliRatings->count() }} Order</span>
            </div>
            @forelse($beliRatings as $order)
            @php $hasProof = $order->payment_proof ? true : false; @endphp
            <div class="glass rounded-2xl p-6 hover:border-yellow-500/30 transition-all border-l-4 {{ $order->payment_status == 'approved' ? 'border-l-emerald-500' : ($order->payment_status == 'rejected' ? 'border-l-red-500' : 'border-l-yellow-500') }}">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4 pb-4 border-b border-slate-800">
                    <div class="flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-yellow-500/20 flex items-center justify-center text-yellow-400 font-bold">{{ strtoupper(substr($order->user_email, 0, 1)) }}</div><div><p class="text-xs text-slate-500">Dibeli oleh</p><p class="font-medium text-white">{{ $order->user_email }}</p></div></div>
                    <div class="flex items-center gap-3"><span class="text-xs text-slate-500">{{ $order->created_at->format('d M Y, H:i') }}</span><span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $order->payment_status == 'approved' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : ($order->payment_status == 'rejected' ? 'bg-red-500/20 text-red-400 border border-red-500/30' : ($order->payment_status == 'paid' ? 'bg-blue-500/20 text-blue-400 border border-blue-500/30' : 'bg-amber-500/20 text-amber-400 border border-amber-500/30')) }}">{{ $order->payment_status }}</span></div>
                </div>
                <div class="grid md:grid-cols-3 gap-6 mb-5">
                    <div class="md:col-span-2 space-y-4">
                        <div><label class="block text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Link Lokasi</label><div class="p-3 bg-slate-900/50 rounded-xl border border-slate-800"><a href="{{ $order->location_link }}" target="_blank" class="text-indigo-400 hover:text-indigo-300 text-sm font-medium break-all flex items-center gap-2"><svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>{{ $order->location_link }}</a></div></div>
                        @if($order->notes)<div><label class="block text-xs font-medium text-yellow-500/80 uppercase tracking-wider mb-2 flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>Catatan dari User</label><div class="p-3 bg-yellow-900/10 rounded-xl border border-yellow-500/20"><p class="text-sm text-slate-300 italic leading-relaxed">{{ $order->notes }}</p></div></div>@endif
                    </div>
                    <div class="space-y-4">
                        <div><label class="block text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Detail Order</label><div class="grid grid-cols-2 gap-3"><div class="p-3 bg-slate-900/50 rounded-xl border border-slate-800 text-center"><p class="text-[10px] text-slate-500 mb-1">Jumlah</p><p class="text-lg font-bold text-white">{{ $order->rating_count }}</p></div><div class="p-3 bg-yellow-900/20 rounded-xl border border-yellow-500/30 text-center"><p class="text-[10px] text-yellow-400 mb-1">Total</p><p class="text-sm font-bold text-yellow-400">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p></div></div></div>
                        <div><label class="block text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Bukti TF</label>@if($hasProof)<a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="block p-2 bg-slate-900/50 rounded-xl border border-slate-800 hover:border-yellow-500/50 transition-all group"><img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti" class="w-full h-32 object-cover rounded-lg mb-2 group-hover:scale-105 transition-transform"><p class="text-[10px] text-center text-slate-400">Klik untuk perbesar</p></a>@else<div class="p-3 bg-slate-900/50 rounded-xl border border-slate-800 text-center"><p class="text-xs text-slate-500">Belum upload bukti</p></div>@endif</div>
                    </div>
                </div>
                @if($order->payment_status !== 'approved' && $order->payment_status !== 'rejected')
                <div class="flex flex-wrap gap-2 pt-4 border-t border-slate-800">
                    <form action="{{ route('admin.updateBeliRating') }}" method="POST" class="inline" onsubmit="return confirm('Yakin ACC order ini? Pastikan pembayaran valid.');">@csrf <input type="hidden" name="id" value="{{ $order->id }}"> <input type="hidden" name="status" value="approved"><button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-sm font-bold transition-all flex items-center gap-2 shadow-lg shadow-emerald-900/20"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> ACC Order (Selesai)</button></form>
                    <form action="{{ route('admin.updateBeliRating') }}" method="POST" class="inline" onsubmit="return confirm('Yakin tolak order ini?');">@csrf <input type="hidden" name="id" value="{{ $order->id }}"> <input type="hidden" name="status" value="rejected"><button type="submit" class="px-5 py-2 bg-red-600/20 hover:bg-red-600 border border-red-500/30 text-red-400 rounded-xl text-sm font-bold transition-all flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg> Tolak Order</button></form>
                </div>
                @endif
            </div>
            @empty
            <div class="glass rounded-2xl p-12 text-center border border-slate-800"><svg class="w-16 h-16 text-slate-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg><p class="text-slate-400">Belum ada order beli rating maps.</p></div>
            @endforelse
        </div>

        <!-- ==================== ORDER BELI WEBSITE STORE ==================== -->
        <div class="space-y-4 animate-fade-in" style="animation-delay:0.5s; margin-top: 2rem;">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-white flex items-center gap-2"><svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>Order Beli Website Store</h2>
                <span class="px-3 py-1 rounded-full bg-cyan-500/10 text-cyan-400 text-xs font-bold border border-cyan-500/20">{{ $beliWebsites->count() }} Order</span>
            </div>
            @forelse($beliWebsites as $order)
            @php $hasProof = $order->payment_proof ? true : false; @endphp
            <div class="glass rounded-2xl p-6 hover:border-cyan-500/30 transition-all border-l-4 border-l-cyan-500">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4 pb-4 border-b border-slate-800">
                    <div class="flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-cyan-500/20 flex items-center justify-center text-cyan-400 font-bold">{{ strtoupper(substr($order->user_email, 0, 1)) }}</div><div><p class="text-xs text-slate-500">Dibeli oleh</p><p class="font-medium text-white">{{ $order->user_email }}</p></div></div>
                    <div class="flex items-center gap-3"><span class="text-xs text-slate-500">{{ $order->created_at->format('d M Y, H:i') }}</span><span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-blue-500/20 text-blue-400 border border-blue-500/30">MENUNGGU ACC</span></div>
                </div>
                <div class="grid md:grid-cols-3 gap-6 mb-5">
                    <div class="md:col-span-2 space-y-4">
                        <div><label class="block text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Produk</label><div class="p-3 bg-cyan-900/10 rounded-xl border border-cyan-500/20"><p class="text-white font-bold">Web Store Profesional</p><p class="text-xs text-slate-400 mt-1">Laravel + Free Hosting • Desain Modern • Online 24 Jam</p></div></div>
                        @if($order->notes)<div><label class="block text-xs font-medium text-cyan-400 uppercase tracking-wider mb-2 flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>Kebutuhan User</label><div class="p-3 bg-slate-900/50 rounded-xl border border-slate-800"><p class="text-sm text-slate-300 italic leading-relaxed">{{ $order->notes }}</p></div></div>@endif
                    </div>
                    <div class="space-y-4">
                        <div><label class="block text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Total Harga</label><div class="p-3 bg-cyan-900/20 rounded-xl border border-cyan-500/30 text-center"><p class="text-[10px] text-cyan-400 mb-1">Total</p><p class="text-xl font-bold text-cyan-400">Rp 350.000</p></div></div>
                        <div><label class="block text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Bukti TF</label>@if($hasProof)<a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="block p-2 bg-slate-900/50 rounded-xl border border-slate-800 hover:border-cyan-500/50 transition-all group"><img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti" class="w-full h-32 object-cover rounded-lg mb-2 group-hover:scale-105 transition-transform"><p class="text-[10px] text-center text-slate-400">Klik untuk perbesar</p></a>@else<div class="p-3 bg-slate-900/50 rounded-xl border border-slate-800 text-center"><p class="text-xs text-slate-500">Belum upload bukti</p></div>@endif</div>
                    </div>
                </div>

                <!-- Tombol Action Admin Website (BARU: DENGAN CATATAN) -->
                @if($order->payment_status !== 'approved' && $order->payment_status !== 'rejected')
                <div class="space-y-4 pt-4 border-t border-slate-800">
                    <!-- Form Catatan Admin -->
                    <div>
                        <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Catatan Admin (Opsional)</label>
                        <textarea name="admin_notes_{{ $order->id }}" rows="2" placeholder="Contoh: Website akan diproses dalam 1-2 hari kerja..." class="input-premium w-full px-3 py-2 bg-slate-900/60 border border-slate-700/50 rounded-lg text-white text-sm focus:outline-none resize-none"></textarea>
                    </div>
                    
                    <div class="flex flex-wrap gap-2">
                        <form action="{{ route('admin.updateBeliWebsite') }}" method="POST" class="inline flex-1">
                            @csrf 
                            <input type="hidden" name="id" value="{{ $order->id }}"> 
                            <input type="hidden" name="status" value="approved">
                            <input type="hidden" name="admin_notes" id="admin_notes_approved_{{ $order->id }}" value="">
                            <button type="submit" onclick="document.getElementById('admin_notes_approved_{{ $order->id }}').value = document.querySelector('textarea[name=admin_notes_{{ $order->id }}]').value" class="w-full px-5 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-sm font-bold transition-all flex items-center justify-center gap-2 shadow-lg shadow-emerald-900/20">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> ACC Order (Selesai)
                            </button>
                        </form>
                        <form action="{{ route('admin.updateBeliWebsite') }}" method="POST" class="inline flex-1">
                            @csrf 
                            <input type="hidden" name="id" value="{{ $order->id }}"> 
                            <input type="hidden" name="status" value="rejected">
                            <input type="hidden" name="admin_notes" id="admin_notes_rejected_{{ $order->id }}" value="">
                            <button type="submit" onclick="document.getElementById('admin_notes_rejected_{{ $order->id }}').value = document.querySelector('textarea[name=admin_notes_{{ $order->id }}]').value; return confirm('Yakin tolak order ini?')" class="w-full px-5 py-2 bg-red-600/20 hover:bg-red-600 border border-red-500/30 text-red-400 rounded-xl text-sm font-bold transition-all flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg> Tolak Order
                            </button>
                        </form>
                    </div>
                </div>
                @endif
            </div>
            @empty
            <div class="glass rounded-2xl p-12 text-center border border-slate-800"><svg class="w-16 h-16 text-slate-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg><p class="text-slate-400">Belum ada order beli website store.</p></div>
            @endforelse
        </div>

    </main>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            if (sidebar.classList.contains('sidebar-hidden')) {
                sidebar.classList.remove('sidebar-hidden'); overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('sidebar-hidden'); overlay.classList.add('hidden');
            }
        }

        function toggleSaldoInput(id) {
            const type = document.querySelector(`input[name="saldo_type_${id}"]:checked`).value;
            const input = document.getElementById(`saldo_input_${id}`);
            const defaultPrice = {{ \App\Models\Setting::where('key', 'price_per_gmail')->first()->value ?? 2000 }};
            if (type === 'auto') {
                input.value = defaultPrice;
                input.readOnly = true;
            } else {
                input.value = '';
                input.readOnly = false;
                input.focus();
            }
        }

        function prepareSubmit(id, action) {
            const saldoInput = document.getElementById(`saldo_input_${id}`).value;
            const adminNotes = document.querySelector(`textarea[name="admin_notes_${id}"]`).value;
            
            document.getElementById(`saldo_input_hidden_${id}`).value = saldoInput;
            document.getElementById(`admin_notes_${action}_${id}`).value = adminNotes;
        }
    </script>
</body>
</html>