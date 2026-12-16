@extends('layouts.app')
@section('title','Jadwal & Kehadiran Dokter')
@section('sub','Jika dokter tidak hadir, ubah status lalu pindahkan pasien ke dokter pengganti di hari yang sama')
@section('content')
<form method="POST" action="/admin/jadwal" class="bg-white rounded-xl border p-4 mb-6 flex flex-wrap gap-2 items-center text-sm">@csrf
  <span class="font-semibold text-pine mr-2">Tambah jadwal:</span>
  <select name="idDokter" required class="border rounded-lg px-3 py-1.5">
    @foreach($dokter as $d)<option value="{{ $d->idDokter }}">{{ $d->namaDokter }} ({{ $d->spesialisasi }})</option>@endforeach
  </select>
  <input name="tanggal" type="date" value="{{ date('Y-m-d') }}" required class="border rounded-lg px-3 py-1.5">
  <input name="jamMulai" type="time" value="08:00" required class="border rounded-lg px-2 py-1.5">
  <span>–</span>
  <input name="jamSelesai" type="time" value="12:00" required class="border rounded-lg px-2 py-1.5">
  <button class="bg-leaf text-white rounded-lg px-4 py-1.5 font-medium">Simpan jadwal</button>
</form>
@foreach($jadwal as $j)
<div class="bg-white rounded-xl border p-5 mb-4">
  <div class="flex flex-wrap items-center justify-between gap-2">
    <div>
      <b>{{ $j->namaDokter }}</b>
      <span class="text-sm text-slate-500">{{ $j->tanggal }} · {{ substr($j->jamMulai,0,5) }}–{{ substr($j->jamSelesai,0,5) }}</span>
      <span class="ml-2 rounded-full bg-slate-100 text-slate-700 px-2.5 py-0.5 text-xs font-semibold">{{ $j->kunjungan->count() }} pasien aktif</span>
    </div>
    <form method="POST" action="/admin/jadwal/{{ $j->idJadwal }}/kehadiran" class="flex items-center gap-2">@csrf
      <span class="px-2 py-1 rounded text-sm {{ $j->status=='HADIR'?'bg-green-100 text-green-700':'bg-red-100 text-red-700' }}">{{ $j->status }}</span>
      <input type="hidden" name="status" value="{{ $j->status=='HADIR'?'TIDAK_HADIR':'HADIR' }}">
      <button class="text-leaf hover:underline text-sm">Ubah ke {{ $j->status=='HADIR'?'TIDAK_HADIR':'HADIR' }}</button></form>
  </div>
  @if($j->status=='TIDAK_HADIR' && $j->kunjungan->count())
  <div class="mt-4 border-t pt-3 text-sm space-y-2"><div class="font-medium">Pasien yang perlu dipindahkan:</div>
  @foreach($j->kunjungan as $k)
    <form method="POST" action="/admin/pindah" class="flex flex-wrap gap-2 items-center">@csrf<input type="hidden" name="idKunjungan" value="{{ $k->idKunjungan }}">
      <span class="w-40">{{ $k->nama }}</span>
      <select name="idJadwalTujuan" required class="border rounded px-2 py-1"><option value="">Pilih dokter pengganti</option>@foreach($j->pengganti as $g)<option value="{{ $g->idJadwal }}">{{ $g->namaDokter }}</option>@endforeach</select>
      <input name="alasan" value="Dokter tidak hadir" class="border rounded px-2 py-1"><button class="bg-pine text-white rounded px-3 py-1">Pindahkan</button></form>
  @endforeach
  @if($j->pengganti->isEmpty())
    <div class="text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 flex flex-wrap items-center justify-between gap-2">
      <span>Tidak ada dokter pengganti pada hari ini. Tawarkan jadwal lain kepada pasien.</span>
      <a href="/admin/pendaftaran" class="font-bold text-pine hover:underline">Buka Pendaftaran Jadwal Lain →</a>
    </div>
  @endif</div>
  @endif
</div>
@endforeach
<h2 class="font-semibold mt-8 mb-2">Riwayat pemindahan</h2>
<div class="bg-white rounded-xl border overflow-x-auto"><table class="w-full text-sm"><thead class="bg-mint text-left"><tr><th class="p-3">Waktu</th><th>Pasien</th><th>Dokter Asal → Dokter Tujuan</th><th>Alasan</th><th>Petugas</th></tr></thead><tbody>
@forelse($riwayat as $m)<tr class="border-t"><td class="p-3">{{ $m->waktuPemindahan }}</td><td class="font-medium">{{ $m->nama }}</td><td><span class="text-red-700">{{ $m->dokterAsal }}</span> → <span class="text-emerald-700 font-semibold">{{ $m->dokterTujuan }}</span></td><td>{{ $m->alasan }}</td><td>{{ $m->namaPetugas }}</td></tr>
@empty<tr><td class="p-3 text-slate-500" colspan="5">Belum ada pemindahan.</td></tr>@endforelse</tbody></table></div>
@endsection
