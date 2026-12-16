@extends('layouts.app')
@section('title','Tagihan, Klaim Asuransi & Pembayaran')
@section('sub','Kelola tagihan kunjungan selesai, pengajuan klaim asuransi, pembayaran tunai, dan riwayat transaksi')
@section('content')
@php $rp=fn($n)=>'Rp '.number_format($n,0,',','.'); @endphp

<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-7">
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Penghasilan Hari Ini</div>
    <div class="text-2xl font-extrabold text-leaf mt-1">{{ $rp($ringkas['hariIni']) }}</div>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Penghasilan Kemarin</div>
    <div class="text-2xl font-extrabold text-slate-700 mt-1">{{ $rp($ringkas['kemarin']) }}</div>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Tagihan</div>
    <div class="text-2xl font-extrabold text-pine mt-1">{{ $rp($ringkas['total']) }}</div>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Asuransi / Tunai</div>
    <div class="text-sm font-extrabold text-leaf mt-1">{{ $rp($ringkas['asuransi']) }} <div class="text-xs font-semibold text-pine">Tunai: {{ $rp($ringkas['tunai']) }}</div></div>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Status Transaksi</div>
    <div class="text-base font-extrabold text-slate-800 mt-1">{{ $ringkas['ditutup'] }} ditutup · <span class="text-amber-600">{{ $ringkas['belumLunas'] }} belum lunas</span></div>
  </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-x-auto mb-8">
  <div class="px-5 py-3.5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
    <div>
      <h2 class="font-bold text-pine text-sm">Daftar Tagihan Kunjungan Selesai</h2>
      <span class="text-xs text-slate-500">Klik <b>Buka / Klaim Asuransi</b> untuk mengajukan klaim, pelunasan tunai, atau cetak kwitansi</span>
    </div>
    <input id="cariTagihanKasir" type="text" placeholder="Cari pasien / dokter / status..." oninput="const q=this.value.toLowerCase();document.querySelectorAll('#tabelKasir tbody tr').forEach(r=>r.style.display=r.innerText.toLowerCase().includes(q)?'':'none')" class="border border-slate-300 rounded-xl px-3 py-1.5 text-xs w-60">
  </div>
  <table id="tabelKasir" class="w-full text-sm">
    <thead class="bg-mint text-left text-xs uppercase tracking-wider text-pine">
      <tr>
        <th class="px-5 py-3.5">No.</th>
        <th class="px-4 py-3.5">Pasien &amp; Asuransi</th>
        <th class="px-4 py-3.5">Total Biaya</th>
        <th class="px-4 py-3.5">Asuransi / Pasien</th>
        <th class="px-4 py-3.5">Status</th>
        <th class="px-5 py-3.5 text-right">Aksi</th>
      </tr>
    </thead>
    <tbody>
    @forelse($rows as $r)
      @php
        $badge = match($r->statusTagihan) {
          'DITUTUP' => 'bg-emerald-100 text-emerald-800',
          'LUNAS' => 'bg-sky-100 text-sky-800',
          'BELUM_LUNAS' => 'bg-amber-100 text-amber-800',
          default => 'bg-slate-100 text-slate-700',
        };
      @endphp
      <tr class="border-t border-slate-100 hover:bg-slate-50/80">
        <td class="px-5 py-3.5 font-bold text-pine">
          K-{{ str_pad($r->idKunjungan,4,'0',STR_PAD_LEFT) }}
          <div class="text-[11px] font-normal text-slate-500">{{ $r->tanggal }} · {{ $r->namaDokter }}</div>
        </td>
        <td class="px-4 py-3.5">
          <div class="font-semibold text-slate-800">{{ $r->nama }} @if($r->jenisKelamin)<span class="text-xs text-slate-400">({{ $r->jenisKelamin }})</span>@endif</div>
          <div class="flex flex-wrap gap-1 mt-1">
            @forelse($r->asuransi_list as $as)
              <span class="rounded-md bg-mint text-pine px-2 py-0.5 text-[11px] font-semibold">{{ $as }}</span>
            @empty
              <span class="text-[11px] text-slate-400">Tanpa asuransi (Tunai)</span>
            @endforelse
          </div>
        </td>
        <td class="px-4 py-3.5 font-bold">{{ $r->idTagihan ? $rp($r->totalBiaya) : '-' }}</td>
        <td class="px-4 py-3.5 text-xs text-slate-600">
          @if($r->idTagihan)
            <div>Asuransi: <b class="text-leaf">{{ $rp($r->ditanggungAsuransi) }}</b></div>
            <div>Pasien: <b>{{ $rp($r->ditanggungPasien) }}</b></div>
          @else - @endif
        </td>
        <td class="px-4 py-3.5">
          <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-bold {{ $badge }}">{{ $r->statusTagihan ?? 'BELUM DIHITUNG' }}</span>
          @if($r->metode_lunas)<div class="text-[11px] text-slate-500 mt-1">Via: <b>{{ $r->metode_lunas }}</b></div>@endif
        </td>
        <td class="px-5 py-3.5 text-right">
          @if($r->idTagihan)
            <div class="inline-flex gap-1.5">
              <a class="inline-block bg-pine hover:bg-pineDark text-white rounded-xl px-3.5 py-2 text-xs font-semibold shadow-sm transition" href="/kasir/tagihan/{{ $r->idTagihan }}">
                {{ $r->asuransi_list->isNotEmpty() && $r->statusTagihan !== 'DITUTUP' ? 'Buka / Klaim Asuransi' : 'Buka Tagihan' }}
              </a>
              <a class="inline-block border border-slate-300 bg-white hover:bg-slate-50 text-pine rounded-xl px-3 py-2 text-xs font-semibold transition" href="/kasir/tagihan/{{ $r->idTagihan }}/kwitansi">Kwitansi</a>
            </div>
          @else
            <form method="POST" action="/kasir/hitung/{{ $r->idKunjungan }}">@csrf
              <button class="bg-leaf hover:bg-pine text-white rounded-xl px-4 py-2 text-xs font-semibold shadow-sm transition">Hitung Biaya</button>
            </form>
          @endif
        </td>
      </tr>
    @empty
      <tr><td class="px-5 py-6 text-center text-slate-500" colspan="6">Belum ada kunjungan selesai.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>

