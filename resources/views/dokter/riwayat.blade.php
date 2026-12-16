@extends('layouts.app')
@section('title', 'Riwayat & Rekam Medis Pasien')
@section('sub', 'Daftar seluruh pasien yang pernah Anda tangani beserta akses rekam medisnya')
@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
  <table class="w-full text-sm">
    <thead class="bg-mint text-left text-xs uppercase tracking-wider text-pine">
      <tr><th class="px-5 py-3.5">NIK</th><th class="px-4 py-3.5">Nama Pasien</th><th class="px-4 py-3.5">Jenis Kelamin</th><th class="px-4 py-3.5">Tgl Lahir</th><th class="px-4 py-3.5">Terakhir Periksa</th><th class="px-4 py-3.5">Total Kunjungan</th><th class="px-5 py-3.5 text-right">Aksi</th></tr>
    </thead>
    <tbody>
    @forelse($pasien as $p)
      <tr class="border-t border-slate-100 hover:bg-slate-50">
        <td class="px-5 py-3.5 font-mono text-xs">{{ $p->nomorIdentitas }}</td>
        <td class="px-4 py-3.5 font-semibold text-pine">{{ $p->nama }}</td>
        <td class="px-4 py-3.5 text-xs">
          @if($p->jenisKelamin === 'L')<span class="rounded-full bg-sky-100 text-sky-800 px-2 py-0.5 font-semibold">Laki-laki</span>
          @elseif($p->jenisKelamin === 'P')<span class="rounded-full bg-pink-100 text-pink-800 px-2 py-0.5 font-semibold">Perempuan</span>
          @else - @endif
        </td>
        <td class="px-4 py-3.5 text-slate-600">{{ $p->tanggalLahir }}</td>
        <td class="px-4 py-3.5 text-slate-600">{{ $p->terakhir_periksa }}</td>
        <td class="px-4 py-3.5 font-bold">{{ $p->total_kunjungan }}x</td>
        <td class="px-5 py-3.5 text-right">
          <a href="/dokter/rekam-medis/{{ $p->idPasien }}" class="bg-pine hover:bg-pineDark text-white rounded-lg px-4 py-1.5 text-xs font-semibold transition">Buka Rekam Medis</a>
        </td>
      </tr>
    @empty
      <tr><td class="px-5 py-6 text-center text-slate-500" colspan="7">Belum ada pasien yang ditangani.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
@endsection
