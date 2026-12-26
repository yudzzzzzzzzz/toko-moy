@extends('layouts.app')
@section('title', 'Beli Jasa Rating Maps - moy gmail')

@section('content')
    <div class="max-w-4xl mx-auto animate-fade-in">
        
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-yellow-500/20 to-orange-500/20 border border-yellow-500/30 mb-4">
                <svg class="w-8 h-8 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Beli Jasa Rating Maps</h1>
            <p class="text-slate-400 text-sm">Tingkatkan rating Google Maps bisnis Anda. Harga Rp 2.000 per rating bintang 5.</p>
        </div>

        @if(session('success_beli'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm flex items-center gap-3 animate-fade-in">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('success_beli') }}</span>
        </div>
        @endif

        @if(session('error_beli'))
        <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-sm flex items-center gap-3 animate-fade-in">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('error_beli') }}</span>
        </div>
        @endif

        <!-- FORM BELI -->
        <div class="glass rounded-2xl p-6 border border-slate-800 mb-8">
            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Form Pembelian
            </h3>
            
            @if($activeLink)
            <form id="form-beli" action="{{ route('beli.rating.create') }}" method="POST" class="space-y-5">
                @csrf
                
                <!-- Link Lokasi (READ ONLY) -->
                <div>
                    <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Link Tugas Rating Aktif (Dari Admin)</label>
                    <div class="flex items-center gap-2 p-4 bg-slate-900/60 border-2 border-yellow-500/30 rounded-xl text-yellow-400">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                        <a href="{{ $activeLink }}" target="_blank" class="text-sm font-medium truncate hover:underline">{{ $activeLink }}</a>
                        <span class="ml-auto text-[10px] bg-yellow-500/20 px-2 py-1 rounded border border-yellow-500/30">Terkunci</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">Link ini ditentukan oleh admin dan tidak dapat diubah.</p>
                </div>

                <!-- Jumlah Rating & Total Harga -->
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Jumlah Rating Bintang 5</label>
                        <input type="number" name="rating_count" id="rating_count" required min="1" max="1000" value="1" class="input-premium w-full px-4 py-3 bg-slate-900/60 border-2 border-slate-700/50 rounded-xl text-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Total Harga (Rp 2.000/rating)</label>
                        <div class="px-4 py-3 bg-yellow-900/20 border border-yellow-500/30 rounded-xl text-yellow-400 font-bold text-lg">
                            Rp <span id="total_price">2.000</span>
                        </div>
                    </div>
                </div>

                <!-- Catatan Opsional -->
                <div>
                    <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">
                        Catatan Opsional <span class="text-slate-600 normal-case">(Untuk Admin/Pengerja)</span>
                    </label>
                    <textarea name="notes" rows="3" placeholder="Contoh: Mohon rating diberikan pada jam kerja..." class="input-premium w-full px-4 py-3 bg-slate-900/60 border-2 border-slate-700/50 rounded-xl text-white focus:outline-none resize-none"></textarea>
                    <p class="text-xs text-slate-500 mt-1">Maksimal 500 karakter. Kosongkan jika tidak ada.</p>
                </div>

                <button type="button" onclick="konfirmasiBeli()" class="w-full py-4 bg-gradient-to-r from-yellow-600 to-orange-600 hover:from-yellow-500 hover:to-orange-500 text-white font-semibold rounded-xl shadow-lg transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Beli Sekarang
                </button>
            </form>
            @else
            <!-- STATE: TIDAK ADA LINK AKTIF -->
            <div class="text-center py-12">
                <div class="w-20 h-20 rounded-full bg-slate-800/50 border border-slate-700 flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h2 class="text-2xl font-bold text-white mb-3">Sedang Tidak Ada Tugas Aktif</h2>
                <p class="text-slate-400 mb-6 max-w-md mx-auto">Admin belum menentukan link Google Maps untuk tugas rating saat ini. Silakan cek kembali nanti.</p>
                <a href="{{ route('gmail.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-slate-800 hover:bg-slate-700 text-white font-semibold rounded-xl transition-all">
                    Kembali ke Dashboard
                </a>
            </div>
            @endif
        </div>

        <!-- RIWAYAT PEMBELIAN -->
        @if($riwayat->count() > 0)
        <div class="glass rounded-2xl p-6 border border-slate-800">
            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                Riwayat Pembelian
            </h3>
            <div class="space-y-3">
                @foreach($riwayat as $item)
                <div class="p-4 bg-slate-900/50 rounded-xl border border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex-1 min-w-0">
                        <p class="text-white font-medium truncate">{{ $item->location_link }}</p>
                        <p class="text-xs text-slate-500 mt-1">{{ $item->created_at->format('d M Y, H:i') }} • {{ $item->rating_count }} Rating</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-xs text-slate-500">Total</p>
                            <p class="text-yellow-400 font-bold">Rp {{ number_format($item->total_price, 0, ',', '.') }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-medium 
                            {{ $item->payment_status == 'approved' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 
                               ($item->payment_status == 'rejected' ? 'bg-red-500/20 text-red-400 border border-red-500/30' : 
                               ($item->payment_status == 'paid' ? 'bg-blue-500/20 text-blue-400 border border-blue-500/30' : 
                               'bg-slate-500/20 text-slate-400 border border-slate-500/30')) }}">
                            {{ $item->payment_status == 'approved' ? 'Selesai' : 
                               ($item->payment_status == 'rejected' ? 'Ditolak' : 
                               ($item->payment_status == 'paid' ? 'Menunggu ACC' : 'Expired')) }}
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
            <div class="w-16 h-16 rounded-full bg-yellow-500/20 border-2 border-yellow-500/30 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-white mb-2 text-center">Konfirmasi Pembelian</h3>
            <p class="text-slate-400 text-sm text-center mb-4">Apakah data pembelian sudah benar?</p>
            
            <div class="bg-slate-900/50 rounded-xl p-4 mb-5 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-400">Link Maps:</span>
                    <span class="text-yellow-400 font-medium truncate ml-2 max-w-[200px]">{{ $activeLink }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Jumlah Rating:</span>
                    <span class="text-white font-bold" id="confirm-count">-</span>
                </div>
                <div class="flex justify-between pt-2 border-t border-slate-700">
                    <span class="text-slate-400">Total Bayar:</span>
                    <span class="text-yellow-400 font-bold text-lg" id="confirm-total">-</span>
                </div>
            </div>

            <div class="flex gap-3">
                <button onclick="closeModal('modal-konfirmasi')" class="flex-1 py-3 bg-slate-700 hover:bg-slate-600 text-white rounded-xl transition-all">Cek Lagi</button>
                <button onclick="document.getElementById('form-beli').submit()" class="flex-1 py-3 bg-gradient-to-r from-yellow-600 to-orange-600 text-white rounded-xl transition-all font-medium">Ya, Benar</button>
            </div>
        </div>
    </div>

    <script>
        const PRICE_PER_RATING = 2000;

        function updateTotal() {
            const count = parseInt(document.getElementById('rating_count').value) || 0;
            const total = count * PRICE_PER_RATING;
            document.getElementById('total_price').textContent = total.toLocaleString('id-ID');
        }

        function konfirmasiBeli() {
            const form = document.getElementById('form-beli');
            if (!form.checkValidity()) { form.reportValidity(); return; }

            const count = document.getElementById('rating_count').value;
            const total = (parseInt(count) * PRICE_PER_RATING).toLocaleString('id-ID');

            document.getElementById('confirm-count').textContent = count + ' rating';
            document.getElementById('confirm-total').textContent = 'Rp ' + total;

            document.getElementById('modal-konfirmasi').classList.remove('hidden');
        }

        function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

        document.getElementById('rating_count').addEventListener('input', updateTotal);
    </script>
@endsection