<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control User - moy gmail</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .input-premium { transition: all 0.3s; }
        .input-premium:focus { box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.3); border-color: rgba(99, 102, 241, 0.6); }
        .glow-bg { background: radial-gradient(circle at 50% 0%, rgba(99, 102, 241, 0.15) 0%, transparent 60%); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.5s ease-out forwards; }
        .brand-gradient { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .sidebar { transition: transform 0.3s ease-in-out; }
        .sidebar-hidden { transform: translateX(-100%); }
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
            <a href="{{ route('admin.withdrawalControl') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all text-slate-400 hover:bg-slate-800 hover:text-white border border-transparent">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Kontrol Penarikan
            </a>
            <a href="{{ route('admin.userControl') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all bg-indigo-600/20 text-indigo-400 border border-indigo-500/30">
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
            <h1 class="text-3xl font-bold text-white mb-2">Control Akun User 👥</h1>
            <p class="text-slate-400">Kelola saldo, password, dan akun user. IP address tercatat otomatis saat pendaftaran.</p>
        </div>

        <div class="space-y-4 animate-fade-in" style="animation-delay:0.1s;">
            @forelse($users as $user)
            <div class="glass rounded-2xl p-6 hover:border-indigo-500/30 transition-all">
                
                <!-- Info User & IP -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4 pb-4 border-b border-slate-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold">
                            {{ strtoupper(substr($user->email, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Email User</p>
                            <p class="font-medium text-white">{{ $user->email }}</p>
                        </div>
                    </div>
                    <div class="flex flex-col md:items-end gap-1">
                        <div class="text-left md:text-right">
                            <p class="text-xs text-slate-500">Saldo Saat Ini</p>
                            <p class="text-2xl font-bold text-emerald-400">Rp {{ number_format($user->saldo) }}</p>
                        </div>
                        <div class="flex items-center gap-2 bg-slate-800/50 px-3 py-1 rounded-lg border border-slate-700/50">
                            <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="text-xs text-slate-400 font-mono">IP: {{ $user->ip_address ?? 'Tidak tercatat' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Action Forms (3 Kolom) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    
                    <!-- 1. Update Saldo -->
                    <form action="{{ route('admin.updateBalance') }}" method="POST" class="flex flex-col gap-2">
                        @csrf <input type="hidden" name="user_id" value="{{ $user->id }}">
                        <label class="text-xs font-medium text-slate-400 uppercase">Update Saldo</label>
                        <div class="flex gap-2">
                            <input type="number" name="amount" required min="1" placeholder="Nominal" class="input-premium flex-1 px-3 py-2 bg-slate-900/60 border border-slate-700/50 rounded-lg text-white text-sm focus:outline-none">
                            <select name="action" class="input-premium px-3 py-2 bg-slate-900/60 border border-slate-700/50 rounded-lg text-white text-sm focus:outline-none">
                                <option value="add">Tambah</option>
                                <option value="subtract">Kurang</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-medium rounded-lg transition-all">Update Saldo</button>
                    </form>

                    <!-- 2. Ubah Password -->
                    <form action="{{ route('admin.changePassword') }}" method="POST" class="flex flex-col gap-2">
                        @csrf <input type="hidden" name="user_id" value="{{ $user->id }}">
                        <label class="text-xs font-medium text-slate-400 uppercase">Ubah Password</label>
                        <input type="text" name="new_password" required minlength="6" placeholder="Password baru (min 6)" class="input-premium w-full px-3 py-2 bg-slate-900/60 border border-slate-700/50 rounded-lg text-white text-sm focus:outline-none">
                        <button type="submit" class="w-full py-2 bg-amber-600 hover:bg-amber-500 text-white text-sm font-medium rounded-lg transition-all">Ganti Password</button>
                    </form>

                    <!-- 3. Hapus Akun -->
                    <form action="{{ route('admin.deleteUser') }}" method="POST" class="flex flex-col gap-2" onsubmit="return confirm('Yakin mau hapus akun {{ $user->email }}? Tindakan ini tidak bisa dibatalkan.');">
                        @csrf <input type="hidden" name="user_id" value="{{ $user->id }}">
                        <label class="text-xs font-medium text-slate-400 uppercase">Hapus Akun</label>
                        <div class="flex-1 flex items-center justify-center bg-slate-900/30 border border-slate-800 rounded-lg p-2">
                            <span class="text-xs text-slate-500">Hapus permanen</span>
                        </div>
                        <button type="submit" class="w-full py-2 bg-red-900/50 hover:bg-red-600 border border-red-500/30 text-red-400 hover:text-white text-sm font-medium rounded-lg transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            Hapus Akun
                        </button>
                    </form>

                </div>
            </div>
            @empty
            <div class="glass rounded-2xl p-12 text-center">
                <p class="text-slate-400">Belum ada user yang terdaftar.</p>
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
    </script>
</body>
</html>