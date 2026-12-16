@extends('layouts.app')
@section('title', 'Stok & Restok Obat')
@section('sub', 'Laporan detail ketersediaan stok obat serta penambahan stok farmasi')
@section('content')
@php $rp = fn($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Jenis Obat</div>
    <div class="text-2xl font-extrabold text-pine mt-1">{{ $ringkasStok['totalJenis'] }}</div>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Stok Aman (&gt;5)</div>
    <div class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $ringkasStok['aman'] }}</div>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Stok Menipis (1–5)</div>
    <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $ringkasStok['menipis'] }}</div>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Stok Habis (0)</div>
    <div class="text-2xl font-extrabold text-red-600 mt-1">{{ $ringkasStok['habis'] }}</div>
  </div>
</div>

<form method="POST" action="/kasir/stok" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 mb-6 flex flex-wrap gap-3 items-center text-sm">@csrf
  <span class="font-bold text-pine mr-1">Tambah / Restok Obat:</span>
  <select name="idObat" required class="border border-slate-300 rounded-xl px-3.5 py-2 flex-1 min-w-[240px]">
    @foreach($obat as $o)<option value="{{ $o->idObat }}">{{ $o->namaObat }} (stok saat ini: {{ $o->jumlahStok ?? 0 }} {{ $o->satuan }})</option>@endforeach
  </select>
  <input name="jumlah" type="number" min="1" value="10" required class="w-28 border border-slate-300 rounded-xl px-3.5 py-2" placeholder="Jumlah">
  <button class="bg-leaf hover:bg-pine text-white rounded-xl px-5 py-2 font-semibold shadow-sm transition">Simpan Restok</button>
</form>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
  <div class="bg-mint px-5 py-3 font-bold text-pine text-sm">Laporan Detail Stok Obat</div>
  <table class="w-full text-sm">
    <thead class="bg-slate-50 text-left text-xs uppercase text-slate-600">
      <tr>
        <th class="px-5 py-3">Kode</th>
        <th class="px-4 py-3">Nama Obat</th>
        <th class="px-4 py-3">Satuan</th>
        <th class="px-4 py-3">Harga Satuan</th>
        <th class="px-4 py-3">Stok Saat Ini</th>
        <th class="px-4 py-3">Nilai Aset Stok</th>
        <th class="px-4 py-3">Status</th>
        <th class="px-5 py-3 text-right">Pembaruan Terakhir</th>
      </tr>
    </thead>
    <tbody>
    @foreach($obat as $o)
      @php
        $stok = (int) ($o->jumlahStok ?? 0);
        $status = $stok <= 0 ? 'HABIS' : ($stok <= 5 ? 'MENIPIS' : 'AMAN');
        $badge = $stok <= 0 ? 'bg-red-100 text-red-700' : ($stok <= 5 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800');
      @endphp
      <tr class="border-t border-slate-100 hover:bg-slate-50">
        <td class="px-5 py-3 font-mono text-xs font-bold text-pine">OB-{{ str_pad($o->idObat, 3, '0', STR_PAD_LEFT) }}</td>
        <td class="px-4 py-3 font-semibold">{{ $o->namaObat }}</td>
        <td class="px-4 py-3 text-slate-600">{{ $o->satuan }}</td>
        <td class="px-4 py-3">{{ $rp($o->hargaSatuan) }}</td>
        <td class="px-4 py-3 font-extrabold text-pine">{{ $stok }}</td>
        <td class="px-4 py-3 font-medium">{{ $rp($stok * $o->hargaSatuan) }}</td>
        <td class="px-4 py-3"><span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $badge }}">{{ $status }}</span></td>
        <td class="px-5 py-3 text-right text-xs text-slate-500">{{ $o->tanggalPembaruan ?? '-' }}</td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>
@endsection
