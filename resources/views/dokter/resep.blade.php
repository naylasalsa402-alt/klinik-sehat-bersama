@extends('layouts.app')
@section('title','Resep — '.$k->nama)
@section('sub','Stok habis hanya memberi peringatan; resep tetap tersimpan dan stok belum dikurangi')
@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 w-full">
  <form method="POST" class="space-y-3 mb-6">@csrf
    <div id="obat-list" class="space-y-2">
      <div class="flex flex-wrap gap-3 obat-row">
        <select name="obat_items[0][idObat]" class="flex-1 min-w-[220px] border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
          @foreach($obat as $o)<option value="{{ $o->idObat }}">{{ $o->namaObat }} (stok: {{ $o->jumlahStok ?? 0 }})</option>@endforeach
        </select>
        <input name="obat_items[0][jumlah]" type="number" min="1" required placeholder="Jumlah" class="w-28 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
        <input name="obat_items[0][aturan]" required placeholder="Aturan pakai (misal: 3 x 1 sesudah makan)" class="flex-1 min-w-[220px] border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
      </div>
    </div>
    <div class="flex gap-2">
      <button type="button" onclick="tambahBarisObat()" class="border border-pine text-pine hover:bg-mint rounded-xl px-4 py-2.5 text-sm font-semibold transition">+ Tambah Baris Obat</button>
      <button class="bg-leaf hover:bg-pine text-white rounded-xl px-5 py-2.5 text-sm font-semibold shadow-sm transition">Simpan Obat ke Resep</button>
    </div>
  </form>
  <script>
    let obIdx = 1;
    function tambahBarisObat() {
      const wrap = document.getElementById('obat-list');
      const row = wrap.querySelector('.obat-row').cloneNode(true);
      row.querySelector('select').name = `obat_items[${obIdx}][idObat]`;
      const inputs = row.querySelectorAll('input');
      inputs[0].name = `obat_items[${obIdx}][jumlah]`;
      inputs[0].value = '';
      inputs[1].name = `obat_items[${obIdx}][aturan]`;
      inputs[1].value = '';
      wrap.appendChild(row);
      obIdx++;
    }
  </script>

  <div class="overflow-x-auto rounded-xl border border-slate-200">
    @php $rp = fn($n) => 'Rp ' . number_format($n, 0, ',', '.'); $totalResep = 0; @endphp
    <table class="w-full text-sm">
      <thead class="bg-mint text-left text-xs uppercase tracking-wider text-pine">
        <tr><th class="px-4 py-3">Obat</th><th class="px-4 py-3">Jumlah</th><th class="px-4 py-3">Subtotal</th><th class="px-4 py-3">Aturan Pakai</th><th class="px-4 py-3">Ketersediaan Stok</th><th class="px-4 py-3">Status Penebusan</th><th class="px-4 py-3 text-right">Aksi</th></tr>
      </thead>
      <tbody>
      @forelse($items as $i)
        @php $sub = $i->hargaSaatDiresepkan * $i->jumlah; $totalResep += $sub; @endphp
        <tr class="border-t border-slate-100 hover:bg-slate-50">
          <td class="px-4 py-3 font-semibold">{{ $i->namaObat }}</td>
          <td class="px-4 py-3">{{ $i->jumlah }}</td>
          <td class="px-4 py-3 font-medium">{{ $rp($sub) }}</td>
          <td class="px-4 py-3 text-slate-600">{{ $i->aturanPenggunaan }}</td>
          <td class="px-4 py-3">
            @if(($i->jumlahStok ?? 0) >= $i->jumlah)
              <span class="rounded-full bg-emerald-100 text-emerald-800 px-2.5 py-0.5 text-xs font-bold">Tersedia ({{ $i->jumlahStok }})</span>
            @else
              <span class="rounded-full bg-amber-100 text-amber-800 px-2.5 py-0.5 text-xs font-bold">Stok kurang (tersedia {{ $i->jumlahStok ?? 0 }})</span>
            @endif
          </td>
          <td class="px-4 py-3"><span class="rounded-full bg-slate-100 text-slate-700 px-2.5 py-0.5 text-xs font-bold">{{ $i->statusPenebusan }}</span></td>
          <td class="px-4 py-3 text-right">
            @if($i->statusPenebusan !== 'DITEBUS')
              <form method="POST" action="/dokter/resep/{{ $k->idKunjungan }}/hapus/{{ $i->idDetailResep }}">@csrf
                <button class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
              </form>
            @else - @endif
          </td>
        </tr>
      @empty
        <tr><td class="px-4 py-6 text-center text-slate-500" colspan="7">Belum ada obat di resep.</td></tr>
      @endforelse
      @if($items->count())
        <tr class="border-t bg-slate-50 font-bold">
          <td class="px-4 py-3" colspan="2">Total Estimasi Biaya Obat</td>
          <td class="px-4 py-3 text-pine" colspan="5">{{ $rp($totalResep) }}</td>
        </tr>
      @endif
      </tbody>
    </table>
  </div>

  <div class="mt-5">
    <a href="/dokter/periksa/{{ $k->idKunjungan }}" class="inline-flex items-center gap-1 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 px-4 py-2 text-sm font-semibold text-pine transition">← Kembali ke Pemeriksaan</a>
  </div>
</div>
@endsection
