@extends('layouts.app')
@section('title', 'Pengaturan Akun - moy gmail')

@section('content')
    <div class="max-w-2xl mx-auto animate-fade-in">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500/20 to-purple-500/20 border border-indigo-500/30 mb-4">
                <svg class="w-8 h-8 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Pengaturan Akun</h1>
            <p class="text-slate-400 text-sm">Kelola nama dan password akun moy gmail Anda.</p>
        </div>

        <!-- NOTIFIKASI: ERROR (Merah) -->
        @if(session('error'))
        <div id="notif-error" class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-sm flex items-center gap-3 animate-fade-in">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="flex-1">{{ session('error') }}</span>
            <button onclick="document.getElementById('notif-error').remove()" class="text-red-400 hover:text-red-300 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        @endif

        <!-- NOTIFIKASI: WARNING (Kuning) -->
        @if(session('warning'))
        <div id="notif-warning" class="mb-6 p-4 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-400 text-sm flex items-center gap-3 animate-fade-in">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <span class="flex-1">{{ session('warning') }}</span>
            <button onclick="document.getElementById('notif-warning').remove()" class="text-amber-400 hover:text-amber-300 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        @endif

        <!-- NOTIFIKASI: SUCCESS (Hijau) -->
        @if(session('success'))
        <div id="notif-success" class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm flex items-center gap-3 animate-fade-in">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="flex-1">{{ session('success') }}</span>
            <button onclick="document.getElementById('notif-success').remove()" class="text-emerald-400 hover:text-emerald-300 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        @endif

        <!-- ERROR VALIDASI FORM -->
        @if($errors->any())
        <div id="notif-validation" class="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-sm flex items-center gap-3 animate-fade-in">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <ul class="flex-1 list-disc list-inside">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button onclick="document.getElementById('notif-validation').remove()" class="text-rose-400 hover:text-rose-300 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        @endif

        <!-- FORM PENGATURAN -->
        <div class="glass rounded-2xl p-6 border border-slate-800">
            <form action="{{ route('account.update') }}" method="POST" class="space-y-5">
                @csrf
                
                <!-- Email (Read Only) -->
                <div>
                    <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Email</label>
                    <input type="email" value="{{ $user->email }}" readonly class="w-full px-4 py-3 bg-slate-900/30 border border-slate-700/50 rounded-xl text-slate-500 cursor-not-allowed">
                    <p class="text-xs text-slate-600 mt-1">Email tidak dapat diubah</p>
                </div>

                <!-- Nama Akun -->
                <div>
                    <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Nama Akun</label>
                    <input type="text" name="nama" value="{{ $user->nama ?? '' }}" placeholder="Masukkan nama Anda (opsional)" class="input-premium w-full px-4 py-3 bg-slate-900/60 border-2 border-slate-700/50 rounded-xl text-white focus:outline-none">
                </div>

                <!-- Divider -->
                <div class="pt-4 border-t border-slate-800">
                    <h3 class="text-lg font-bold text-white mb-1 flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Ubah Password
                    </h3>
                    <p class="text-xs text-slate-500 mb-4">Kosongkan jika tidak ingin mengubah password</p>
                    
                    <div class="space-y-4">
                        <!-- Password Lama (WAJIB) -->
                        <div>
                            <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Password Lama <span class="text-red-400">*</span></label>
                            <div class="relative">
                                <input type="password" name="old_password" required class="input-premium w-full px-4 py-3 bg-slate-900/60 border-2 border-slate-700/50 rounded-xl text-white focus:outline-none" placeholder="Masukkan password lama Anda">
                            </div>
                            <p class="text-xs text-slate-500 mt-1">Wajib diisi untuk konfirmasi perubahan</p>
                        </div>

                        <!-- Password Baru -->
                        <div>
                            <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Password Baru</label>
                            <input type="password" name="new_password" class="input-premium w-full px-4 py-3 bg-slate-900/60 border-2 border-slate-700/50 rounded-xl text-white focus:outline-none" placeholder="Minimal 6 karakter">
                        </div>

                        <!-- Konfirmasi Password Baru -->
                        <div>
                            <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Konfirmasi Password Baru</label>
                            <input type="password" name="new_password_confirmation" class="input-premium w-full px-4 py-3 bg-slate-900/60 border-2 border-slate-700/50 rounded-xl text-white focus:outline-none" placeholder="Ulangi password baru">
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/30 transition-all transform hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Simpan Perubahan
                </button>
            </form>
        </div>

        <!-- Info Keamanan -->
        <div class="mt-6 p-4 rounded-xl bg-slate-800/30 border border-slate-700/30 flex items-start gap-3">
            <svg class="w-5 h-5 text-slate-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            <div class="text-xs text-slate-400">
                <p class="font-medium text-slate-300 mb-1">Keamanan Akun</p>
                <p>Password Anda dienkripsi dengan AES-256 sebelum disimpan di database. Kami tidak bisa melihat password Anda.</p>
            </div>
        </div>
    </div>
@endsection