@extends('layouts.app')
@section('title','Tagihan — '.$k->nama)
@section('sub','Kunjungan K-'.str_pad($k->idKunjungan,4,'0',STR_PAD_LEFT).' · Status: '.$t->statusTagihan)
@section('content')
@php $rp=fn($n)=>'Rp '.number_format($n,0,',','.'); @endphp
@if($perluHitungUlang)
  <div class="mb-5 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 text-sm px-4 py-3 flex flex-wrap items-center justify-between gap-2">
    <span><b>Pembaruan dari Dokter:</b> Komponen tindakan/obat berubah (total terbaru: <b>{{ $rp($totalSekarang) }}</b>). Klik <b>Hitung Ulang</b> untuk menyesuaikan tagihan.</span>
    <form method="POST" action="/kasir/tagihan/{{ $t->idTagihan }}/hitung-ulang">@csrf
      <button class="bg-amber-600 hover:bg-amber-700 text-white rounded-lg px-3.5 py-1.5 text-xs font-bold transition">Hitung Ulang Sekarang</button>
    </form>
  </div>
@endif
<div class="grid lg:grid-cols-3 gap-6">
<div class="lg:col-span-2 space-y-6">
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-mint text-left text-xs uppercase tracking-wider text-pine">
        <tr><th class="px-5 py-3">Komponen</th><th class="px-4 py-3">Keterangan</th><th class="px-4 py-3 text-right">Subtotal</th><th class="px-4 py-3 text-right">Disetujui Asuransi</th><th class="px-5 py-3 text-right">Sisa Pasien</th></tr>
      </thead>
      <tbody>
      @foreach($detail as $d)
        <tr class="border-t border-slate-100">
          <td class="px-5 py-3 font-semibold text-pine">{{ $d->jenisBiaya }}</td>
          <td class="px-4 py-3">{{ $d->deskripsi }} × {{ $d->jumlah }}</td>
          <td class="px-4 py-3 text-right font-medium">{{ $rp($d->subtotal) }}</td>
          <td class="px-4 py-3 text-right font-semibold text-emerald-700">{{ $rp($d->disetujui) }}</td>
          <td class="px-5 py-3 text-right font-semibold {{ ($d->subtotal - $d->disetujui) > 0 ? 'text-amber-700' : 'text-slate-500' }}">{{ $rp(max(0, $d->subtotal - $d->disetujui)) }}</td>
        </tr>
      @endforeach
      <tr class="border-t font-bold bg-slate-50">
        <td class="px-5 py-3.5" colspan="2">Total Biaya</td>
        <td class="px-4 py-3.5 text-right text-pine">{{ $rp($t->totalBiaya) }}</td>
        <td class="px-4 py-3.5 text-right text-emerald-700">{{ $rp($h['as']) }}</td>
        <td class="px-5 py-3.5 text-right text-pine">{{ $rp($h['pasien']) }}</td>
      </tr>
      </tbody>
    </table>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
    <h2 class="font-bold text-pine mb-2">Ajukan Klaim Asuransi</h2>
    @if($peserta->isEmpty())
      <p class="text-sm text-slate-500">Pasien tidak memiliki kepesertaan asuransi aktif.</p>
    @else
      <p class="text-xs text-slate-600 mb-3">Klaim dikirim ke Sistem Perusahaan Asuransi secara berurutan. Sisa biaya yang tidak ditanggung asuransi pertama diajukan ke asuransi kedua.</p>
      <div class="space-y-1 text-sm mb-4">
        @foreach($peserta as $p)
          <div class="rounded-lg bg-mint px-3 py-2 font-medium text-pine">{{ $p->namaPerusahaan }} — Polis: <b>{{ $p->nomorPolis }}</b></div>
        @endforeach
      </div>
      <form method="POST" action="/kasir/tagihan/{{ $t->idTagihan }}/klaim">@csrf
        <button class="bg-leaf hover:bg-pine text-white rounded-xl px-5 py-2.5 text-sm font-semibold shadow-sm transition">Ajukan Klaim ke Asuransi</button>
      </form>
    @endif
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 text-sm space-y-2">
    <h2 class="font-bold text-pine mb-2">Riwayat Klaim, Pembayaran &amp; Penyesuaian</h2>
    @forelse($klaim as $c)
      <div class="rounded-lg bg-slate-50 px-3 py-2">Klaim <b>{{ $c->namaPerusahaan }}</b>: diajukan {{ $rp($c->nominalDiajukan) }}, disetujui {{ $rp($c->nominalDisetujui) }} — <b class="text-pine">{{ $c->statusKlaim }}</b></div>
    @empty
    @endforelse
    @foreach($bayar as $b)
      <div class="rounded-lg bg-emerald-50 px-3 py-2 text-emerald-900">Pembayaran <b>{{ $b->metodePembayaran }}</b>: {{ $rp($b->jumlahDibayar) }} ({{ $b->statusPembayaran }})</div>
    @endforeach
    @foreach($sesuai as $s)
      <div class="rounded-lg bg-amber-50 px-3 py-2 text-amber-900">Penyesuaian <b>{{ $s->jenis }}</b>: {{ $rp($s->selisihBiaya) }} — {{ $s->alasan }}</div>
    @endforeach
    @if($klaim->isEmpty() && $bayar->isEmpty() && $sesuai->isEmpty())
      <div class="text-slate-500">Belum ada riwayat klaim atau pembayaran.</div>
    @endif
  </div>
</div>

<div class="space-y-4">
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 text-sm space-y-2.5">
    <h2 class="font-bold text-pine border-b border-slate-100 pb-2">Ringkasan Tagihan</h2>
    <div class="flex justify-between"><span class="text-slate-600">Total biaya</span><b>{{ $rp($t->totalBiaya) }}</b></div>
    <div class="flex justify-between"><span class="text-slate-600">Porsi asuransi</span><b class="text-emerald-700">{{ $rp($h['as']) }}</b></div>
    <div class="flex justify-between"><span class="text-slate-600">Porsi pasien</span><b>{{ $rp($h['pasien']) }}</b></div>
    <div class="flex justify-between"><span class="text-slate-600">Sudah dibayar tunai</span><b>{{ $rp($h['tn']) }}</b></div>
    <div class="flex justify-between border-t border-slate-200 pt-2.5 text-base">
      <span class="font-bold">Sisa Tagihan</span>
      <b class="{{ $h['sisa']>0?'text-red-600':'text-emerald-700' }}">{{ $rp(max(0,$h['sisa'])) }}</b>
    </div>
    @if($resepInfo)
      <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs">
        <span class="text-slate-600">Status Resep (R-{{ str_pad($resepInfo->idResep,4,'0',STR_PAD_LEFT) }}):</span>
        <a href="/kasir/resep" class="font-bold text-leaf hover:underline">{{ $resepInfo->statusResep }} →</a>
      </div>
    @endif
  </div>

  @if($t->statusTagihan!='DITUTUP')
    @if($h['sisa'] > 0)
    <form method="POST" action="/kasir/tagihan/{{ $t->idTagihan }}/tunai" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-3">@csrf
      <h2 class="font-bold text-sm text-pine">Bayar Tunai (Wajib Lunas)</h2>
      <input name="jumlah" type="number" min="1" value="{{ $h['sisa'] }}" readonly class="w-full border border-slate-300 bg-slate-50 rounded-xl px-3.5 py-2.5 text-sm font-bold text-pine">
      <button class="w-full bg-pine hover:bg-pineDark text-white rounded-xl py-2.5 text-sm font-semibold shadow-sm transition">Lunasi Pembayaran Tunai</button>
    </form>
    @endif

    <form method="POST" action="/kasir/tagihan/{{ $t->idTagihan }}/hitung-ulang">@csrf
      <button class="w-full border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 rounded-xl py-2.5 text-sm font-semibold transition">Hitung Ulang (Diagnosis Berubah)</button>
    </form>

    <form method="POST" action="/kasir/tagihan/{{ $t->idTagihan }}/tutup">@csrf
      <button class="w-full rounded-xl py-2.5 text-sm font-semibold text-white shadow-sm transition {{ $h['sisa']>0?'bg-slate-400 cursor-not-allowed':'bg-emerald-700 hover:bg-emerald-800' }}">Tutup Transaksi</button>
    </form>

    @if($h['sisa']>0)
      <div class="rounded-xl bg-amber-50 border border-amber-300 text-amber-900 text-xs font-medium p-3.5">BELUM_LUNAS: transaksi belum bisa ditutup sebelum seluruh sisa biaya dibayar.</div>
    @endif
  @else
    <div class="rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-900 text-sm font-semibold p-4">Transaksi sudah ditutup (DITUTUP).</div>
  @endif
  <a href="/kasir/tagihan/{{ $t->idTagihan }}/kwitansi" class="block w-full text-center rounded-xl border border-pine bg-white hover:bg-mint text-pine py-2.5 text-sm font-semibold transition">Cetak Kwitansi / Struk</a>
</div>
</div>
@endsection
