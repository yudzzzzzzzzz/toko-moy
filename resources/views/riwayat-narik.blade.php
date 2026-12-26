@extends('layouts.app')
@section('title', 'Riwayat Penarikan - moy gmail')

@section('content')
    <div class="glass rounded-2xl p-6 animate-fade-in">
        <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            Riwayat Penarikan
        </h3>
        <div class="space-y-3">
            @forelse($riwayatTarik as $tarik)
            <div class="p-4 bg-slate-900/50 rounded-xl border border-slate-800 flex items-center justify-between">
                <div>
                    <p class="text-white font-medium">Rp {{ number_format($tarik->nominal) }}</p>
                    <p class="text-xs text-slate-500">{{ $tarik->ewallet }} - {{ $tarik->nomor }} ({{ $tarik->atas_nama }})</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $tarik->status == 'success' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/20 text-amber-400 border border-amber-500/30' }}">
                    {{ $tarik->status == 'success' ? 'Berhasil' : 'Diproses' }}
                </span>
            </div>
            @empty
            <p class="text-slate-500 text-center py-4">Belum ada riwayat penarikan.</p>
            @endforelse
        </div>
    </div>
@endsection