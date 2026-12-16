@extends('layouts.app')
@section('title', 'Data Klaim Asuransi')
@section('sub', 'Daftar pengajuan klaim ke perusahaan asuransi beserta rincian komponen yang disetujui dan ditolak')
@section('content')
@php $rp = fn($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

<div class="space-y-5">
@forelse($klaim as $c)
  @php
    $badge = match($c->statusKlaim) {
      'DISETUJUI' => 'bg-emerald-100 text-emerald-800',
      'SEBAGIAN' => 'bg-amber-100 text-amber-800',
      'DITOLAK' => 'bg-red-100 text-red-700',
      default => 'bg-slate-100 text-slate-700',
    };
  @endphp
  <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="bg-mint px-5 py-3 flex flex-wrap items-center justify-between gap-2">
      <div class="text-sm font-bold text-pine">
        Klaim #{{ $c->idKlaim }} · K-{{ str_pad($c->idKunjungan, 4, '0', STR_PAD_LEFT) }} · {{ $c->namaPasien }}
        <span class="font-normal text-slate-600">— {{ $c->namaPerusahaan }} ({{ $c->nomorPolis }})</span>
      </div>
      <div class="flex items-center gap-2">
        <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $badge }}">{{ $c->statusKlaim }}</span>
        <a href="/kasir/tagihan/{{ $c->idTagihan }}" class="text-xs font-semibold text-leaf hover:underline">Buka Tagihan →</a>
      </div>
    </div>
    <div class="p-4">
      <div class="flex flex-wrap gap-6 text-xs mb-3">
        <div>Diajukan: <b class="text-pine">{{ $rp($c->nominalDiajukan) }}</b></div>
        <div>Disetujui: <b class="text-emerald-700">{{ $rp($c->nominalDisetujui) }}</b></div>
        <div>Sisa Tidak Ditanggung: <b class="text-red-700">{{ $rp(max(0, $c->nominalDiajukan - $c->nominalDisetujui)) }}</b></div>
        <div class="text-slate-500">Tanggal: {{ $c->tanggalPengajuan }}</div>
      </div>
      <table class="w-full text-xs border border-slate-200">
        <thead class="bg-slate-50 text-left uppercase text-slate-600">
          <tr><th class="px-3 py-2">Komponen</th><th class="px-3 py-2">Deskripsi</th><th class="px-3 py-2 text-right">Diajukan</th><th class="px-3 py-2 text-right">Disetujui</th><th class="px-3 py-2 text-right">Keputusan</th></tr>
        </thead>
        <tbody>
          @foreach($c->komponen as $dk)
            <tr class="border-t border-slate-100">
              <td class="px-3 py-1.5 font-semibold">{{ $dk->jenisBiaya }}</td>
              <td class="px-3 py-1.5">{{ $dk->deskripsi }}</td>
              <td class="px-3 py-1.5 text-right">{{ $rp($dk->nominalDiajukan) }}</td>
              <td class="px-3 py-1.5 text-right font-semibold text-emerald-700">{{ $rp($dk->nominalDisetujui) }}</td>
              <td class="px-3 py-1.5 text-right font-bold {{ $dk->statusKlaim === 'DISETUJUI' ? 'text-emerald-700' : 'text-red-600' }}">{{ $dk->statusKlaim }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@empty
  <div class="bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-500">Belum ada pengajuan klaim asuransi.</div>
@endforelse
</div>
@endsection
