@extends('layouts.app')
@section('title', 'Dashboard Stor - moy gmail')

@section('content')
    <!-- RUNNING TEXT / MARQUEE -->
    <div class="w-full overflow-hidden bg-gradient-to-r from-indigo-600/20 via-purple-600/20 to-indigo-600/20 border border-indigo-500/20 rounded-xl py-2 mb-6">
        <div class="animate-marquee whitespace-nowrap">
            <span class="text-indigo-300 font-medium text-sm mx-8">🎉 Selamat datang di moy gmail</span>
            <span class="text-purple-300 font-medium text-sm mx-8">💰 Harga storan: Rp {{ number_format($pricePerGmail) }} per Gmail</span>
            <span class="text-indigo-300 font-medium text-sm mx-8">⚡ Proses cepat & aman</span>
            <span class="text-purple-300 font-medium text-sm mx-8">🔒 Data terenkripsi AES-256</span>
            <span class="text-indigo-300 font-medium text-sm mx-8">🎉 Selamat datang di moy gmail</span>
            <span class="text-purple-300 font-medium text-sm mx-8">💰 Harga storan: Rp {{ number_format($pricePerGmail) }} per Gmail</span>
        </div>
    </div>

    <style>
        @keyframes marquee {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
        .animate-marquee {
            display: inline-block;
            animation: marquee 20s linear infinite;
        }
    </style>

    @if(session('success_stor'))
    <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm flex items-center gap-3 animate-fade-in">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <span>{{ session('success_stor') }}</span>
    </div>
    @endif
    @if(session('success_tarik'))
    <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm flex items-center gap-3 animate-fade-in">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <span>{{ session('success_tarik') }}</span>
    </div>
    @endif
    @if(session('error_tarik'))
    <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-sm flex items-center gap-3 animate-fade-in">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <span>{{ session('error_tarik') }}</span>
    </div>
    @endif
    @if(session('error_stor'))
    <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-sm flex items-center gap-3 animate-fade-in">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <span>{{ session('error_stor') }}</span>
    </div>
    @endif

    <!-- SALDO -->
    <div class="glass rounded-2xl p-6 animate-fade-in relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <p class="text-slate-400 text-sm">Total Saldo Kamu</p>
                    {{-- BADGE STATUS STORAN GLOBAL --}}
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $storanStatus === 'open' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-red-500/20 text-red-400 border border-red-500/30' }}">
                        {{ $storanStatus }}
                    </span>
                </div>
                <h2 class="text-4xl font-bold text-white">Rp {{ number_format($saldo) }}</h2>
                <p class="text-xs text-slate-500 mt-2">*1 Gmail = Rp {{ number_format($pricePerGmail) }} (masuk otomatis saat admin ACC)</p>
            </div>
            <button onclick="openModal('modal-tarik')" class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/30 transition-all transform hover:scale-105 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Tarik
            </button>
        </div>
    </div>

    <!-- FORM STOR -->
    <div class="glass rounded-2xl p-6 animate-fade-in" style="animation-delay:0.1s;">
        <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
            Form Stor Gmail
        </h3>

        <!-- INFO HARGA -->
        <div class="mb-5 p-4 bg-gradient-to-r from-indigo-900/30 to-purple-900/30 border border-indigo-500/30 rounded-xl flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-indigo-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Harga per Gmail</p>
                    <p class="text-lg font-bold text-white">Rp <span id="price-display">{{ number_format($pricePerGmail) }}</span></p>
                </div>
            </div>
            <div class="text-center sm:text-right">
                <p class="text-xs text-slate-400">Total Gmail: <span id="count-display" class="text-white font-bold">1</span></p>
                <p class="text-xs text-slate-400 mt-1">Total Harga:</p>
                <p class="text-2xl font-bold text-emerald-400">Rp <span id="total-display">{{ number_format($pricePerGmail) }}</span></p>
            </div>
        </div>

        <form id="form-stor" action="{{ route('gmail.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Akun Gmail</label>
                <div id="email-container" class="space-y-3">
                    <div class="flex gap-2">
                        <input type="email" name="emails[]" required value="" class="input-premium flex-1 px-4 py-3 bg-slate-900/60 border-2 border-slate-700/50 rounded-xl text-white focus:outline-none">
                    </div>
                </div>
                <button type="button" onclick="addEmail()" class="mt-3 w-full py-2.5 bg-slate-800/50 hover:bg-slate-700/50 border border-slate-700/50 text-slate-300 rounded-xl transition-all flex items-center justify-center gap-2 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Email Lagi
                </button>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Password Google</label>
                <input type="password" name="password" required value="" class="input-premium w-full px-4 py-3 bg-slate-900/60 border-2 border-slate-700/50 rounded-xl text-white focus:outline-none">
                <p class="mt-2 text-xs text-slate-500">Password yang sama akan digunakan untuk semua email di atas</p>
            </div>
            <button type="button" onclick="konfirmasiStor()" class="w-full py-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/30 transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2">
                <span>Mulai Stor</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </button>
        </form>
    </div>

    <!-- MODAL TARIK -->
    <div id="modal-tarik" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="glass rounded-2xl p-6 max-w-md w-full animate-fade-in">
            <h3 class="text-xl font-bold text-white mb-4">Tarik Saldo</h3>
            <form action="{{ route('tarik.saldo') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-400 uppercase mb-2">E-Wallet</label>
                    <input type="text" name="ewallet" value="Dana" readonly class="w-full px-4 py-3 bg-slate-900/60 border border-slate-700/50 rounded-xl text-slate-400 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-400 uppercase mb-2">Nomor</label>
                    <input type="text" name="nomor" required value="" class="input-premium w-full px-4 py-3 bg-slate-900/60 border-2 border-slate-700/50 rounded-xl text-white focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-400 uppercase mb-2">Atas Nama</label>
                    <input type="text" name="atas_nama" required value="" class="input-premium w-full px-4 py-3 bg-slate-900/60 border-2 border-slate-700/50 rounded-xl text-white focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-400 uppercase mb-2">Nominal (Min. Rp 1.000)</label>
                    <input type="number" name="nominal" required min="1000" value="" class="input-premium w-full px-4 py-3 bg-slate-900/60 border-2 border-slate-700/50 rounded-xl text-white focus:outline-none">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeModal('modal-tarik')" class="flex-1 py-3 bg-slate-700 hover:bg-slate-600 text-white rounded-xl transition-all">Batal</button>
                    <button type="submit" class="flex-1 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl transition-all font-medium">Tarik Sekarang</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL KONFIRMASI STOR -->
    <div id="modal-konfirmasi" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="glass rounded-2xl p-6 max-w-sm w-full animate-fade-in text-center">
            <div class="w-16 h-16 rounded-full bg-amber-500/20 border-2 border-amber-500/30 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-white mb-2">Konfirmasi Data</h3>
            <p class="text-slate-400 text-sm mb-2">Anda yakin data storan Gmail sudah benar?</p>
            <p class="text-emerald-400 font-bold text-lg mb-6">Total: Rp <span id="confirm-total">{{ number_format($pricePerGmail) }}</span></p>
            <div class="flex gap-3">
                <button onclick="closeModal('modal-konfirmasi')" class="flex-1 py-3 bg-slate-700 hover:bg-slate-600 text-white rounded-xl transition-all">Cek Lagi</button>
                <button onclick="document.getElementById('form-stor').submit()" class="flex-1 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl transition-all font-medium">Benar</button>
            </div>
        </div>
    </div>

    <script>
        const PRICE_PER_GMAIL = {{ $pricePerGmail }};

        function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
        function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

        function updateTotalPrice() {
            const emails = document.querySelectorAll('input[name="emails[]"]');
            const count = emails.length;
            const total = count * PRICE_PER_GMAIL;
            
            document.getElementById('count-display').textContent = count;
            document.getElementById('total-display').textContent = total.toLocaleString('id-ID');
            document.getElementById('confirm-total').textContent = total.toLocaleString('id-ID');
        }

        function addEmail() {
            const container = document.getElementById('email-container');
            const div = document.createElement('div');
            div.className = 'flex gap-2 animate-fade-in';
            div.innerHTML = `<input type="email" name="emails[]" required value="" class="input-premium flex-1 px-4 py-3 bg-slate-900/60 border-2 border-slate-700/50 rounded-xl text-white focus:outline-none"><button type="button" onclick="this.parentElement.remove(); updateTotalPrice();" class="px-3 py-2 bg-red-500/10 border border-red-500/30 text-red-400 rounded-xl"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>`;
            container.appendChild(div);
            updateTotalPrice();
        }

        function konfirmasiStor() {
            const form = document.getElementById('form-stor');
            if (form.checkValidity()) openModal('modal-konfirmasi');
            else form.reportValidity();
        }

        updateTotalPrice();
    </script>
@endsection