@extends('layouts.app')
@section('title','Daftar Kunjungan')
@section('sub','Antrean pasien Anda: terdaftar, dipanggil, dan selesai diperiksa')
@section('content')
<div class="grid md:grid-cols-4 gap-4 mb-6">
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pasien Hari Ini</div>
    <div class="text-2xl font-extrabold text-leaf mt-1">{{ $ringkas['hariIni'] }}</div>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Menunggu / Dipanggil</div>
    <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $ringkas['menunggu'] }}</div>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Selesai Diperiksa</div>
    <div class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $ringkas['selesai'] }}</div>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Jadwal Praktik Hari Ini</div>
    @forelse($jadwalHariIni as $jh)
      <div class="text-xs font-bold text-pine mt-1">{{ substr($jh->jamMulai,0,5) }}–{{ substr($jh->jamSelesai,0,5) }}
        <span class="ml-1 rounded-full px-2 py-0.5 text-[10px] {{ ($jh->statusKehadiran ?? 'HADIR') === 'HADIR' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">{{ $jh->statusKehadiran ?? 'HADIR' }}</span>
      </div>
    @empty
      <div class="text-xs text-slate-400 mt-1">Tidak ada jadwal hari ini</div>
    @endforelse
  </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
  <div class="px-5 py-3 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
    <span class="font-bold text-pine text-sm">Antrean Pasien</span>
    <input id="cariPasienDokter" type="text" placeholder="Cari nama pasien / keluhan..." oninput="const q=this.value.toLowerCase();document.querySelectorAll('#tabelDokter tbody tr').forEach(r=>r.style.display=r.innerText.toLowerCase().includes(q)?'':'none')" class="border border-slate-300 rounded-xl px-3 py-1.5 text-xs w-60">
  </div>
  <table id="tabelDokter" class="w-full text-sm">
    <thead class="bg-mint text-left text-xs uppercase tracking-wider text-pine">
      <tr><th class="px-5 py-3.5">No.</th><th class="px-4 py-3.5">Tanggal</th><th class="px-4 py-3.5">Pasien</th><th class="px-4 py-3.5">Keluhan</th><th class="px-4 py-3.5">Status</th><th class="px-5 py-3.5 text-right">Aksi</th></tr>
    </thead>
    <tbody>
    @forelse($rows as $k)
      @php
        $badge = match($k->statusKunjungan) {
          'SELESAI' => 'bg-emerald-100 text-emerald-800',
          'DIPANGGIL' => 'bg-amber-100 text-amber-800',
          default => 'bg-sky-100 text-sky-800',
        };
      @endphp
      <tr class="border-t border-slate-100 hover:bg-slate-50">
        <td class="px-5 py-3.5 font-bold text-pine">K-{{ str_pad($k->idKunjungan,4,'0',STR_PAD_LEFT) }}</td>
        <td class="px-4 py-3.5 text-xs text-slate-600">{{ $k->tanggalJadwal }}</td>
        <td class="px-4 py-3.5 font-medium">
          {{ $k->nama }}
          @if($k->jenisKelamin)<span class="text-xs text-slate-500">({{ $k->jenisKelamin }})</span>@endif
        </td>
        <td class="px-4 py-3.5 text-slate-600">{{ $k->keluhan ?? '-' }}</td>
        <td class="px-4 py-3.5"><span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-bold {{ $badge }}">{{ $k->statusKunjungan }}</span></td>
        <td class="px-5 py-3.5 text-right">
          <div class="flex gap-2 justify-end">
            @if($k->statusKunjungan=='TERDAFTAR')
              <form method="POST" action="/dokter/periksa/{{ $k->idKunjungan }}">@csrf<input type="hidden" name="aksi" value="panggil">
                <button class="border border-pine text-pine hover:bg-mint rounded-lg px-3.5 py-1.5 text-xs font-semibold transition">Panggil</button>
              </form>
            @endif
            <a href="/dokter/rekam-medis/{{ $k->idPasien }}" class="border border-slate-300 text-slate-700 hover:bg-slate-100 rounded-lg px-3.5 py-1.5 text-xs font-semibold transition">Rekam Medis</a>
            <a href="/dokter/periksa/{{ $k->idKunjungan }}" class="bg-pine hover:bg-pineDark text-white rounded-lg px-4 py-1.5 text-xs font-semibold transition">
              {{ in_array($k->statusKunjungan,['TERDAFTAR','DIPANGGIL'])?'Periksa':'Lihat / Ubah Diagnosis' }}
            </a>
          </div>
        </td>
      </tr>
    @empty
      <tr><td class="px-5 py-6 text-center text-slate-500" colspan="6">Belum ada kunjungan untuk Anda.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
@endsection
