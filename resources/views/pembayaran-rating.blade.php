@extends('layouts.app')
@section('title', 'Pembayaran Rating Maps - moy gmail')

@section('content')
    @php
        $qrisFromDb = \App\Models\Setting::where('key', 'qris_image')->first()->value ?? '';
        $qrisPath = '';
        if ($qrisFromDb && file_exists(storage_path('app/public/' . $qrisFromDb))) {
            $qrisPath = $qrisFromDb;
        } elseif (file_exists(storage_path('app/public/qris.jpg'))) {
            $qrisPath = 'qris.jpg';
        } elseif (file_exists(storage_path('app/public/qris.png'))) {
            $qrisPath = 'qris.png';
        }
        $qrisExists = !empty($qrisPath);
        $qrisUrl = $qrisExists ? asset('storage/' . $qrisPath) : '';
    @endphp

    <div class="max-w-3xl mx-auto animate-fade-in">
        
        <!-- Header Halaman -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-yellow-500/20 to-orange-500/20 border border-yellow-500/30 mb-4">
                <svg class="w-8 h-8 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Pembayaran Order</h1>
            <p class="text-slate-400 text-sm">Selesaikan pembayaran dalam waktu 30 menit</p>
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

        <!-- DETAIL ORDER -->
        <div class="glass rounded-2xl p-6 border border-slate-800 mb-6">
            <h3 class="text-lg font-bold text-white mb-4">Detail Order</h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center py-2 border-b border-slate-800">
                    <span class="text-slate-400 text-sm">Link Maps</span>
                    <a href="{{ $order->location_link }}" target="_blank" class="text-indigo-400 hover:text-indigo-300 text-sm font-medium truncate ml-4 max-w-[250px]">{{ $order->location_link }}</a>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-800">
                    <span class="text-slate-400 text-sm">Jumlah Rating</span>
                    <span class="text-white font-bold">{{ $order->rating_count }} rating</span>
                </div>
                <div class="flex justify-between items-center py-3">
                    <span class="text-slate-400 text-sm font-medium">Total Pembayaran</span>
                    <span class="text-yellow-400 font-bold text-2xl">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- TIMER COUNTDOWN -->
        <div class="glass rounded-2xl p-6 border border-red-500/30 bg-red-900/10 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div>
                        <p class="text-white font-bold">Batas Waktu Pembayaran</p>
                        <p class="text-xs text-slate-400">Order akan otomatis hangus jika lewat waktu</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-xs text-slate-400 mb-1">Sisa Waktu</p>
                    <p class="text-3xl font-bold text-red-400 font-mono" id="countdown">30:00</p>
                </div>
            </div>
        </div>

        <!-- QRIS PEMBAYARAN -->
        <div class="glass rounded-3xl border border-slate-800 overflow-hidden mb-6 shadow-2xl">
            <div class="bg-slate-900/80 px-6 py-4 border-b border-slate-800 flex justify-between items-center">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                    Pembayaran QRIS
                </h3>
                <span class="px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-[10px] font-bold tracking-wider border border-emerald-500/20 flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> SECURE
                </span>
            </div>

            <div class="p-8 flex flex-col items-center bg-gradient-to-b from-slate-900/30 to-transparent">
                <div class="relative bg-white rounded-2xl p-5 shadow-2xl shadow-black/50 border-4 border-slate-800/80 mb-8 max-w-[280px] w-full transition-transform hover:scale-[1.02] duration-300">
                    <div class="absolute -top-3 -right-3 bg-red-600 text-white px-3 py-1 rounded-lg text-[10px] font-black tracking-widest shadow-lg border-2 border-slate-900">QRIS</div>
                    @if($qrisExists)
                        <img id="qris-image" src="{{ $qrisUrl }}" alt="QRIS Code" class="w-full h-auto rounded-lg">
                    @else
                        <div class="w-full aspect-square bg-gray-100 rounded-lg flex flex-col items-center justify-center p-4">
                            <svg class="w-16 h-16 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            <p class="text-gray-500 text-xs font-bold text-center">QRIS BELUM DIUPLOAD</p>
                        </div>
                    @endif
                </div>

                <div class="text-center mb-8 w-full max-w-sm">
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-2">Total Pembayaran</p>
                    <div class="relative inline-block">
                        <p id="payment-amount" class="text-4xl font-extrabold text-white tracking-tight">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                        <div class="absolute -bottom-2 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-indigo-500 to-transparent rounded-full opacity-50"></div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 w-full max-w-sm">
                    @if($qrisExists)
                    <button onclick="downloadQris()" class="flex-1 py-3.5 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white rounded-xl text-sm font-semibold transition-all flex items-center justify-center gap-2 group">
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Download QRIS
                    </button>
                    @endif
                    <button onclick="copyAmount()" class="flex-1 py-3.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white rounded-xl text-sm font-semibold transition-all shadow-lg shadow-indigo-500/20 flex items-center justify-center gap-2 group">
                        <svg class="w-4 h-4 text-indigo-200 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"></path></svg>
                        <span id="copy-text">Salin Nominal</span>
                    </button>
                </div>

                <p class="text-slate-500 text-[11px] mt-6 text-center max-w-xs leading-relaxed">
                    * Gunakan aplikasi Dana, OVO, GoPay, ShopeePay, atau Mobile Banking apa saja untuk scan.
                </p>
            </div>
        </div>

        <!-- PANDUAN CARA TF -->
        <div class="glass rounded-2xl p-6 border border-slate-800 mb-6">
            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Panduan Cara Transfer
            </h3>
            <div class="space-y-3">
                <div class="flex gap-3 p-3 bg-slate-900/50 rounded-xl">
                    <span class="flex-shrink-0 w-7 h-7 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center text-xs font-bold">1</span>
                    <p class="text-sm text-slate-300">Buka aplikasi e-wallet atau mobile banking kamu (Dana, OVO, GoPay, BCA, Mandiri, dll)</p>
                </div>
                <div class="flex gap-3 p-3 bg-slate-900/50 rounded-xl">
                    <span class="flex-shrink-0 w-7 h-7 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center text-xs font-bold">2</span>
                    <p class="text-sm text-slate-300">Pilih menu <strong class="text-white">Scan QRIS</strong> atau <strong class="text-white">Pay with QRIS</strong></p>
                </div>
                <div class="flex gap-3 p-3 bg-slate-900/50 rounded-xl">
                    <span class="flex-shrink-0 w-7 h-7 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center text-xs font-bold">3</span>
                    <p class="text-sm text-slate-300">Arahkan kamera ke QRIS di atas atau download gambar QRIS untuk diupload di aplikasi</p>
                </div>
                <div class="flex gap-3 p-3 bg-slate-900/50 rounded-xl">
                    <span class="flex-shrink-0 w-7 h-7 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center text-xs font-bold">4</span>
                    <p class="text-sm text-slate-300">Pastikan nominal sesuai <strong class="text-yellow-400">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>, lalu konfirmasi pembayaran</p>
                </div>
                <div class="flex gap-3 p-3 bg-slate-900/50 rounded-xl">
                    <span class="flex-shrink-0 w-7 h-7 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center text-xs font-bold">5</span>
                    <p class="text-sm text-slate-300">Screenshot bukti pembayaran, lalu upload di form bawah ini</p>
                </div>
            </div>
        </div>

        <!-- UPLOAD BUKTI PEMBAYARAN -->
        <div class="glass rounded-2xl p-6 border border-slate-800 mb-6">
            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                Upload Bukti Pembayaran
            </h3>
            
            <form action="{{ route('pembayaran.rating.upload', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Screenshot Bukti Transfer</label>
                    <input type="file" name="bukti" accept="image/*" required class="block w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-600 file:text-white hover:file:bg-emerald-500 cursor-pointer bg-slate-900/60 border border-slate-700/50 rounded-xl">
                    <p class="text-xs text-slate-500 mt-2">Format: JPG, PNG, JPEG (Maks 2MB)</p>
                    <div id="preview-container" class="mt-3"></div>
                </div>

                <button type="submit" class="w-full py-4 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-500 hover:to-green-500 text-white font-semibold rounded-xl shadow-lg transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Kirim Bukti Pembayaran
                </button>
            </form>
        </div>

        <!-- TOMBOL BATALKAN PESANAN (BARU) -->
        <div class="glass rounded-2xl p-6 border border-red-500/20 bg-red-900/5">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-red-500/20 border border-red-500/30 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-white mb-1">Batalkan Pesanan</h3>
                        <p class="text-xs text-slate-400">Batalkan pesanan ini jika kamu berubah pikiran. Pesanan yang dibatalkan tidak akan diproses.</p>
                    </div>
                </div>
                <form action="{{ route('pembayaran.rating.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Yakin mau batalkan pesanan ini? Tindakan ini tidak bisa dibatalkan.');">
                    @csrf
                    <button type="submit" class="w-full md:w-auto px-6 py-3 bg-red-600 hover:bg-red-500 text-white font-semibold rounded-xl transition-all flex items-center justify-center gap-2 shadow-lg shadow-red-900/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        Batalkan Pesanan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function downloadQris() {
            const link = document.createElement('a');
            link.href = '{{ $qrisUrl }}';
            link.download = 'QRIS-MoyGmail-{{ $order->total_price }}.jpg';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        function copyAmount() {
            const amount = '{{ $order->total_price }}';
            navigator.clipboard.writeText(amount).then(() => {
                const btnText = document.getElementById('copy-text');
                const originalText = btnText.textContent;
                btnText.textContent = 'Berhasil Disalin!';
                setTimeout(() => { btnText.textContent = originalText; }, 2000);
            }).catch(err => { console.error('Gagal menyalin: ', err); });
        }

        const expiresAt = new Date('{{ $order->expires_at->toIso8601String() }}').getTime();
        const countdownEl = document.getElementById('countdown');

        function updateCountdown() {
            const now = Date.now();
            const remaining = expiresAt - now;

            if (remaining <= 0) {
                countdownEl.textContent = '00:00';
                countdownEl.classList.add('text-red-600');
                alert('Waktu pembayaran telah habis! Order otomatis dibatalkan.');
                window.location.href = '{{ route("beli.rating") }}';
                return;
            }

            const minutes = Math.floor(remaining / 60000);
            const seconds = Math.floor((remaining % 60000) / 1000);
            countdownEl.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

            if (remaining < 5 * 60000) {
                countdownEl.classList.remove('text-red-400');
                countdownEl.classList.add('text-red-600', 'animate-pulse');
            } else if (remaining < 10 * 60000) {
                countdownEl.classList.remove('text-red-400');
                countdownEl.classList.add('text-orange-400');
            }
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);

        document.querySelector('input[name="bukti"]').addEventListener('change', function(e) {
            const container = document.getElementById('preview-container');
            container.innerHTML = '';
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'w-32 h-32 object-cover rounded-xl border border-slate-700';
                    container.appendChild(img);
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection