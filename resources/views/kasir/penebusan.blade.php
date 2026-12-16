@extends('layouts.app')
@section('title','Penebusan Resep')
@section('sub','Validasi stok dan penyerahan obat kepada pasien')
@section('content')
@php $rp = fn($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp
<div class="grid xl:grid-cols-2 gap-6">
@forelse($rows as $idResep => $items)
  @php
    $badge = match($items[0]->statusResep) {
      'DITEBUS' => 'bg-emerald-100 text-emerald-800',
      'SEBAGIAN' => 'bg-amber-100 text-amber-800',
      default => 'bg-red-100 text-red-800',
    };
  @endphp
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="bg-mint px-5 py-3 flex flex-wrap items-center justify-between gap-2">
      <div>
        <div class="text-sm font-bold text-pine">Resep R-{{ str_pad($idResep,4,'0',STR_PAD_LEFT) }} · {{ $items[0]->nama }}</div>
        @if($items[0]->idTagihan)
          <a href="/kasir/tagihan/{{ $items[0]->idTagihan }}" class="text-[11px] font-semibold text-leaf hover:underline">Tagihan: {{ $items[0]->statusTagihan }} (Buka →)</a>
        @endif
      </div>
      <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $badge }}">{{ $items[0]->statusResep }}</span>
    </div>
    <table class="w-full text-sm">
      <thead class="bg-slate-50 text-left text-xs uppercase text-slate-600">
        <tr><th class="px-4 py-2.5">Obat</th><th class="px-4 py-2.5">Jml</th><th class="px-4 py-2.5">Subtotal</th><th class="px-4 py-2.5">Stok</th><th class="px-4 py-2.5">Status</th><th class="px-4 py-2.5 text-right">Aksi</th></tr>
      </thead>
      <tbody>
      @foreach($items as $i)
        <tr class="border-t border-slate-100">
          <td class="px-4 py-3 font-medium">{{ $i->namaObat }}<div class="text-[11px] text-slate-400">{{ $i->aturanPenggunaan }}</div></td>
          <td class="px-4 py-3">{{ $i->jumlah }}</td>
          <td class="px-4 py-3 text-xs font-semibold">{{ $rp($i->hargaSaatDiresepkan * $i->jumlah) }}</td>
          <td class="px-4 py-3 font-bold {{ ($i->jumlahStok??0)<$i->jumlah?'text-red-600':'text-emerald-700' }}">{{ $i->jumlahStok ?? 0 }}</td>
          <td class="px-4 py-3"><span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold">{{ $i->statusPenebusan }}</span></td>
          <td class="px-4 py-3 text-right">
            @if($i->statusPenebusan!='DITEBUS')
              <form method="POST" action="/kasir/resep/tebus/{{ $i->idDetailResep }}">@csrf
                <button class="bg-leaf hover:bg-pine text-white rounded-lg px-3.5 py-1.5 text-xs font-semibold transition">Tebus</button>
              </form>
            @else
              <span class="text-xs text-emerald-700 font-semibold">Selesai</span>
            @endif
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
@empty
  <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">Belum ada resep.</div>
@endforelse
</div>
@endsection
