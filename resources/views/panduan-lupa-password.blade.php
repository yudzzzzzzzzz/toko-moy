@extends('layouts.app')
@section('title', 'Panduan Lupa Password - moy gmail')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6 animate-fade-in">
        
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-500/20 to-orange-500/20 border border-amber-500/30 mb-4">
                <svg class="w-8 h-8 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Panduan Lupa Password</h1>
            <p class="text-slate-400 text-sm">Ikuti langkah-langkah berikut untuk mereset password akun Anda.</p>
        </div>

        <!-- Steps -->
        <div class="space-y-4">
            <div class="glass rounded-2xl p-5 border border-slate-800 flex items-start gap-4">
                <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold">1</div>
                <div>
                    <h3 class="text-white font-semibold mb-1">Buka Gmail Fake moy gmail</h3>
                    <p class="text-sm text-slate-400 mb-3">Klik link di bawah untuk membuka halaman simulasi Gmail kami:</p>
                    <a href="{{ route('fake.gmail') }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium rounded-lg transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        Buka Gmail Fake (Tab Baru)
                    </a>
                </div>
            </div>

            <div class="glass rounded-2xl p-5 border border-slate-800 flex items-start gap-4">
                <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold">2</div>
                <div>
                    <h3 class="text-white font-semibold mb-1">Cari & Klik Email "gmailyudzz"</h3>
                    <p class="text-sm text-slate-400">
                        Di halaman inbox, cari email dengan subjek 
                        <a href="{{ route('fake.gmail') }}" target="_blank" class="text-blue-400 hover:text-blue-300 font-mono font-bold underline decoration-dotted hover:decoration-solid transition-all">
                            gmailyudzz
                        </a> 
                        (teks berwarna biru) dan klik untuk membuka pesan.
                    </p>
                </div>
            </div>

            <div class="glass rounded-2xl p-5 border border-slate-800 flex items-start gap-4">
                <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold">3</div>
                <div>
                    <h3 class="text-white font-semibold mb-1">Klik "Ubah Password Disini"</h3>
                    <p class="text-sm text-slate-400">Di dalam pesan, akan ada tulisan "Lu lupa password ya? nih klik aja". Klik tombol <span class="text-blue-400 font-semibold">Ubah Password Disini</span> berwarna biru.</p>
                </div>
            </div>

            <div class="glass rounded-2xl p-5 border border-slate-800 flex items-start gap-4">
                <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold">4</div>
                <div>
                    <h3 class="text-white font-semibold mb-1">Masukkan Password Baru & Konfirmasi</h3>
                    <p class="text-sm text-slate-400">Isi password baru Anda. Sistem akan meminta konfirmasi "Yakin nih password?". Klik <span class="text-emerald-400 font-semibold">Yakin</span>.</p>
                </div>
            </div>

            <div class="glass rounded-2xl p-5 border border-amber-500/30 bg-amber-500/5 flex items-start gap-4">
                <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-amber-500/20 border border-amber-500/30 flex items-center justify-center text-amber-400 font-bold">!</div>
                <div>
                    <h3 class="text-white font-semibold mb-1">PENTING: Hanya Bisa Sekali!</h3>
                    <p class="text-sm text-slate-400">Reset password melalui panduan ini <span class="text-amber-400 font-bold">hanya bisa dilakukan 1 kali</span>. Jika lupa lagi, Anda harus menghubungi admin untuk dikirimkan link reset ulang.</p>
                </div>
            </div>
        </div>

        <!-- Tombol Simulasi Besar -->
        <div class="pt-6 text-center">
            <p class="text-slate-400 text-sm mb-4">Sudah paham? Coba simulasi langsung di bawah ini:</p>
            <a href="{{ route('fake.gmail') }}" target="_blank" class="inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-500 hover:to-cyan-500 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 transition-all transform hover:scale-105">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                Buka Simulasi Gmail Fake
            </a>
            <p class="text-xs text-slate-500 mt-3">*Akan terbuka di tab baru</p>
        </div>

    </div>
@endsection