<div class="grid lg:grid-cols-2 gap-6">
  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="bg-mint px-5 py-3 font-bold text-pine text-sm">Riwayat Klaim Asuransi Terbaru</div>
    <div class="divide-y divide-slate-100 text-sm">
      @forelse($riwayatKlaim as $c)
        <div class="px-5 py-3 flex items-center justify-between gap-3 hover:bg-slate-50">
          <div>
            <div class="font-semibold text-slate-800">K-{{ str_pad($c->idKunjungan,4,'0',STR_PAD_LEFT) }} · {{ $c->nama }}</div>
            <div class="text-xs text-slate-500">{{ $c->namaPerusahaan }} · Diajukan {{ $rp($c->nominalDiajukan) }} → Disetujui <b class="text-leaf">{{ $rp($c->nominalDisetujui) }}</b></div>
          </div>
          <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-pine">{{ $c->statusKlaim }}</span>
        </div>
      @empty
        <div class="px-5 py-4 text-slate-500 text-xs">Belum ada riwayat klaim asuransi.</div>
      @endforelse
    </div>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="bg-mint px-5 py-3 font-bold text-pine text-sm">Riwayat Pembayaran Terbaru</div>
    <div class="divide-y divide-slate-100 text-sm">
      @forelse($riwayatBayar as $b)
        <div class="px-5 py-3 flex items-center justify-between gap-3 hover:bg-slate-50">
          <div>
            <div class="font-semibold text-slate-800">K-{{ str_pad($b->idKunjungan,4,'0',STR_PAD_LEFT) }} · {{ $b->nama }}</div>
            <div class="text-xs text-slate-500">{{ $b->tanggalPembayaran }} · Metode: <b>{{ $b->metodePembayaran }}</b></div>
          </div>
          <div class="text-right">
            <div class="font-bold text-pine">{{ $rp($b->jumlahDibayar) }}</div>
            <div class="text-[11px] font-semibold text-emerald-700">{{ $b->statusPembayaran }}</div>
          </div>
        </div>
      @empty
        <div class="px-5 py-4 text-slate-500 text-xs">Belum ada riwayat pembayaran.</div>
      @endforelse
    </div>
  </div>
</div>
@endsection
