@extends('layouts.app')
@section('title', 'Panduan Storan - moy gmail')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6 animate-fade-in">
        
        <!-- Header Section -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500/20 to-purple-500/20 border border-indigo-500/30 mb-4">
                <svg class="w-8 h-8 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Panduan & Rules Storan</h1>
            <p class="text-slate-400 text-sm">Baca ketentuan berikut dengan seksama sebelum melakukan storan.</p>
        </div>

        <!-- Rules Grid -->
        <div class="grid md:grid-cols-2 gap-4">
            
            <!-- Rule 1 -->
            <div class="glass rounded-2xl p-5 border border-slate-800 hover:border-indigo-500/30 transition-all group">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold group-hover:bg-indigo-500/20 transition-all">
                        1
                    </div>
                    <div>
                        <h3 class="text-white font-semibold mb-1">Gmail Harus Fresh</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">Pastikan akun Gmail dalam kondisi fresh, tidak ada verifikasi tambahan atau captcha saat login.</p>
                    </div>
                </div>
            </div>

            <!-- Rule 2 -->
            <div class="glass rounded-2xl p-5 border border-slate-800 hover:border-indigo-500/30 transition-all group">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold group-hover:bg-indigo-500/20 transition-all">
                        2
                    </div>
                    <div>
                        <h3 class="text-white font-semibold mb-1">Password Seragam</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">Pastikan semua Gmail yang disetor menggunakan password yang sama persis. Tidak boleh ada yang beda.</p>
                    </div>
                </div>
            </div>

            <!-- Rule 3 -->
            <div class="glass rounded-2xl p-5 border border-slate-800 hover:border-indigo-500/30 transition-all group">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold group-hover:bg-indigo-500/20 transition-all">
                        3
                    </div>
                    <div>
                        <h3 class="text-white font-semibold mb-1">Tidak Bisa Ditarik Kembali</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">Dilarang keras mengambil balik atau meminta kembali Gmail yang sudah berhasil disetor ke sistem.</p>
                    </div>
                </div>
            </div>

            <!-- Rule 4 -->
            <div class="glass rounded-2xl p-5 border border-slate-800 hover:border-indigo-500/30 transition-all group">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold group-hover:bg-indigo-500/20 transition-all">
                        4
                    </div>
                    <div>
                        <h3 class="text-white font-semibold mb-1">Estimasi Pembayaran</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">Saldo akan masuk otomatis 5-10 menit setelah admin melakukan ACC pada storan Anda.</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Jam Operasional Admin (Highlight Card) -->
        <div class="relative overflow-hidden rounded-2xl border border-cyan-500/30 bg-gradient-to-br from-cyan-900/20 to-blue-900/20 backdrop-blur-sm p-6 mt-8">
            <!-- Decorative Glow -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-cyan-500/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
            
            <div class="relative z-10 flex flex-col md:flex-row items-center gap-6">
                <!-- Clock Icon with Pulse -->
                <div class="flex-shrink-0 relative">
                    <div class="absolute inset-0 bg-cyan-500/30 rounded-full animate-ping"></div>
                    <div class="relative w-16 h-16 rounded-full bg-cyan-500/20 border border-cyan-500/40 flex items-center justify-center">
                        <svg class="w-8 h-8 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Text Info -->
                <div class="flex-1 text-center md:text-left">
                    <h3 class="text-xl font-bold text-white mb-2 flex items-center justify-center md:justify-start gap-2">
                        Jam Operasional Admin
                        <span class="px-2 py-0.5 rounded-md bg-emerald-500/20 text-emerald-400 text-xs font-semibold border border-emerald-500/30">AKTIF</span>
                    </h3>
                    <p class="text-2xl font-bold text-cyan-400 mb-2 tracking-wide">07.00 - 21.30 WIB</p>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        ⚠️ <span class="text-cyan-300 font-medium">Perhatian:</span> Jika Anda melakukan storan di luar jam kerja, data Anda akan tetap aman dan otomatis diproses oleh admin pada <span class="text-white font-semibold">keesokan harinya pukul 07.00 WIB</span>.
                    </p>
                </div>
            </div>
        </div>

    </div>
@endsection