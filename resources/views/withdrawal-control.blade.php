<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontrol Penarikan - moy gmail</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); }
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
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all text-slate-400 hover:bg-slate-800 hover:text-white border border-transparent">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                Inbox Storan
            </a>
            <a href="{{ route('admin.withdrawalControl') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all bg-indigo-600/20 text-indigo-400 border border-indigo-500/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Kontrol Penarikan
            </a>
            <a href="{{ route('admin.userControl') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all text-slate-400 hover:bg-slate-800 hover:text-white border border-transparent">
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
            <h1 class="text-3xl font-bold text-white mb-2">Kontrol Penarikan 💸</h1>
            <p class="text-slate-400">Tinjau dan proses permintaan penarikan saldo dari user.</p>
        </div>

        <!-- STATS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8 animate-fade-in" style="animation-delay:0.1s;">
            <div class="glass p-6 rounded-2xl">
                <p class="text-slate-400 text-sm mb-1">Total Penarikan</p>
                <p class="text-3xl font-bold text-white">{{ $withdrawals->count() }}</p>
            </div>
            <div class="glass p-6 rounded-2xl">
                <p class="text-slate-400 text-sm mb-1">Menunggu</p>
                <p class="text-3xl font-bold text-amber-400">{{ $withdrawals->where('status', 'pending')->count() }}</p>
            </div>
            <div class="glass p-6 rounded-2xl">
                <p class="text-slate-400 text-sm mb-1">Berhasil</p>
                <p class="text-3xl font-bold text-emerald-400">{{ $withdrawals->where('status', 'success')->count() }}</p>
            </div>
        </div>

        <!-- DAFTAR PENARIKAN -->
        <div class="space-y-4 animate-fade-in" style="animation-delay:0.2s;">
            <h2 class="text-xl font-semibold text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                Daftar Permintaan Penarikan
            </h2>

            @forelse($withdrawals as $wd)
            <div class="glass rounded-2xl p-6 hover:border-indigo-500/30 transition-all">
                
                <!-- Header: User + Status + Tanggal -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4 pb-4 border-b border-slate-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold">
                            {{ strtoupper(substr($wd->user_email, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">User</p>
                            <p class="font-medium text-white">{{ $wd->user_email }}</p>
                        </div>
                    </div>
                    <div class="flex flex-col md:items-end gap-1">
                        <span class="px-3 py-1 rounded-full text-xs font-medium w-fit
                            {{ $wd->status == 'success' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : ($wd->status == 'rejected' ? 'bg-red-500/20 text-red-400 border border-red-500/30' : 'bg-amber-500/20 text-amber-400 border border-amber-500/30') }}">
                            {{ $wd->status == 'success' ? 'Berhasil' : ($wd->status == 'rejected' ? 'Ditolak' : 'Menunggu') }}
                        </span>
                        <span class="text-xs text-slate-500">{{ $wd->created_at->format('d M Y, H:i') }}</span>
                    </div>
                </div>

                <!-- Detail Penarikan -->
                <div class="grid md:grid-cols-3 gap-4 mb-5">
                    <div>
                        <label class="block text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">E-Wallet</label>
                        <div class="flex items-center gap-2 p-3 bg-slate-900/50 rounded-xl border border-slate-800">
                            <svg class="w-5 h-5 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                            <span class="text-white font-medium text-sm">{{ $wd->ewallet }}</span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Nomor</label>
                        <div class="flex items-center gap-2 p-3 bg-slate-900/50 rounded-xl border border-slate-800">
                            <svg class="w-5 h-5 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span class="text-white font-mono text-sm flex-1">{{ $wd->nomor }}</span>
                            <button onclick="copyText('{{ $wd->nomor }}')" class="text-slate-500 hover:text-indigo-400 transition-colors" title="Salin">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-500 uppercase tracking-wider mb-2">Atas Nama</label>
                        <div class="flex items-center gap-2 p-3 bg-slate-900/50 rounded-xl border border-slate-800">
                            <svg class="w-5 h-5 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            <span class="text-white text-sm flex-1">{{ $wd->atas_nama }}</span>
                        </div>
                    </div>
                </div>

                <!-- Nominal Besar -->
                <div class="mb-5 p-4 bg-gradient-to-r from-emerald-900/20 to-teal-900/20 border border-emerald-500/20 rounded-xl">
                    <p class="text-xs text-emerald-400 uppercase tracking-wider mb-1">Nominal Penarikan</p>
                    <p class="text-3xl font-bold text-emerald-400">Rp {{ number_format($wd->nominal) }}</p>
                </div>

                <!-- Tombol Action -->
                <div class="flex flex-wrap gap-2">
                    @if($wd->status !== 'success')
                    <form action="{{ route('admin.updateWithdrawal') }}" method="POST" class="inline" onsubmit="return confirm('Yakin ACC penarikan Rp {{ number_format($wd->nominal) }} untuk {{ $wd->user_email }}?');">
                        @csrf <input type="hidden" name="withdrawal_id" value="{{ $wd->id }}"> <input type="hidden" name="status" value="success">
                        <button type="submit" class="px-5 py-2.5 bg-emerald-600/20 hover:bg-emerald-600/30 border border-emerald-500/30 text-emerald-400 rounded-xl text-sm font-medium transition-all flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> ACC (Berhasil)
                        </button>
                    </form>
                    @endif
                    @if($wd->status !== 'rejected')
                    <form action="{{ route('admin.updateWithdrawal') }}" method="POST" class="inline" onsubmit="return confirm('Yakin TOLAK penarikan ini? Saldo akan dikembalikan ke user.');">
                        @csrf <input type="hidden" name="withdrawal_id" value="{{ $wd->id }}"> <input type="hidden" name="status" value="rejected">
                        <button type="submit" class="px-5 py-2.5 bg-red-600/20 hover:bg-red-600/30 border border-red-500/30 text-red-400 rounded-xl text-sm font-medium transition-all flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg> Tolak
                        </button>
                    </form>
                    @endif
                    @if($wd->status !== 'pending')
                    <form action="{{ route('admin.updateWithdrawal') }}" method="POST" class="inline">
                        @csrf <input type="hidden" name="withdrawal_id" value="{{ $wd->id }}"> <input type="hidden" name="status" value="pending">
                        <button type="submit" class="px-5 py-2.5 bg-amber-600/20 hover:bg-amber-600/30 border border-amber-500/30 text-amber-400 rounded-xl text-sm font-medium transition-all flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Kembalikan ke Pending
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            @empty
            <div class="glass rounded-2xl p-12 text-center">
                <svg class="w-16 h-16 text-slate-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <p class="text-slate-400">Belum ada permintaan penarikan dari user.</p>
            </div>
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
        function copyText(text) {
            navigator.clipboard.writeText(text).then(() => alert('Nomor disalin: ' + text));
        }
    </script>
</body>
</html>