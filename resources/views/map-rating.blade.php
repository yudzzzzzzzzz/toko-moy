@extends('layouts.app')
@section('title', 'Tugas Rating Maps - moy gmail')

@section('content')
    <div class="max-w-4xl mx-auto animate-fade-in">
        
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-orange-500/20 to-red-500/20 border border-orange-500/30 mb-4">
                <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Tugas Rating Maps</h1>
            <p class="text-slate-400 text-sm">Dapatkan Rp 500 untuk setiap akun yang digunakan untuk rating bintang 5.</p>
            
            <!-- Badge Status -->
            <div class="mt-4 inline-flex items-center gap-2 px-4 py-1.5 rounded-full {{ $mapStatus === 'open' ? 'bg-emerald-500/10 border border-emerald-500/20' : 'bg-red-500/10 border border-red-500/20' }}">
                <span class="w-2 h-2 rounded-full {{ $mapStatus === 'open' ? 'bg-emerald-400 animate-pulse' : 'bg-red-400' }}"></span>
                <span class="text-xs font-medium {{ $mapStatus === 'open' ? 'text-emerald-300' : 'text-red-300' }}">
                    Status: {{ $mapStatus === 'open' ? 'Tugas Tersedia' : 'Tidak Ada Tugas' }}
                </span>
            </div>
        </div>

        @if(session('success_map'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm flex items-center gap-3 animate-fade-in">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('success_map') }}</span>
        </div>
        @endif

        <!-- KONDISI: STATUS CLOSED -->
        @if($mapStatus === 'closed')
        <div class="glass rounded-2xl p-12 border border-slate-800 text-center animate-fade-in">
            <div class="w-20 h-20 rounded-full bg-slate-800/50 border border-slate-700 flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
            </div>
            <h2 class="text-2xl font-bold text-white mb-3">Maaf, Lagi Tidak Ada Tugas</h2>
            <p class="text-slate-400 mb-6 max-w-md mx-auto">Saat ini belum ada tugas rating maps yang tersedia. Silakan cek kembali nanti atau kerjakan tugas lainnya.</p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ route('gmail.create') }}" class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold rounded-xl transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    Ke Halaman Stor
                </a>
                <a href="{{ route('riwayat.stor') }}" class="px-6 py-3 bg-slate-800/50 hover:bg-slate-800 border border-slate-700 text-white font-semibold rounded-xl transition-all">
                    Lihat Riwayat
                </a>
            </div>
        </div>

        @else
        <!-- KONDISI: STATUS OPEN (TAMPILKAN FORM) -->

        <!-- FORM TUGAS -->
        <div class="glass rounded-2xl p-6 border border-slate-800 mb-8">
            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Kirim Tugas Baru
            </h3>
            
            <form action="{{ route('map.rating.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                
                <!-- Link Lokasi -->
                <div>
                    <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Link Lokasi Google Maps</label>
                    <input type="url" name="location_link" required placeholder="https://maps.app.goo.gl/..." class="input-premium w-full px-4 py-3 bg-slate-900/60 border-2 border-slate-700/50 rounded-xl text-white focus:outline-none">
                </div>

                <!-- Jumlah Akun & Harga -->
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Jumlah Akun untuk Rating</label>
                        <input type="number" name="account_count" id="account_count" required min="1" value="1" class="input-premium w-full px-4 py-3 bg-slate-900/60 border-2 border-slate-700/50 rounded-xl text-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Total Harga (Rp 500/akun)</label>
                        <div class="px-4 py-3 bg-emerald-900/20 border border-emerald-500/30 rounded-xl text-emerald-400 font-bold text-lg">
                            Rp <span id="total_price">500</span>
                        </div>
                    </div>
                </div>

                <!-- Upload Foto Bukti -->
                <div>
                    <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Foto Bukti Rating (Wajib Bintang 5)</label>
                    <p class="text-xs text-slate-500 mb-3">Upload screenshot bukti rating. Bisa upload banyak foto sekaligus (unlimited).</p>
                    <input type="file" name="photos[]" multiple accept="image/*" required class="block w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-500 cursor-pointer bg-slate-900/60 border border-slate-700/50 rounded-xl">
                    <div id="preview-container" class="flex flex-wrap gap-2 mt-4"></div>
                </div>

                <button type="submit" class="w-full py-4 bg-gradient-to-r from-orange-600 to-red-600 hover:from-orange-500 hover:to-red-500 text-white font-semibold rounded-xl shadow-lg transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    Kirim Tugas
                </button>
            </form>
        </div>

        <!-- RIWAYAT TUGAS -->
        <div class="glass rounded-2xl p-6 border border-slate-800">
            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Riwayat Tugas
            </h3>
            <div class="space-y-3">
                @forelse($riwayat as $item)
                <div class="p-4 bg-slate-900/50 rounded-xl border border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex-1 min-w-0">
                        <p class="text-white font-medium truncate">{{ $item->location_link }}</p>
                        <p class="text-xs text-slate-500 mt-1">{{ $item->created_at->format('d M Y, H:i') }} • {{ $item->account_count }} Akun</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-xs text-slate-500">Pendapatan</p>
                            <p class="text-emerald-400 font-bold">Rp {{ number_format($item->price) }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $item->status == 'approved' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : ($item->status == 'rejected' ? 'bg-red-500/20 text-red-400 border border-red-500/30' : 'bg-amber-500/20 text-amber-400 border border-amber-500/30') }}">
                            {{ $item->status == 'approved' ? 'ACC' : ($item->status == 'rejected' ? 'Ditolak' : 'Menunggu') }}
                        </span>
                    </div>
                </div>
                @empty
                <p class="text-slate-500 text-center py-4">Belum ada riwayat tugas rating.</p>
                @endforelse
            </div>
        </div>

        @endif
    </div>

    <script>
        // Hitung Harga Otomatis
        const accountInput = document.getElementById('account_count');
        const priceDisplay = document.getElementById('total_price');
        
        if (accountInput && priceDisplay) {
            accountInput.addEventListener('input', function() {
                const count = parseInt(this.value) || 0;
                priceDisplay.textContent = (count * 500).toLocaleString('id-ID');
            });

            // Preview Foto
            document.querySelector('input[type="file"]').addEventListener('change', function(e) {
                const container = document.getElementById('preview-container');
                container.innerHTML = '';
                Array.from(e.target.files).forEach(file => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'w-16 h-16 object-cover rounded-lg border border-slate-700';
                        container.appendChild(img);
                    }
                    reader.readAsDataURL(file);
                });
            });
        }
    </script>
@endsection