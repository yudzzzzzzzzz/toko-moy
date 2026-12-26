@extends('layouts.app')
@section('title', 'Riwayat Storan - moy gmail')

@section('content')
    <div class="max-w-4xl mx-auto animate-fade-in">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500/20 to-purple-500/20 border border-indigo-500/30 mb-4">
                <svg class="w-8 h-8 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Riwayat Storan</h1>
            <p class="text-slate-400 text-sm">Daftar semua akun Gmail yang pernah kamu setorkan.</p>
        </div>

        <div class="space-y-4">
            @forelse($riwayatStor as $item)
            <div class="glass rounded-2xl p-6 hover:border-indigo-500/30 transition-all">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4 pb-4 border-b border-slate-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold">
                            {{ strtoupper(substr($item->email, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Gmail</p>
                            <p class="font-medium text-white font-mono text-sm">{{ $item->email }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xs text-slate-500">{{ $item->created_at->format('d M Y, H:i') }}</span>
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $item->status == 'approved' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : ($item->status == 'rejected' ? 'bg-red-500/20 text-red-400 border border-red-500/30' : 'bg-amber-500/20 text-amber-400 border border-amber-500/30') }}">
                            {{ $item->status == 'approved' ? 'Diterima' : ($item->status == 'rejected' ? 'Ditolak' : 'Menunggu') }}
                        </span>
                    </div>
                </div>

                <!-- Catatan Admin (BARU) -->
                @if($item->admin_notes)
                <div class="mb-4 p-4 {{ $item->status == 'approved' ? 'bg-emerald-900/10 border border-emerald-500/20' : ($item->status == 'rejected' ? 'bg-red-900/10 border border-red-500/20' : 'bg-amber-900/10 border border-amber-500/20') }} rounded-xl">
                    <div class="flex items-start gap-2">
                        <svg class="w-5 h-5 {{ $item->status == 'approved' ? 'text-emerald-400' : ($item->status == 'rejected' ? 'text-red-400' : 'text-amber-400') }} flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                        </svg>
                        <div class="flex-1">
                            <p class="text-xs font-medium {{ $item->status == 'approved' ? 'text-emerald-400' : ($item->status == 'rejected' ? 'text-red-400' : 'text-amber-400') }} mb-1">Catatan dari Admin:</p>
                            <p class="text-sm text-slate-300">{{ $item->admin_notes }}</p>
                        </div>
                    </div>
                </div>
                @endif

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-500">Password</p>
                        <p class="text-sm text-white font-mono">{{ \Illuminate\Support\Facades\Crypt::decryptString($item->password) }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="glass rounded-2xl p-12 text-center">
                <svg class="w-16 h-16 text-slate-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                <p class="text-slate-400">Belum ada riwayat storan.</p>
            </div>
            @endforelse
        </div>
    </div>
@endsection