@extends('layouts.app')
@section('title', 'Master Data Klinik')
@section('sub', 'Daftar seluruh data referensi dan master entitas Klinik Sehat Bersama')
@section('content')
@php $rp = fn($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

<div class="grid xl:grid-cols-2 gap-6 mb-8">
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="bg-mint px-5 py-3 font-bold text-pine text-sm">Master Dokter ({{ $dokter->count() }})</div>
    <form method="POST" action="/admin/master/dokter" class="p-3 bg-slate-50 border-b border-slate-100 flex flex-wrap gap-2 text-xs">@csrf
      <input name="namaDokter" required placeholder="Nama dokter" class="border border-slate-300 rounded-lg px-2.5 py-1.5 flex-1 min-w-[130px]">
      <input name="spesialisasi" required placeholder="Spesialisasi" class="border border-slate-300 rounded-lg px-2.5 py-1.5 w-28">
      <input name="noTelepon" placeholder="No. HP" class="border border-slate-300 rounded-lg px-2.5 py-1.5 w-28">
      <button class="bg-leaf hover:bg-pine text-white rounded-lg px-3 py-1.5 font-semibold transition">Tambah</button>
    </form>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase text-slate-600">
          <tr><th class="px-4 py-2.5">Nama Dokter</th><th class="px-4 py-2.5">Spesialisasi</th><th class="px-4 py-2.5">No. Telepon</th></tr>
        </thead>
        <tbody>
          @foreach($dokter as $d)
            <tr class="border-t border-slate-100 hover:bg-slate-50">
              <td class="px-4 py-2.5 font-semibold">{{ $d->namaDokter }}</td>
              <td class="px-4 py-2.5"><span class="rounded-full bg-mint text-pine px-2.5 py-0.5 text-xs font-semibold">{{ $d->spesialisasi }}</span></td>
              <td class="px-4 py-2.5 text-slate-600">{{ $d->noTelepon ?? '-' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="bg-mint px-5 py-3 font-bold text-pine text-sm">Master Obat &amp; Stok ({{ $obat->count() }})</div>
    <form method="POST" action="/admin/master/obat" class="p-3 bg-slate-50 border-b border-slate-100 flex flex-wrap gap-2 text-xs">@csrf
      <input name="namaObat" required placeholder="Nama obat" class="border border-slate-300 rounded-lg px-2.5 py-1.5 flex-1 min-w-[120px]">
      <input name="satuan" required placeholder="Satuan" class="border border-slate-300 rounded-lg px-2.5 py-1.5 w-20">
      <input name="hargaSatuan" type="number" min="0" required placeholder="Harga" class="border border-slate-300 rounded-lg px-2.5 py-1.5 w-24">
      <input name="stokAwal" type="number" min="0" value="20" required placeholder="Stok" class="border border-slate-300 rounded-lg px-2.5 py-1.5 w-16">
      <button class="bg-leaf hover:bg-pine text-white rounded-lg px-3 py-1.5 font-semibold transition">Tambah</button>
    </form>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase text-slate-600">
          <tr><th class="px-4 py-2.5">Nama Obat</th><th class="px-4 py-2.5">Harga</th><th class="px-4 py-2.5">Stok</th></tr>
        </thead>
        <tbody>
          @foreach($obat as $o)
            @php $stok = (int) ($o->jumlahStok ?? 0); @endphp
            <tr class="border-t border-slate-100 hover:bg-slate-50">
              <td class="px-4 py-2.5 font-semibold">{{ $o->namaObat }} <span class="text-xs font-normal text-slate-500">({{ $o->satuan }})</span></td>
              <td class="px-4 py-2.5">{{ $rp($o->hargaSatuan) }}</td>
              <td class="px-4 py-2.5">
                <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $stok === 0 ? 'bg-red-100 text-red-700' : ($stok <= 5 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                  {{ $stok }} {{ $o->satuan }}
                </span>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-8">
  <div class="bg-mint px-5 py-3 font-bold text-pine text-sm">Data Pasien Terdaftar ({{ $pasien->count() }})</div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-slate-50 text-left text-xs uppercase text-slate-600">
        <tr><th class="px-4 py-2.5">NIK</th><th class="px-4 py-2.5">Nama</th><th class="px-4 py-2.5">Jenis Kelamin</th><th class="px-4 py-2.5">Tgl Lahir</th><th class="px-4 py-2.5">Alamat</th><th class="px-4 py-2.5">Kunjungan &amp; Rekam Medis</th></tr>
      </thead>
      <tbody>
        @foreach($pasien as $p)
          <tr class="border-t border-slate-100 hover:bg-slate-50">
            <td class="px-4 py-2.5 font-mono text-xs">{{ $p->nomorIdentitas }}</td>
            <td class="px-4 py-2.5 font-semibold">{{ $p->nama }}</td>
            <td class="px-4 py-2.5 text-xs">
              @if($p->jenisKelamin === 'L')<span class="rounded-full bg-sky-100 text-sky-800 px-2 py-0.5 font-semibold">Laki-laki</span>
              @elseif($p->jenisKelamin === 'P')<span class="rounded-full bg-pink-100 text-pink-800 px-2 py-0.5 font-semibold">Perempuan</span>
              @else - @endif
            </td>
            <td class="px-4 py-2.5 text-slate-600">{{ $p->tanggalLahir }}</td>
            <td class="px-4 py-2.5 text-slate-600">{{ $p->alamat }}</td>
            <td class="px-4 py-2.5">
              <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold">{{ $p->total_kunjungan }}x</span>
              <a href="/admin/rekam-medis/{{ $p->idPasien }}" class="ml-2 text-xs font-semibold text-leaf hover:underline">Rekam Medis</a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="grid xl:grid-cols-3 gap-6">
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="bg-mint px-5 py-3 font-bold text-pine text-sm">Master Tindakan ({{ $tindakan->count() }})</div>
    <form method="POST" action="/admin/master/tindakan" class="p-3 bg-slate-50 border-b border-slate-100 flex flex-wrap gap-2 text-xs">@csrf
      <input name="namaTindakan" required placeholder="Nama tindakan" class="border border-slate-300 rounded-lg px-2.5 py-1.5 flex-1">
      <input name="biayaStandar" type="number" min="0" required placeholder="Biaya" class="border border-slate-300 rounded-lg px-2.5 py-1.5 w-24">
      <button class="bg-leaf hover:bg-pine text-white rounded-lg px-3 py-1.5 font-semibold transition">Tambah</button>
    </form>
    <table class="w-full text-sm">
      <tbody>
        @foreach($tindakan as $t)
          <tr class="border-t border-slate-100"><td class="px-4 py-2 font-medium">{{ $t->namaTindakan }}</td><td class="px-4 py-2 text-right font-semibold text-pine">{{ $rp($t->biayaStandar) }}</td></tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="bg-mint px-5 py-3 font-bold text-pine text-sm">Master Diagnosis ({{ $diagnosis->count() }})</div>
    <form method="POST" action="/admin/master/diagnosis" class="p-3 bg-slate-50 border-b border-slate-100 flex flex-wrap gap-2 text-xs">@csrf
      <input name="namaDiagnosis" required placeholder="Nama diagnosis" class="border border-slate-300 rounded-lg px-2.5 py-1.5 flex-1">
      <input name="deskripsi" placeholder="Deskripsi" class="border border-slate-300 rounded-lg px-2.5 py-1.5 w-28">
      <button class="bg-leaf hover:bg-pine text-white rounded-lg px-3 py-1.5 font-semibold transition">Tambah</button>
    </form>
    <table class="w-full text-sm">
      <tbody>
        @foreach($diagnosis as $g)
          <tr class="border-t border-slate-100"><td class="px-4 py-2 font-medium">{{ $g->namaDiagnosis }}</td><td class="px-4 py-2 text-xs text-slate-500">{{ $g->deskripsi ?? '-' }}</td></tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="bg-mint px-5 py-3 font-bold text-pine text-sm">Master Asuransi ({{ $asuransi->count() }})</div>
    <form method="POST" action="/admin/master/asuransi" class="p-3 bg-slate-50 border-b border-slate-100 flex flex-wrap gap-2 text-xs">@csrf
      <input name="namaPerusahaan" required placeholder="Nama perusahaan asuransi" class="border border-slate-300 rounded-lg px-2.5 py-1.5 flex-1">
      <select name="jenisAsuransi" required class="border border-slate-300 rounded-lg px-2 py-1.5 bg-white">
        <option value="Pemerintah">Pemerintah</option>
        <option value="Swasta">Swasta</option>
      </select>
      <button class="bg-leaf hover:bg-pine text-white rounded-lg px-3 py-1.5 font-semibold transition">Tambah</button>
    </form>
    <table class="w-full text-sm">
      <tbody>
        @foreach($asuransi as $a)
          <tr class="border-t border-slate-100"><td class="px-4 py-2 font-semibold">{{ $a->namaPerusahaan }}</td><td class="px-4 py-2 text-right"><span class="rounded-full bg-mint text-pine px-2.5 py-0.5 text-xs font-semibold">{{ $a->jenisAsuransi }}</span></td></tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
