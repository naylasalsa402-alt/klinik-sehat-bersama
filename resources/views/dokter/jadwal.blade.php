@extends('layouts.app')
@section('title', 'Jadwal Praktik Saya')
@section('sub', 'Daftar jadwal praktik dan status kehadiran Anda di klinik')
@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
  <table class="w-full text-sm">
    <thead class="bg-mint text-left text-xs uppercase tracking-wider text-pine">
      <tr><th class="px-5 py-3.5">Tanggal</th><th class="px-4 py-3.5">Jam Praktik</th><th class="px-4 py-3.5">Status Kehadiran</th><th class="px-5 py-3.5 text-right">Jumlah Pasien Terdaftar</th></tr>
    </thead>
    <tbody>
    @forelse($jadwal as $j)
      <tr class="border-t border-slate-100 hover:bg-slate-50">
        <td class="px-5 py-3.5 font-semibold text-pine">
          {{ $j->tanggal }}
          @if($j->tanggal == now()->toDateString()) <span class="ml-1 rounded-full bg-emerald-100 text-emerald-800 px-2 py-0.5 text-[10px] font-bold">Hari Ini</span> @endif
        </td>
        <td class="px-4 py-3.5">{{ substr($j->jamMulai, 0, 5) }} – {{ substr($j->jamSelesai, 0, 5) }}</td>
        <td class="px-4 py-3.5">
          <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ ($j->statusKehadiran ?? 'HADIR') === 'HADIR' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
            {{ $j->statusKehadiran ?? 'HADIR' }}
          </span>
        </td>
        <td class="px-5 py-3.5 text-right font-bold text-pine">{{ $j->jumlahPasien }} pasien</td>
      </tr>
    @empty
      <tr><td class="px-5 py-6 text-center text-slate-500" colspan="4">Belum ada jadwal praktik.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
@endsection
