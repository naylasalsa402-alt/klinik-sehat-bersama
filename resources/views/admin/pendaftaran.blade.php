@extends('layouts.app')
@section('title','Pendaftaran Kunjungan')
@section('sub','Cari pasien lama, daftarkan pasien baru, lalu pilih dokter dan jadwal praktik')
@section('content')
<div class="grid lg:grid-cols-3 gap-6">
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
    <h2 class="font-bold text-pine mb-3">1. Cari Pasien Lama</h2>
    <form class="flex gap-2">
      <input name="nik" value="{{ $nik }}" required class="flex-1 border border-slate-300 rounded-xl px-3 py-2 text-sm" placeholder="Nomor identitas (NIK)">
      <button class="bg-pine hover:bg-pineDark text-white rounded-xl px-4 py-2 text-sm font-semibold transition">Cari</button>
    </form>

    @if($pasien)
      @php $jk = $pasien->jenisKelamin === 'L' ? 'Laki-laki' : ($pasien->jenisKelamin === 'P' ? 'Perempuan' : '-'); @endphp
      <div class="mt-4 rounded-xl bg-mint p-3.5 text-sm">
        <b class="text-pine">Pasien ditemukan</b><br>
        {{ $pasien->nama }} ({{ $jk }}) · {{ $pasien->nomorIdentitas }}<br>
        Lahir {{ $pasien->tanggalLahir }} · {{ $pasien->alamat }}
        <div class="mt-2 flex items-center justify-between">
          <span class="font-medium text-slate-700">Riwayat kunjungan ({{ $riwayat->count() }}):</span>
          <a href="/admin/rekam-medis/{{ $pasien->idPasien }}" class="text-xs font-bold text-leaf hover:underline">Rekam Medis →</a>
        </div>
        @if($riwayat->count())
          <ul class="mt-1 space-y-1 text-xs text-slate-600">
            @foreach($riwayat->take(4) as $rw)
              <li>K-{{ str_pad($rw->idKunjungan,4,'0',STR_PAD_LEFT) }} · {{ $rw->tanggal }} · {{ $rw->namaDokter }} · <b>{{ $rw->statusKunjungan }}</b></li>
            @endforeach
          </ul>
        @else
          <div class="text-xs text-slate-500">Belum ada riwayat kunjungan.</div>
        @endif
      </div>

      <div class="mt-4 border-t border-slate-100 pt-3">
        <div class="text-xs font-bold text-slate-700 mb-2">Kepesertaan Asuransi</div>
        @forelse($kepesertaan as $kp)
          <div class="flex items-center justify-between gap-2 text-xs bg-sand rounded-lg px-2.5 py-1.5 mb-1">
            <span>{{ $kp->namaPerusahaan }} ({{ $kp->jenisAsuransi }}) — Polis: <b>{{ $kp->nomorPolis }}</b></span>
            <form method="POST" action="/admin/kepesertaan/{{ $kp->idKepesertaan }}/toggle">@csrf
              <button class="rounded-full px-2 py-0.5 font-bold {{ $kp->statusKepesertaan === 'AKTIF' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">{{ $kp->statusKepesertaan }}</button>
            </form>
          </div>
        @empty
          <div class="text-xs text-slate-500 mb-2">Belum ada kepesertaan asuransi.</div>
        @endforelse
        <form method="POST" action="/admin/kepesertaan" class="flex flex-wrap gap-2 mt-2">@csrf
          <input type="hidden" name="idPasien" value="{{ $pasien->idPasien }}">
          <select name="idAsuransi" class="border border-slate-300 rounded-lg px-2 py-1.5 text-xs flex-1">
            @foreach($asuransi as $a)<option value="{{ $a->idAsuransi }}">{{ $a->namaPerusahaan }} ({{ $a->jenisAsuransi }})</option>@endforeach
          </select>
          <input name="nomorPolis" required placeholder="No. Polis" class="border border-slate-300 rounded-lg px-2 py-1.5 text-xs w-24">
          <button class="bg-leaf hover:bg-pine text-white rounded-lg px-3 py-1.5 text-xs font-semibold transition">Tambah</button>
        </form>
      </div>
    @elseif($nik)
      <div class="mt-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-medium p-3">NIK <b>{{ $nik }}</b> belum terdaftar. Silakan lengkapi data di kotak <b>Input Pasien Baru</b>.</div>
    @else
      <p class="mt-3 text-xs text-slate-500">Cari berdasarkan NIK atau klik <b>Pilih</b> pada daftar pasien di bawah.</p>
    @endif
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
    <h2 class="font-bold text-pine mb-3">2. Input Pasien Baru</h2>
    <form method="POST" action="/admin/pasien" class="space-y-2.5 text-sm">@csrf
      <input name="nomorIdentitas" value="{{ !$pasien && $nik ? $nik : old('nomorIdentitas') }}" required placeholder="Nomor identitas (NIK)" class="w-full border border-slate-300 rounded-xl px-3 py-2">
      <input name="nama" value="{{ old('nama') }}" required placeholder="Nama lengkap pasien" class="w-full border border-slate-300 rounded-xl px-3 py-2">
      <select name="jenisKelamin" required class="w-full border border-slate-300 rounded-xl px-3 py-2 bg-white">
        <option value="">-- Pilih Jenis Kelamin --</option>
        <option value="L" @selected(old('jenisKelamin') === 'L')>Laki-laki</option>
        <option value="P" @selected(old('jenisKelamin') === 'P')>Perempuan</option>
      </select>
      <input name="tanggalLahir" value="{{ old('tanggalLahir') }}" type="date" required class="w-full border border-slate-300 rounded-xl px-3 py-2">
      <input name="alamat" value="{{ old('alamat') }}" required placeholder="Alamat" class="w-full border border-slate-300 rounded-xl px-3 py-2">
      <input name="noTelepon" value="{{ old('noTelepon') }}" placeholder="No. telepon (opsional)" class="w-full border border-slate-300 rounded-xl px-3 py-2">
      <button class="w-full bg-leaf hover:bg-pine text-white rounded-xl py-2.5 font-semibold shadow-sm transition">Simpan Pasien Baru</button>
    </form>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
    <h2 class="font-bold text-pine mb-3">3. Pilih Dokter dan Jadwal</h2>
    @if($pasien)
      <div class="mb-3 rounded-xl bg-slate-50 border border-slate-200 px-3 py-2 text-xs">
        Pasien dipilih: <b class="text-pine">{{ $pasien->nama }}</b>
      </div>
      <form method="POST" action="/admin/kunjungan" class="text-sm">@csrf
        <input type="hidden" name="idPasien" value="{{ $pasien->idPasien }}">
        <select name="idJadwal" required class="w-full border border-slate-300 rounded-xl px-3 py-2 mb-3 bg-white">
          @foreach($jadwal as $j)<option value="{{ $j->idJadwal }}">{{ $j->namaDokter }} ({{ $j->spesialisasi }}) — {{ $j->tanggal }} {{ substr($j->jamMulai,0,5) }}–{{ substr($j->jamSelesai,0,5) }}</option>@endforeach
        </select>
        <textarea name="keluhan" rows="4" placeholder="Keluhan awal (opsional)" class="w-full border border-slate-300 rounded-xl px-3 py-2"></textarea>
        <button class="mt-3 w-full bg-pine hover:bg-pineDark text-white rounded-xl py-2.5 font-semibold shadow-sm transition">Simpan Kunjungan</button>
      </form>
    @else
      <p class="text-sm text-slate-500">Cari pasien lama, pilih dari tabel di bawah, atau simpan pasien baru terlebih dahulu untuk mendaftarkan kunjungan.</p>
    @endif
  </div>
