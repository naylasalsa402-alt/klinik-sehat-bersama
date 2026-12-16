@extends('layouts.app')
@php $jk = $pasien->jenisKelamin === 'L' ? 'Laki-laki' : ($pasien->jenisKelamin === 'P' ? 'Perempuan' : '-'); @endphp
@section('title', 'Rekam Medis — ' . $pasien->nama)
@section('sub', 'NIK: ' . $pasien->nomorIdentitas . ' · ' . $jk . ' · Lahir: ' . $pasien->tanggalLahir . ' · ' . $pasien->alamat)
@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
  <div class="text-sm text-slate-600">Total Riwayat Kunjungan: <b class="text-pine">{{ $kunjungan->count() }}x</b></div>
  <div class="flex gap-2 print:hidden">
    <button type="button" onclick="window.print()" class="rounded-xl bg-red-600 hover:bg-red-700 text-white px-4 py-2 text-sm font-semibold shadow-sm transition">Cetak / PDF</button>
    <a href="{{ $backUrl }}" class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 px-4 py-2 text-sm font-semibold text-pine transition">← Kembali</a>
  </div>
</div>

<div class="space-y-5">
@forelse($kunjungan as $k)
  @php
    $badge = match($k->statusKunjungan) {
      'SELESAI' => 'bg-emerald-100 text-emerald-800',
      'DIBATALKAN' => 'bg-red-100 text-red-800',
      'DIPANGGIL' => 'bg-amber-100 text-amber-800',
      default => 'bg-sky-100 text-sky-800',
    };
  @endphp
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="bg-mint px-5 py-3 flex flex-wrap items-center justify-between gap-2">
      <div class="text-sm font-bold text-pine">
        K-{{ str_pad($k->idKunjungan, 4, '0', STR_PAD_LEFT) }} · {{ $k->tanggal }} ({{ substr($k->jamMulai, 0, 5) }}) · {{ $k->namaDokter }} ({{ $k->spesialisasi }})
      </div>
      <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $badge }}">{{ $k->statusKunjungan }}</span>
    </div>
    <div class="p-5 grid md:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
      <div>
        <div class="text-xs font-bold uppercase text-slate-500 mb-1">Keluhan &amp; Hasil</div>
        <div><b>Keluhan:</b> {{ $k->keluhan ?? '-' }}</div>
        <div><b>Hasil:</b> {{ $k->hasilPemeriksaan ?? '-' }}</div>
        <div><b>Catatan:</b> {{ $k->catatanTambahan ?? '-' }}</div>
        @if($k->alasanPembatalan)<div class="text-red-700 mt-1"><b>Alasan Batal:</b> {{ $k->alasanPembatalan }}</div>@endif
      </div>

      <div>
        <div class="text-xs font-bold uppercase text-slate-500 mb-1">Diagnosis</div>
        @forelse($k->diagnosis as $dx)
          <div class="mb-1">• <b>{{ $dx->namaDiagnosis }}</b> <span class="text-xs text-slate-400">({{ $dx->statusDiagnosis }})</span></div>
        @empty
          <div class="text-slate-400">-</div>
        @endforelse
        @if($k->riwayatDx->count())
          <div class="mt-2 pt-2 border-t border-slate-100 text-xs text-amber-800">
            @foreach($k->riwayatDx as $rw)
              <div>Riwayat: {{ $rw->diagnosisLama }} → <b>{{ $rw->diagnosisBaru }}</b></div>
            @endforeach
          </div>
        @endif
      </div>

      <div>
        <div class="text-xs font-bold uppercase text-slate-500 mb-1">Tindakan</div>
        @forelse($k->tindakan as $tk)
          <div class="mb-1">• {{ $tk->namaTindakan }} × {{ $tk->jumlah }}</div>
        @empty
          <div class="text-slate-400">-</div>
        @endforelse
      </div>

      <div>
        <div class="text-xs font-bold uppercase text-slate-500 mb-1">Resep Obat</div>
        @forelse($k->resep as $rs)
          <div class="mb-1">• {{ $rs->namaObat }} ({{ $rs->jumlah }}) — <span class="text-xs text-slate-500">{{ $rs->aturanPenggunaan }}</span> <span class="text-[11px] font-semibold text-pine">[{{ $rs->statusPenebusan }}]</span></div>
        @empty
          <div class="text-slate-400">-</div>
        @endforelse
      </div>
    </div>
  </div>
@empty
  <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">Pasien belum memiliki riwayat kunjungan.</div>
@endforelse
</div>
@endsection
