@extends('layouts.app')
@section('title','Dashboard')
@section('sub','Pusat kendali operasional harian Klinik Sehat Bersama')
@section('content')
@php $rp = fn($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

<div class="grid grid-cols-2 lg:grid-cols-6 gap-4 mb-6">
  @foreach([
    ['Pasien Hari Ini',$hariIni,'text-leaf'],
    ['Terdaftar / Dipanggil',($stat['TERDAFTAR']??0)+($stat['DIPANGGIL']??0),'text-pine'],
    ['Selesai',$stat['SELESAI']??0,'text-emerald-700'],
    ['Dibatalkan',$stat['DIBATALKAN']??0,'text-red-700'],
    ['Dokter Tidak Hadir',$tidakHadir,'text-amber-700'],
  ] as [$l,$n,$clr])
  <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
    <div class="text-2xl font-extrabold {{ $clr }}">{{ $n }}</div>
    <div class="text-xs font-medium text-slate-600 mt-1">{{ $l }}</div>
  </div>
  @endforeach
  <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
    <div class="text-lg font-extrabold text-leaf">{{ $rp($pendapatanHariIni) }}</div>
    <div class="text-xs font-medium text-slate-600 mt-1">Pendapatan Hari Ini</div>
  </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 mb-6">
  <div class="text-xs font-bold uppercase tracking-wider text-pine mb-3">Alur Terintegrasi Antar Peran (Real-Time)</div>
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
    <div class="rounded-xl bg-sky-50 border border-sky-200 p-3">
      <div class="font-bold text-sky-900">1. Admin · Pendaftaran</div>
      <div class="text-sky-700 mt-0.5">Terdaftar: <b>{{ $stat['TERDAFTAR'] ?? 0 }}</b> antrean</div>
    </div>
    <div class="rounded-xl bg-amber-50 border border-amber-200 p-3">
      <div class="font-bold text-amber-900">2. Dokter · Pemeriksaan</div>
      <div class="text-amber-700 mt-0.5">Sedang dipanggil: <b>{{ $stat['DIPANGGIL'] ?? 0 }}</b> pasien</div>
    </div>
    <div class="rounded-xl bg-teal-50 border border-teal-200 p-3">
      <div class="font-bold text-teal-900">3. Dokter Selesai → Kasir</div>
      <div class="text-teal-700 mt-0.5">Siap / sudah ditagihkan: <b>{{ $stat['SELESAI'] ?? 0 }}</b></div>
    </div>
    <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-3">
      <div class="font-bold text-emerald-900">4. Kasir · Pendapatan</div>
      <div class="text-emerald-700 mt-0.5">Hari ini: <b>{{ $rp($pendapatanHariIni) }}</b></div>
    </div>
  </div>
</div>

<div class="grid lg:grid-cols-3 gap-6 mb-6">
  <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="bg-mint px-5 py-3 flex items-center justify-between">
      <span class="font-bold text-pine text-sm">Jadwal Praktik Dokter Hari Ini</span>
      <a href="/admin/jadwal" class="text-xs font-bold text-leaf hover:underline">Kelola Jadwal →</a>
    </div>
    <div class="divide-y divide-slate-100 text-sm">
      @forelse($jadwalHariIni as $jh)
        <div class="px-5 py-3 flex flex-wrap items-center justify-between gap-2">
          <div>
            <span class="font-bold text-pine">{{ $jh->namaDokter }}</span>
            <span class="text-xs text-slate-500">({{ $jh->spesialisasi }}) · {{ substr($jh->jamMulai,0,5) }}–{{ substr($jh->jamSelesai,0,5) }}</span>
          </div>
          <div class="flex items-center gap-2 text-xs">
            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 font-semibold">{{ $jh->totalPasien }} pasien</span>
            <span class="rounded-full px-2.5 py-0.5 font-bold {{ ($jh->statusKehadiran ?? 'HADIR') === 'HADIR' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">{{ $jh->statusKehadiran ?? 'HADIR' }}</span>
          </div>
        </div>
      @empty
        <div class="px-5 py-4 text-xs text-slate-500">Belum ada jadwal praktik untuk hari ini.</div>
      @endforelse
    </div>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="bg-amber-50 border-b border-amber-200 px-5 py-3 font-bold text-amber-900 text-sm">Peringatan Stok Obat Kritis (&le; 5)</div>
    <div class="p-4 space-y-2 text-xs">
      @forelse($stokKritis as $sk)
        <div class="flex items-center justify-between rounded-xl px-3 py-2 {{ $sk->jumlahStok == 0 ? 'bg-red-50 text-red-800' : 'bg-amber-50 text-amber-900' }}">
          <span class="font-semibold">{{ $sk->namaObat }}</span>
          <span class="font-extrabold">{{ $sk->jumlahStok }} {{ $sk->satuan }}</span>
        </div>
      @empty
        <div class="text-emerald-700 font-medium">Semua stok obat dalam kondisi aman.</div>
      @endforelse
    </div>
  </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
  <div class="px-5 py-3.5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
    <h2 class="font-bold text-pine text-sm">Daftar Kunjungan Pasien</h2>
    <input id="cariKunjungan" type="text" placeholder="Cari pasien / dokter / status..." oninput="filterTabel('cariKunjungan','tabelKunjungan')" class="border border-slate-300 rounded-xl px-3 py-1.5 text-xs w-64">
  </div>
  <table id="tabelKunjungan" class="w-full text-sm">
    <thead class="bg-mint text-left text-xs uppercase tracking-wider text-pine">
      <tr><th class="px-5 py-3.5">No. Kunjungan</th><th class="px-4 py-3.5">Tanggal</th><th class="px-4 py-3.5">Pasien</th><th class="px-4 py-3.5">Dokter</th><th class="px-4 py-3.5">Status &amp; Tagihan</th><th class="px-5 py-3.5 text-right">Aksi Pembatalan</th></tr>
    </thead>
    <tbody>
    @foreach($rows as $k)
      @php
        $badge = match($k->statusKunjungan) {
          'SELESAI' => 'bg-emerald-100 text-emerald-800',
          'DIBATALKAN' => 'bg-red-100 text-red-800',
          'DIPANGGIL' => 'bg-amber-100 text-amber-800',
          default => 'bg-sky-100 text-sky-800',
        };
      @endphp
      <tr class="border-t border-slate-100 hover:bg-slate-50">
        <td class="px-5 py-3.5 font-bold text-pine">K-{{ str_pad($k->idKunjungan,4,'0',STR_PAD_LEFT) }}</td>
        <td class="px-4 py-3.5 text-xs text-slate-600">{{ $k->tanggalJadwal }}</td>
        <td class="px-4 py-3.5 font-medium">{{ $k->nama }} @if($k->jenisKelamin)<span class="text-xs text-slate-400">({{ $k->jenisKelamin }})</span>@endif</td>
        <td class="px-4 py-3.5 text-slate-600">{{ $k->namaDokter }}</td>
        <td class="px-4 py-3.5">
          <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-bold {{ $badge }}">{{ $k->statusKunjungan }}</span>
          @if($k->statusTagihan)<span class="ml-1 text-[11px] font-semibold text-slate-500">· {{ $k->statusTagihan }}</span>@endif
          @if($k->alasanPembatalan)<div class="text-xs text-slate-500 mt-1">Alasan: {{ $k->alasanPembatalan }}</div>@endif
        </td>
        <td class="px-5 py-3.5 text-right">
          @if(in_array($k->statusKunjungan,['TERDAFTAR','DIPANGGIL']) || ($k->statusKunjungan=='SELESAI' && $k->statusTagihan!='DITUTUP'))
            <form method="POST" action="/admin/kunjungan/{{ $k->idKunjungan }}/batal" class="inline-flex gap-2 items-center">@csrf
              <input name="alasan" required placeholder="Alasan pembatalan" class="border border-slate-300 rounded-lg px-3 py-1.5 text-xs w-44">
              <button class="bg-red-600 hover:bg-red-700 text-white rounded-lg px-3 py-1.5 text-xs font-semibold transition">Batalkan</button>
            </form>
          @else
            <span class="text-xs text-slate-400">-</span>
          @endif
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>
<script>
function filterTabel(inputId, tableId) {
  const q = document.getElementById(inputId).value.toLowerCase();
  document.querySelectorAll(`#${tableId} tbody tr`).forEach(tr => {
    tr.style.display = tr.innerText.toLowerCase().includes(q) ? '' : 'none';
  });
}
</script>
@endsection