</div>

<div class="mt-6 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
  <div class="bg-mint px-5 py-3 font-bold text-pine text-sm">Pasien yang Sudah Pernah Terdaftar (Klik Pilih untuk Daftar Cepat)</div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-slate-50 text-left text-xs uppercase text-slate-600">
        <tr><th class="px-4 py-2.5">NIK / No. Identitas</th><th class="px-4 py-2.5">Nama Pasien</th><th class="px-4 py-2.5">Jenis Kelamin</th><th class="px-4 py-2.5">No. Telepon</th><th class="px-4 py-2.5">Kunjungan</th><th class="px-4 py-2.5 text-right">Aksi</th></tr>
      </thead>
      <tbody>
        @forelse($daftarPasien as $dp)
          <tr class="border-t border-slate-100 hover:bg-slate-50 {{ $pasien && $pasien->idPasien == $dp->idPasien ? 'bg-emerald-50/70' : '' }}">
            <td class="px-4 py-2.5 font-mono text-xs font-semibold text-pine">{{ $dp->nomorIdentitas }}</td>
            <td class="px-4 py-2.5 font-semibold">{{ $dp->nama }}</td>
            <td class="px-4 py-2.5 text-xs">
              @if($dp->jenisKelamin === 'L')<span class="rounded-full bg-sky-100 text-sky-800 px-2 py-0.5 font-semibold">Laki-laki</span>
              @elseif($dp->jenisKelamin === 'P')<span class="rounded-full bg-pink-100 text-pink-800 px-2 py-0.5 font-semibold">Perempuan</span>
              @else - @endif
            </td>
            <td class="px-4 py-2.5 text-slate-600">{{ $dp->noTelepon ?? '-' }}</td>
            <td class="px-4 py-2.5"><span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold">{{ $dp->total_kunjungan }}x</span></td>
            <td class="px-4 py-2.5 text-right">
              <a href="/admin/pendaftaran?nik={{ $dp->nomorIdentitas }}" class="inline-block bg-pine hover:bg-pineDark text-white rounded-lg px-3.5 py-1.5 text-xs font-semibold transition">Pilih</a>
            </td>
          </tr>
        @empty
          <tr><td class="px-4 py-4 text-center text-slate-500" colspan="6">Belum ada data pasien.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
