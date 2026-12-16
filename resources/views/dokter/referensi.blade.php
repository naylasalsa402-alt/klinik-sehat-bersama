@extends('layouts.app')
@section('title', 'Referensi Obat, Tindakan & Diagnosis')
@section('sub', 'Informasi ketersediaan stok obat farmasi, tarif tindakan, dan daftar diagnosis klinik')
@section('content')
@php $rp = fn($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

<div class="grid xl:grid-cols-3 gap-6">
  <div class="xl:col-span-1 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="bg-mint px-5 py-3 font-bold text-pine text-sm">Stok Obat Farmasi ({{ $obat->count() }})</div>
    <table class="w-full text-sm">
      <thead class="bg-slate-50 text-left text-xs uppercase text-slate-600">
        <tr><th class="px-4 py-2.5">Obat</th><th class="px-4 py-2.5">Harga</th><th class="px-4 py-2.5 text-right">Stok</th></tr>
      </thead>
      <tbody>
        @foreach($obat as $o)
          @php $stok = (int) ($o->jumlahStok ?? 0); @endphp
          <tr class="border-t border-slate-100">
            <td class="px-4 py-2.5 font-medium">{{ $o->namaObat }} <span class="text-xs text-slate-400">({{ $o->satuan }})</span></td>
            <td class="px-4 py-2.5 text-xs">{{ $rp($o->hargaSatuan) }}</td>
            <td class="px-4 py-2.5 text-right">
              <span class="rounded-full px-2 py-0.5 text-xs font-bold {{ $stok <= 0 ? 'bg-red-100 text-red-700' : ($stok <= 5 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                {{ $stok }}
              </span>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="bg-mint px-5 py-3 font-bold text-pine text-sm">Daftar Tarif Tindakan ({{ $tindakan->count() }})</div>
    <table class="w-full text-sm">
      <thead class="bg-slate-50 text-left text-xs uppercase text-slate-600">
        <tr><th class="px-4 py-2.5">Nama Tindakan</th><th class="px-4 py-2.5 text-right">Biaya Standar</th></tr>
      </thead>
      <tbody>
        @foreach($tindakan as $t)
          <tr class="border-t border-slate-100">
            <td class="px-4 py-2.5 font-medium">{{ $t->namaTindakan }}</td>
            <td class="px-4 py-2.5 text-right font-semibold text-pine">{{ $rp($t->biayaStandar) }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="bg-mint px-5 py-3 font-bold text-pine text-sm">Daftar Diagnosis ({{ $diagnosis->count() }})</div>
    <table class="w-full text-sm">
      <thead class="bg-slate-50 text-left text-xs uppercase text-slate-600">
        <tr><th class="px-4 py-2.5">Diagnosis</th><th class="px-4 py-2.5">Keterangan</th></tr>
      </thead>
      <tbody>
        @foreach($diagnosis as $g)
          <tr class="border-t border-slate-100">
            <td class="px-4 py-2.5 font-medium">{{ $g->namaDiagnosis }}</td>
            <td class="px-4 py-2.5 text-xs text-slate-500">{{ $g->deskripsi ?? '-' }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
