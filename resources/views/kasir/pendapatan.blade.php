@extends('layouts.app')
@section('title', 'Rekap Pendapatan Kasir')
@section('sub', 'Laporan pemasukan harian dari pembayaran tunai dan pencairan klaim asuransi')
@section('content')
@php $rp = fn($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

<div class="print:hidden bg-white rounded-xl border border-slate-200 p-4 mb-6 flex flex-wrap gap-3 items-end justify-between text-xs">
  <form method="GET" action="/kasir/pendapatan" class="flex flex-wrap gap-2.5 items-end">
    <div>
      <label class="block font-semibold text-slate-600 mb-1">Dari Tanggal</label>
      <input type="date" name="dari" value="{{ $dari }}" class="border border-slate-300 rounded-lg px-3 py-2">
    </div>
    <div>
      <label class="block font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
      <input type="date" name="sampai" value="{{ $sampai }}" class="border border-slate-300 rounded-lg px-3 py-2">
    </div>
    <button class="bg-pine hover:bg-pineDark text-white rounded-lg px-4 py-2 font-semibold transition">Filter</button>
    <a href="/kasir/pendapatan" class="border border-slate-300 text-slate-700 hover:bg-slate-50 rounded-lg px-3.5 py-2 font-semibold transition">Reset</a>
  </form>
  <button type="button" onclick="window.print()" class="bg-red-600 hover:bg-red-700 text-white rounded-lg px-4 py-2 font-semibold transition">Cetak / PDF</button>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
  <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
    <div class="text-xs font-semibold uppercase text-slate-500">Pendapatan Hari Ini</div>
    <div class="text-xl font-bold text-leaf mt-1">{{ $rp($ringkas['hariIni']) }}</div>
  </div>
  <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
    <div class="text-xs font-semibold uppercase text-slate-500">Pendapatan Kemarin</div>
    <div class="text-xl font-bold text-slate-700 mt-1">{{ $rp($ringkas['kemarin']) }}</div>
  </div>
  <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
    <div class="text-xs font-semibold uppercase text-slate-500">Total Tunai (Filter)</div>
    <div class="text-xl font-bold text-pine mt-1">{{ $rp($ringkas['totalTunai']) }}</div>
  </div>
  <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
    <div class="text-xs font-semibold uppercase text-slate-500">Total Asuransi (Filter)</div>
    <div class="text-xl font-bold text-emerald-700 mt-1">{{ $rp($ringkas['totalAsuransi']) }}</div>
  </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
  <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="bg-mint px-5 py-3 font-bold text-pine text-sm">Ringkasan Harian</div>
    <table class="w-full text-sm">
      <thead class="bg-slate-50 text-left text-xs uppercase text-slate-600">
        <tr><th class="px-4 py-2.5">Tanggal</th><th class="px-4 py-2.5">Trx</th><th class="px-4 py-2.5">Tunai</th><th class="px-4 py-2.5">Asuransi</th><th class="px-4 py-2.5 text-right">Total</th></tr>
      </thead>
      <tbody>
        @forelse($harian as $h)
          <tr class="border-t border-slate-100">
            <td class="px-4 py-2.5 font-semibold text-pine">{{ $h->tanggal }}</td>
            <td class="px-4 py-2.5">{{ $h->transaksi }}x</td>
            <td class="px-4 py-2.5">{{ $rp($h->tunai) }}</td>
            <td class="px-4 py-2.5 text-emerald-700">{{ $rp($h->asuransi) }}</td>
            <td class="px-4 py-2.5 text-right font-bold text-pine">{{ $rp($h->total) }}</td>
          </tr>
        @empty
          <tr><td class="px-4 py-4 text-center text-slate-500" colspan="5">Belum ada data.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="bg-mint px-5 py-3 font-bold text-pine text-sm">Log Transaksi Pembayaran</div>
    <table class="w-full text-sm">
      <thead class="bg-slate-50 text-left text-xs uppercase text-slate-600">
        <tr><th class="px-4 py-2.5">Waktu</th><th class="px-4 py-2.5">Pasien</th><th class="px-4 py-2.5">Metode</th><th class="px-4 py-2.5 text-right">Nominal</th></tr>
      </thead>
      <tbody>
        @forelse($transaksi as $tx)
          <tr class="border-t border-slate-100">
            <td class="px-4 py-2.5 text-xs text-slate-500">{{ $tx->tanggalPembayaran }}</td>
            <td class="px-4 py-2.5 font-medium">K-{{ str_pad($tx->idKunjungan,4,'0',STR_PAD_LEFT) }} · {{ $tx->namaPasien }}</td>
            <td class="px-4 py-2.5"><span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold">{{ $tx->metodePembayaran }}</span></td>
            <td class="px-4 py-2.5 text-right font-bold text-pine">{{ $rp($tx->jumlahDibayar) }}</td>
          </tr>
        @empty
          <tr><td class="px-4 py-4 text-center text-slate-500" colspan="4">Belum ada transaksi.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
