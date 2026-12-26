@extends('layouts.app')
@section('title', 'Beli Website Web Store - moy gmail')

@section('content')
    <div class="max-w-4xl mx-auto animate-fade-in">
        
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-cyan-500/20 to-blue-500/20 border border-cyan-500/30 mb-4">
                <svg class="w-8 h-8 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Beli Website Web Store</h1>
            <p class="text-slate-400 text-sm">Website profesional untuk bisnis online Anda, aktif 24 jam nonstop.</p>
        </div>

        @if(session('success_web'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm flex items-center gap-3 animate-fade-in">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('success_web') }}</span>
        </div>
        @endif

        @if(session('error_web'))
        <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-sm flex items-center gap-3 animate-fade-in">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('error_web') }}</span>
        </div>
        @endif

        <!-- INFO PRODUK -->
        <div class="glass rounded-2xl p-6 border border-cyan-500/20 bg-gradient-to-br from-cyan-900/10 to-blue-900/10 mb-6">
            <div class="flex flex-col md:flex-row gap-6 items-center">
                <div class="w-24 h-24 rounded-2xl bg-cyan-500/20 border border-cyan-500/30 flex items-center justify-center flex-shrink-0">
                    <svg class="w-12 h-12 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-xl font-bold text-white mb-2">Web Store Profesional</h3>
                    <p class="text-sm text-slate-300 leading-relaxed mb-3">
                        Website toko online modern yang dibangun dengan <strong class="text-cyan-400">Laravel</strong>, dihosting di <strong class="text-cyan-400">free hosting</strong> dengan desain yang bagus dan responsif. Cocok untuk jualan online 24 jam tanpa henti.
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-cyan-500/10 border border-cyan-500/20 text-cyan-300 text-xs rounded-full">⚡ Laravel Framework</span>
                        <span class="px-3 py-1 bg-cyan-500/10 border border-cyan-500/20 text-cyan-300 text-xs rounded-full">🌐 Free Hosting</span>
                        <span class="px-3 py-1 bg-cyan-500/10 border border-cyan-500/20 text-cyan-300 text-xs rounded-full">🎨 Desain Modern</span>
                        <span class="px-3 py-1 bg-cyan-500/10 border border-cyan-500/20 text-cyan-300 text-xs rounded-full">🕐 Online 24 Jam</span>
                        <span class="px-3 py-1 bg-cyan-500/10 border border-cyan-500/20 text-cyan-300 text-xs rounded-full">📱 Mobile Friendly</span>
                    </div>
                </div>
                <div class="text-center md:text-right flex-shrink-0">
                    <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Harga</p>
                    <p class="text-3xl font-extrabold text-cyan-400">Rp 350.000</p>
                    <p class="text-xs text-slate-500 mt-1">Sekali bayar, selamanya</p>
                </div>
            </div>
        </div>

        <!-- FORM ORDER -->
        <div class="glass rounded-2xl p-6 border border-slate-800 mb-8">
            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Form Pemesanan
            </h3>
            
            <form id="form-web" action="{{ route('beli.website.create') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">
                        Informasi Bisnis / Kebutuhan Website <span class="text-slate-600 normal-case">(Opsional)</span>
                    </label>
                    <textarea name="notes" rows="4" placeholder="Contoh: Nama toko saya 'Baju Keren', saya jualan kaos distro. Mohon website-nya ada fitur katalog produk dan keranjang belanja..." class="input-premium w-full px-4 py-3 bg-slate-900/60 border-2 border-slate-700/50 rounded-xl text-white focus:outline-none resize-none"></textarea>
                    <p class="text-xs text-slate-500 mt-1">Ceritakan kebutuhan website Anda agar admin bisa menyesuaikan. Maksimal 1000 karakter.</p>
                </div>

                <div class="p-4 bg-cyan-900/20 border border-cyan-500/30 rounded-xl flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-400 uppercase tracking-wider">Total Pembayaran</p>
                        <p class="text-2xl font-bold text-cyan-400">Rp 350.000</p>
                    </div>
                    <svg class="w-10 h-10 text-cyan-400/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>

                <button type="button" onclick="konfirmasiBeli()" class="w-full py-4 bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white font-semibold rounded-xl shadow-lg transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Pesan Sekarang
                </button>
            </form>
        </div>

        <!-- RIWAYAT PEMBELIAN -->
        @if($riwayat->count() > 0)
        <div class="glass rounded-2xl p-6 border border-slate-800">
            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                Riwayat Pembelian Website
            </h3>
            <div class="space-y-3">
                @foreach($riwayat as $item)
                <div class="p-4 bg-slate-900/50 rounded-xl border border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex-1 min-w-0">
                        <p class="text-white font-medium">Web Store Profesional</p>
                        <p class="text-xs text-slate-500 mt-1">{{ $item->created_at->format('d M Y, H:i') }}</p>
                        @if($item->notes)
                        <p class="text-xs text-slate-400 mt-1 italic truncate">"{{ $item->notes }}"</p>
                        @endif
                        
                        <!-- Catatan Admin (BARU) -->
                        @if($item->admin_notes)
                        <div class="mt-2 p-2 {{ $item->payment_status == 'approved' ? 'bg-emerald-900/20 border border-emerald-500/20' : ($item->payment_status == 'rejected' ? 'bg-red-900/20 border border-red-500/20' : 'bg-slate-800/50 border border-slate-700') }} rounded-lg">
                            <p class="text-[10px] font-medium {{ $item->payment_status == 'approved' ? 'text-emerald-400' : ($item->payment_status == 'rejected' ? 'text-red-400' : 'text-slate-400') }} mb-1">Catatan Admin:</p>
                            <p class="text-xs text-slate-300">{{ $item->admin_notes }}</p>
                        </div>
                        @endif
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-xs text-slate-500">Total</p>
                            <p class="text-cyan-400 font-bold">Rp 350.000</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-medium 
                            {{ $item->payment_status == 'approved' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 
                               ($item->payment_status == 'rejected' ? 'bg-red-500/20 text-red-400 border border-red-500/30' : 
                               ($item->payment_status == 'paid' ? 'bg-blue-500/20 text-blue-400 border border-blue-500/30' : 
                               ($item->payment_status == 'cancelled' ? 'bg-slate-500/20 text-slate-400 border border-slate-500/30' : 'bg-slate-500/20 text-slate-400 border border-slate-500/30'))) }}">
                            {{ $item->payment_status == 'approved' ? 'Selesai' : 
                               ($item->payment_status == 'rejected' ? 'Ditolak' : 
                               ($item->payment_status == 'paid' ? 'Menunggu ACC' : 
                               ($item->payment_status == 'cancelled' ? 'Dibatalkan' : 'Expired'))) }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- MODAL KONFIRMASI -->
    <div id="modal-konfirmasi" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="glass rounded-2xl p-6 max-w-md w-full animate-fade-in">
            <div class="w-16 h-16 rounded-full bg-cyan-500/20 border-2 border-cyan-500/30 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-white mb-2 text-center">Konfirmasi Pemesanan</h3>
            <p class="text-slate-400 text-sm text-center mb-4">Apakah data pemesanan sudah benar?</p>
            
            <div class="bg-slate-900/50 rounded-xl p-4 mb-5 space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-slate-400">Produk:</span><span class="text-white font-medium">Web Store Profesional</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Harga:</span><span class="text-cyan-400 font-bold text-lg">Rp 350.000</span></div>
                <div class="pt-2 border-t border-slate-700">
                    <p class="text-xs text-slate-500 mb-1">Catatan Anda:</p>
                    <p class="text-slate-300 text-xs italic" id="confirm-notes">-</p>
                </div>
            </div>

            <div class="flex gap-3">
                <button onclick="closeModal('modal-konfirmasi')" class="flex-1 py-3 bg-slate-700 hover:bg-slate-600 text-white rounded-xl transition-all">Cek Lagi</button>
                <button onclick="document.getElementById('form-web').submit()" class="flex-1 py-3 bg-gradient-to-r from-cyan-600 to-blue-600 text-white rounded-xl transition-all font-medium">Ya, Pesan</button>
            </div>
        </div>
    </div>

    <script>
        function konfirmasiBeli() {
            const form = document.getElementById('form-web');
            if (!form.checkValidity()) { form.reportValidity(); return; }
            const notes = document.querySelector('textarea[name="notes"]').value || '(Tidak ada catatan)';
            document.getElementById('confirm-notes').textContent = notes;
            document.getElementById('modal-konfirmasi').classList.remove('hidden');
        }
        function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
    </script>
@endsection