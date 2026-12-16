@extends('layouts.app')
@section('title', 'Laporan Klinik Detail')
@section('sub', 'Laporan demografi pasien, medis detail, kinerja dokter, penghasilan harian, dan audit kondisi khusus')
@section('content')
@php $rp = fn($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp

<div class="print:hidden bg-white rounded-2xl border border-slate-200 shadow-sm p-4 mb-6">
  <form method="GET" action="/admin/laporan" class="flex flex-wrap gap-2.5 items-end text-xs">
    <div>
      <label class="block font-semibold text-slate-600 mb-1">Dari Tanggal</label>
      <input type="date" name="dari" value="{{ $filter['dari'] }}" class="border border-slate-300 rounded-xl px-3 py-2">
    </div>
    <div>
      <label class="block font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
      <input type="date" name="sampai" value="{{ $filter['sampai'] }}" class="border border-slate-300 rounded-xl px-3 py-2">
    </div>
    <div>
      <label class="block font-semibold text-slate-600 mb-1">Dokter</label>
      <select name="idDokter" class="border border-slate-300 rounded-xl px-3 py-2 bg-white">
        <option value="">Semua Dokter</option>
        @foreach($dokterList as $dl)
          <option value="{{ $dl->idDokter }}" @selected($filter['idDokter'] == $dl->idDokter)>{{ $dl->namaDokter }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="block font-semibold text-slate-600 mb-1">Jenis Kelamin</label>
      <select name="jk" class="border border-slate-300 rounded-xl px-3 py-2 bg-white">
        <option value="">Semua</option>
        <option value="L" @selected($filter['jk'] === 'L')>Laki-laki</option>
        <option value="P" @selected($filter['jk'] === 'P')>Perempuan</option>
      </select>
    </div>
    <div>
      <label class="block font-semibold text-slate-600 mb-1">Status Kunjungan</label>
      <select name="status" class="border border-slate-300 rounded-xl px-3 py-2 bg-white">
        <option value="">Semua Status</option>
        @foreach(['TERDAFTAR','DIPANGGIL','SELESAI','DIBATALKAN'] as $st)
          <option value="{{ $st }}" @selected($filter['status'] === $st)>{{ $st }}</option>
        @endforeach
      </select>
    </div>
    <button class="bg-pine hover:bg-pineDark text-white rounded-xl px-4 py-2 font-semibold transition">Terapkan Filter</button>
    <a href="/admin/laporan" class="border border-slate-300 text-slate-700 hover:bg-slate-50 rounded-xl px-3.5 py-2 font-semibold transition">Reset</a>
    <div class="ml-auto flex gap-2">
      <button type="button" onclick="window.print()" class="bg-red-600 hover:bg-red-700 text-white rounded-xl px-4 py-2 font-semibold shadow-sm transition">Cetak / PDF</button>
      <a href="/admin/laporan/export?{{ http_build_query(array_filter($filter)) }}" class="bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl px-4 py-2 font-semibold shadow-sm transition">Export Excel</a>
    </div>
  </form>
</div>

<div class="hidden print:block mb-4 border-b pb-3">
  <h2 class="text-xl font-bold">LAPORAN KLINIK SEHAT BERSAMA</h2>
  <p class="text-xs text-slate-600">Dicetak: {{ now()->format('d M Y H:i') }} @if($filter['dari'] || $filter['sampai']) · Periode: {{ $filter['dari'] ?: '-' }} s/d {{ $filter['sampai'] ?: '-' }} @endif</p>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
  <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Demografi Pasien</div>
    <div class="text-2xl font-extrabold text-pine mt-1">{{ $ringkas['pasien'] }} Pasien</div>
    <div class="text-xs text-slate-600 mt-1">Laki-laki: <b class="text-sky-700">{{ $ringkas['pasienL'] }}</b> · Perempuan: <b class="text-pink-700">{{ $ringkas['pasienP'] }}</b></div>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kunjungan (Filter Aktif)</div>
    <div class="text-2xl font-extrabold text-pine mt-1">{{ $ringkas['kunjungan'] }} <span class="text-xs font-semibold text-leaf">({{ $ringkas['hariIni'] }} hari ini)</span></div>
    <div class="text-xs text-slate-600 mt-1">Selesai: <b>{{ $ringkas['selesai'] }}</b> · Batal: <b>{{ $ringkas['dibatalkan'] }}</b></div>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Penghasilan Hari Ini / Kemarin</div>
    <div class="text-xl font-extrabold text-leaf mt-1">{{ $rp($ringkas['penghasilanHariIni']) }}</div>
    <div class="text-xs text-slate-600 mt-1">Kemarin: <b>{{ $rp($ringkas['penghasilanKemarin']) }}</b></div>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pendapatan (Filter)</div>
    <div class="text-xl font-extrabold text-pine mt-1">{{ $rp($ringkas['totalBiaya']) }}</div>
    <div class="text-xs text-slate-600 mt-1">Asuransi: <b class="text-leaf">{{ $rp($ringkas['asuransi']) }}</b> · Tunai: <b>{{ $rp($ringkas['tunai']) }}</b></div>
  </div>
</div>

<div class="grid xl:grid-cols-2 gap-6 mb-8">
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="bg-mint px-5 py-3 font-bold text-pine text-sm">Laporan Penghasilan Harian (Tunai &amp; Klaim Asuransi)</div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase text-slate-600">
          <tr><th class="px-4 py-2.5">Tanggal</th><th class="px-4 py-2.5">Transaksi</th><th class="px-4 py-2.5">Tunai</th><th class="px-4 py-2.5">Asuransi</th><th class="px-4 py-2.5 text-right">Total</th></tr>
        </thead>
        <tbody>
          @forelse($penghasilanHarian as $ph)
            <tr class="border-t border-slate-100 hover:bg-slate-50">
              <td class="px-4 py-2.5 font-semibold text-pine">
                {{ $ph->tanggal }}
                @if($ph->tanggal == now()->toDateString()) <span class="ml-1 rounded-full bg-emerald-100 text-emerald-800 px-2 py-0.5 text-[10px] font-bold">Hari Ini</span>
                @elseif($ph->tanggal == now()->subDay()->toDateString()) <span class="ml-1 rounded-full bg-slate-100 text-slate-700 px-2 py-0.5 text-[10px] font-bold">Kemarin</span> @endif
              </td>
              <td class="px-4 py-2.5">{{ $ph->transaksi }}x</td>
              <td class="px-4 py-2.5">{{ $rp($ph->tunai) }}</td>
              <td class="px-4 py-2.5 text-leaf font-medium">{{ $rp($ph->asuransi) }}</td>
              <td class="px-4 py-2.5 text-right font-extrabold text-pine">{{ $rp($ph->total) }}</td>
            </tr>
          @empty
            <tr><td class="px-4 py-4 text-center text-slate-500" colspan="5">Belum ada riwayat penghasilan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="bg-mint px-5 py-3 font-bold text-pine text-sm">Laporan Jumlah Pasien per Dokter</div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase text-slate-600">
          <tr><th class="px-4 py-2.5">Dokter</th><th class="px-4 py-2.5">Hari Ini</th><th class="px-4 py-2.5">Selesai</th><th class="px-4 py-2.5">Batal</th><th class="px-4 py-2.5 text-right">Total Ditangani</th></tr>
        </thead>
        <tbody>
          @foreach($rekapDokter as $d)
            <tr class="border-t border-slate-100 hover:bg-slate-50">
              <td class="px-4 py-2.5 font-semibold">{{ $d->namaDokter }} <span class="text-xs font-normal text-slate-500">({{ $d->spesialisasi }})</span></td>
              <td class="px-4 py-2.5 font-bold text-leaf">{{ $d->hari_ini }}</td>
              <td class="px-4 py-2.5 text-emerald-700 font-semibold">{{ $d->selesai }}</td>
              <td class="px-4 py-2.5 text-red-600">{{ $d->batal }}</td>
              <td class="px-4 py-2.5 text-right font-extrabold text-pine">{{ $d->total_pasien }} pasien</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-8">
  <div class="bg-mint px-5 py-3 font-bold text-pine text-sm">Laporan Medis Detail, Kunjungan &amp; Pelunasan Tagihan</div>
  <div class="overflow-x-auto">
    <table class="w-full text-xs">
      <thead class="bg-slate-50 text-left uppercase text-slate-600">
        <tr>
          <th class="px-3 py-2.5">No. / Tgl</th>
          <th class="px-3 py-2.5">Pasien &amp; JK</th>
          <th class="px-3 py-2.5">Dokter</th>
          <th class="px-3 py-2.5">Keluhan &amp; Hasil Pemeriksaan</th>
          <th class="px-3 py-2.5">Diagnosis &amp; Tindakan</th>
          <th class="px-3 py-2.5">Obat Resep</th>
          <th class="px-3 py-2.5 text-right">Tagihan &amp; Pelunasan</th>
        </tr>
      </thead>
      <tbody>
        @forelse($detailKunjungan as $dk)
          <tr class="border-t border-slate-100 hover:bg-slate-50 align-top">
            <td class="px-3 py-2.5">
              <div class="font-bold text-pine">K-{{ str_pad($dk->idKunjungan, 4, '0', STR_PAD_LEFT) }}</div>
              <div class="text-slate-500">{{ $dk->tanggal }}</div>
              <span class="inline-block mt-1 rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold">{{ $dk->statusKunjungan }}</span>
            </td>
            <td class="px-3 py-2.5">
              <div class="font-semibold text-sm">{{ $dk->namaPasien }}</div>
              @if($dk->jenisKelamin === 'L')<span class="rounded-full bg-sky-100 text-sky-800 px-2 py-0.5 font-semibold">Laki-laki</span>
              @elseif($dk->jenisKelamin === 'P')<span class="rounded-full bg-pink-100 text-pink-800 px-2 py-0.5 font-semibold">Perempuan</span>
              @else - @endif
              <div class="mt-1 print:hidden"><a href="/admin/rekam-medis/{{ $dk->idPasien }}" class="text-leaf font-semibold hover:underline">Rekam Medis →</a></div>
            </td>
            <td class="px-3 py-2.5 text-slate-700 font-medium">{{ $dk->namaDokter }}</td>
            <td class="px-3 py-2.5">
              <div><b>Keluhan:</b> {{ $dk->keluhan ?? '-' }}</div>
              <div><b>Hasil:</b> {{ $dk->hasilPemeriksaan ?? '-' }}</div>
              @if($dk->catatanTambahan)<div><b>Catatan:</b> {{ $dk->catatanTambahan }}</div>@endif
              @if($dk->alasanPembatalan)<div class="text-red-700"><b>Batal:</b> {{ $dk->alasanPembatalan }}</div>@endif
            </td>
            <td class="px-3 py-2.5">
              <div><b>Dx:</b> {{ $dk->diagnosis_list ?: '-' }}</div>
              <div><b>Tindakan:</b> {{ $dk->tindakan_list ?: '-' }}</div>
            </td>
            <td class="px-3 py-2.5">{{ $dk->obat_list ?: '-' }}</td>
            <td class="px-3 py-2.5 text-right">
              @if($dk->totalBiaya !== null)
                <div class="font-bold text-sm text-pine">{{ $rp($dk->totalBiaya) }}</div>
                <div class="text-[11px] text-slate-500">Asuransi: {{ $rp($dk->ditanggungAsuransi) }} · Pasien: {{ $rp($dk->ditanggungPasien) }}</div>
                @if(in_array($dk->statusTagihan, ['LUNAS', 'DITUTUP']))
                  <span class="inline-block mt-0.5 rounded-full bg-emerald-100 text-emerald-800 px-2 py-0.5 text-[10px] font-bold">LUNAS ({{ $dk->metodeLunas }})</span>
                @else
                  <span class="inline-block mt-0.5 rounded-full bg-amber-100 text-amber-800 px-2 py-0.5 text-[10px] font-bold">BELUM LUNAS</span>
                @endif
              @else
                <span class="text-slate-400">Belum ada tagihan</span>
              @endif
            </td>
          </tr>
        @empty
          <tr><td class="px-4 py-6 text-center text-slate-500" colspan="7">Tidak ada data sesuai filter.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<h2 class="text-lg font-bold text-pine mb-3">Laporan Audit &amp; Kondisi Khusus</h2>
<div class="grid xl:grid-cols-4 gap-5">
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
    <h3 class="font-bold text-sm text-pine mb-3">Pemindahan Kunjungan</h3>
    <div class="space-y-2 text-xs">
      @forelse($riwayatPindah as $m)
        <div class="rounded-lg bg-slate-50 p-2.5 border border-slate-100">
          <div class="font-semibold">{{ $m->namaPasien }}</div>
          <div class="text-slate-700"><span class="text-red-700">{{ $m->dokterAsal }}</span> → <span class="text-emerald-700 font-semibold">{{ $m->dokterTujuan }}</span></div>
          <div class="text-slate-600">{{ $m->alasan }} · oleh {{ $m->namaPetugas }}</div>
          <div class="text-slate-400 mt-0.5">{{ $m->waktuPemindahan }}</div>
        </div>
      @empty
        <div class="text-slate-500">Belum ada pemindahan.</div>
      @endforelse
    </div>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
    <h3 class="font-bold text-sm text-pine mb-3">Perubahan Diagnosis</h3>
    <div class="space-y-2 text-xs">
      @forelse($riwayatDx as $r)
        <div class="rounded-lg bg-slate-50 p-2.5 border border-slate-100">
          <div class="font-semibold">K-{{ str_pad($r->idKunjungan, 4, '0', STR_PAD_LEFT) }} · {{ $r->namaPasien }}</div>
          <div class="text-slate-700">{{ $r->diagnosisLama }} → <b>{{ $r->diagnosisBaru }}</b></div>
          @if($r->alasan)<div class="text-slate-500">Alasan: {{ $r->alasan }}</div>@endif
        </div>
      @empty
        <div class="text-slate-500">Belum ada perubahan diagnosis.</div>
      @endforelse
    </div>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
    <h3 class="font-bold text-sm text-pine mb-3">Penyesuaian Tagihan</h3>
    <div class="space-y-2 text-xs">
      @forelse($riwayatSesuai as $s)
        <div class="rounded-lg bg-slate-50 p-2.5 border border-slate-100">
          <div class="font-semibold">K-{{ str_pad($s->idKunjungan, 4, '0', STR_PAD_LEFT) }} · {{ $s->namaPasien }} ({{ $s->jenis }})</div>
          <div class="text-amber-800 font-semibold">Selisih: {{ $rp($s->selisihBiaya) }}</div>
          <div class="text-slate-600">{{ $s->alasan }}</div>
        </div>
      @empty
        <div class="text-slate-500">Belum ada penyesuaian tagihan.</div>
      @endforelse
    </div>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
    <h3 class="font-bold text-sm text-pine mb-3">Status Penebusan Resep</h3>
    <div class="space-y-2 text-xs">
      @forelse($resepLaporan as $rs)
        <div class="rounded-lg bg-slate-50 p-2.5 border border-slate-100 flex items-center justify-between gap-2">
          <div>
            <div class="font-semibold">R-{{ str_pad($rs->idResep, 4, '0', STR_PAD_LEFT) }} · {{ $rs->namaPasien }}</div>
            <div class="text-slate-400">{{ $rs->tanggalResep }}</div>
          </div>
          <span class="rounded-full bg-mint text-pine px-2 py-0.5 font-bold">{{ $rs->statusResep }}</span>
        </div>
      @empty
        <div class="text-slate-500">Belum ada resep.</div>
      @endforelse
    </div>
  </div>
</div>
@endsection
