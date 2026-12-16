@extends('layouts.app')
@section('title', 'Riwayat Pemindahan Kunjungan')
@section('sub', 'Catatan pemindahan pasien akibat dokter tidak hadir atau penyesuaian jadwal')
@section('content')
<form method="GET" action="/admin/pemindahan" class="bg-white rounded-xl border border-slate-200 p-4 mb-6 flex flex-wrap gap-3 items-end text-xs">
  <div>
    <label class="block font-semibold text-slate-600 mb-1">Dari Tanggal</label>
    <input type="date" name="dari" value="{{ $dari }}" class="border border-slate-300 rounded-lg px-3 py-2">
  </div>
  <div>
    <label class="block font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
    <input type="date" name="sampai" value="{{ $sampai }}" class="border border-slate-300 rounded-lg px-3 py-2">
  </div>
  <button class="bg-pine hover:bg-pineDark text-white rounded-lg px-4 py-2 font-semibold transition">Filter</button>
  <a href="/admin/pemindahan" class="border border-slate-300 text-slate-700 hover:bg-slate-50 rounded-lg px-3.5 py-2 font-semibold transition">Reset</a>
</form>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
  <table class="w-full text-sm">
    <thead class="bg-mint text-left text-xs uppercase text-pine">
      <tr>
        <th class="px-4 py-3">Waktu Pemindahan</th>
        <th class="px-4 py-3">No. Kunjungan &amp; Pasien</th>
        <th class="px-4 py-3">Dokter Asal</th>
        <th class="px-4 py-3">Dokter Tujuan</th>
        <th class="px-4 py-3">Alasan</th>
        <th class="px-4 py-3">Petugas</th>
        <th class="px-4 py-3">Status Kunjungan</th>
      </tr>
    </thead>
    <tbody>
    @forelse($riwayat as $m)
      <tr class="border-t border-slate-100 hover:bg-slate-50">
        <td class="px-4 py-3 text-xs text-slate-600">{{ $m->waktuPemindahan }}</td>
        <td class="px-4 py-3">
          <div class="font-bold text-pine">K-{{ str_pad($m->idKunjungan, 4, '0', STR_PAD_LEFT) }} · {{ $m->namaPasien }}</div>
          <div class="text-xs text-slate-400">{{ $m->nomorIdentitas }}</div>
        </td>
        <td class="px-4 py-3 text-red-700">{{ $m->dokterAsal }} <span class="text-xs text-slate-400">({{ substr($m->jamAsal,0,5) }})</span></td>
        <td class="px-4 py-3 text-emerald-700 font-semibold">{{ $m->dokterTujuan }} <span class="text-xs text-slate-400">({{ substr($m->jamTujuan,0,5) }})</span></td>
        <td class="px-4 py-3">{{ $m->alasan }}</td>
        <td class="px-4 py-3 text-slate-600">{{ $m->namaPetugas }}</td>
        <td class="px-4 py-3"><span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold">{{ $m->statusKunjungan }}</span></td>
      </tr>
    @empty
      <tr><td class="px-4 py-6 text-center text-slate-500" colspan="7">Belum ada data pemindahan kunjungan.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
@endsection
