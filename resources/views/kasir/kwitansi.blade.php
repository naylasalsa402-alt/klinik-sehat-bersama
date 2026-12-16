@extends('layouts.app')
@section('title', 'Kwitansi Pembayaran #KW-' . str_pad($t->idTagihan, 4, '0', STR_PAD_LEFT))
@section('sub', 'Bukti resmi rincian biaya, klaim asuransi, dan pembayaran pasien')
@section('content')
@php
  $rp = fn($n) => 'Rp ' . number_format($n, 0, ',', '.');
  $jk = $k->jenisKelamin === 'L' ? 'Laki-laki' : ($k->jenisKelamin === 'P' ? 'Perempuan' : '-');
@endphp

<div class="mb-4 flex gap-2 print:hidden">
  <button type="button" onclick="window.print()" class="rounded-xl bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 text-sm font-semibold shadow-sm transition">Cetak / Simpan PDF</button>
  <a href="/kasir/tagihan/{{ $t->idTagihan }}" class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-pine px-4 py-2.5 text-sm font-semibold transition">← Kembali ke Tagihan</a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 max-w-3xl mx-auto text-sm">
  <div class="flex flex-wrap justify-between items-start border-b-2 border-pine pb-4 mb-5 gap-4">
    <div>
      <h2 class="text-xl font-extrabold text-pine">KLINIK SEHAT BERSAMA</h2>
      <p class="text-xs text-slate-500">Kwitansi Resmi Pelayanan &amp; Pembayaran Pasien</p>
    </div>
    <div class="text-right text-xs">
      <div class="font-bold text-pine text-sm">No. KW-{{ str_pad($t->idTagihan, 4, '0', STR_PAD_LEFT) }}</div>
      <div class="text-slate-500">Kunjungan: K-{{ str_pad($k->idKunjungan, 4, '0', STR_PAD_LEFT) }}</div>
      <div class="text-slate-500">Tanggal: {{ $k->tanggal }}</div>
    </div>
  </div>

  <div class="grid sm:grid-cols-2 gap-3 mb-5 text-xs bg-sand rounded-xl p-4">
    <div>
      <div><span class="text-slate-500">Nama Pasien:</span> <b>{{ $k->nama }}</b> ({{ $jk }})</div>
      <div><span class="text-slate-500">NIK:</span> {{ $k->nomorIdentitas }}</div>
      <div><span class="text-slate-500">Alamat:</span> {{ $k->alamat }}</div>
    </div>
    <div>
      <div><span class="text-slate-500">Dokter Pemeriksa:</span> <b>{{ $k->namaDokter }}</b> ({{ $k->spesialisasi }})</div>
      <div><span class="text-slate-500">Petugas Kasir:</span> {{ auth()->user()->name }}</div>
      <div><span class="text-slate-500">Status Tagihan:</span> <b class="text-pine">{{ $t->statusTagihan }}</b></div>
    </div>
  </div>

  <table class="w-full text-xs border border-slate-200 mb-5">
    <thead class="bg-mint text-pine uppercase">
      <tr><th class="px-3 py-2 text-left">Komponen</th><th class="px-3 py-2 text-left">Keterangan</th><th class="px-3 py-2 text-center">Jml</th><th class="px-3 py-2 text-right">Subtotal</th><th class="px-3 py-2 text-right">Ditanggung Asuransi</th></tr>
    </thead>
    <tbody>
      @foreach($detail as $d)
        <tr class="border-t border-slate-200">
          <td class="px-3 py-2 font-semibold">{{ $d->jenisBiaya }}</td>
          <td class="px-3 py-2">{{ $d->deskripsi }}</td>
          <td class="px-3 py-2 text-center">{{ $d->jumlah }}</td>
          <td class="px-3 py-2 text-right">{{ $rp($d->subtotal) }}</td>
          <td class="px-3 py-2 text-right text-emerald-700">{{ $rp($d->disetujui) }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <div class="grid sm:grid-cols-2 gap-6 items-start">
    <div class="text-xs space-y-1">
      <div class="font-bold text-pine mb-1">Rincian Klaim &amp; Pembayaran:</div>
      @foreach($klaim as $c)
        <div>• {{ $c->namaPerusahaan }} ({{ $c->nomorPolis }}): <b>{{ $rp($c->nominalDisetujui) }}</b> [{{ $c->statusKlaim }}]</div>
      @endforeach
      @foreach($bayar as $b)
        <div>• {{ $b->metodePembayaran }}: <b>{{ $rp($b->jumlahDibayar) }}</b> ({{ $b->tanggalPembayaran }})</div>
      @endforeach
    </div>

    <div class="bg-sand rounded-xl p-4 space-y-1.5 text-xs">
      <div class="flex justify-between"><span>Total Biaya</span><b>{{ $rp($t->totalBiaya) }}</b></div>
      <div class="flex justify-between"><span>Ditanggung Asuransi</span><b class="text-emerald-700">{{ $rp($h['as']) }}</b></div>
      <div class="flex justify-between"><span>Tanggungan Pasien</span><b>{{ $rp($h['pasien']) }}</b></div>
      <div class="flex justify-between"><span>Dibayar Tunai</span><b>{{ $rp($h['tn']) }}</b></div>
      <div class="flex justify-between border-t border-slate-300 pt-1.5 text-sm">
        <b>Sisa Tagihan</b>
        <b class="{{ $h['sisa'] > 0 ? 'text-red-600' : 'text-emerald-700' }}">{{ $rp(max(0, $h['sisa'])) }}</b>
      </div>
    </div>
  </div>
</div>
@endsection
