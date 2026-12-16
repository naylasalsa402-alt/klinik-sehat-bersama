@extends('layouts.app')
@section('title','Pemeriksaan — '.$k->nama)
@section('sub','Kunjungan K-'.str_pad($k->idKunjungan,4,'0',STR_PAD_LEFT).' · Status: '.$k->statusKunjungan)
@section('content')
@php $jk = $k->jenisKelamin === 'L' ? 'Laki-laki' : ($k->jenisKelamin === 'P' ? 'Perempuan' : '-'); @endphp
@if($k->statusKunjungan === 'TERDAFTAR')
  <div class="mb-5 rounded-xl bg-amber-50 border border-amber-300 px-4 py-3 flex flex-wrap items-center justify-between gap-3 text-sm text-amber-900">
    <span><b>Pasien belum dipanggil.</b> Panggil pasien terlebih dahulu sebelum memulai pemeriksaan.</span>
    <form method="POST">@csrf<input type="hidden" name="aksi" value="panggil"><input type="hidden" name="stay" value="1">
      <button class="bg-pine hover:bg-pineDark text-white rounded-lg px-4 py-1.5 text-xs font-semibold transition">Panggil Pasien Sekarang</button>
    </form>
  </div>
@endif
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 mb-6 flex flex-wrap items-center justify-between gap-4 text-xs">
  <div class="flex flex-wrap gap-x-6 gap-y-1">
    <div><span class="text-slate-500">NIK:</span> <b class="font-mono text-pine">{{ $k->nomorIdentitas }}</b></div>
    <div><span class="text-slate-500">Jenis Kelamin:</span> <b>{{ $jk }}</b></div>
    <div><span class="text-slate-500">Tgl Lahir:</span> <b>{{ $k->tanggalLahir }}</b></div>
    <div><span class="text-slate-500">No. HP:</span> <b>{{ $k->noTelepon ?? '-' }}</b></div>
    <div><span class="text-slate-500">Alamat:</span> <b>{{ $k->alamat }}</b></div>
  </div>
  <div class="flex flex-wrap gap-1.5">
    @forelse($asuransi as $as)
      <span class="rounded-full bg-mint text-pine px-2.5 py-0.5 font-semibold">{{ $as->namaPerusahaan }} ({{ $as->nomorPolis }})</span>
    @empty
      <span class="rounded-full bg-slate-100 text-slate-600 px-2.5 py-0.5 font-semibold">Pasien Umum / Tunai</span>
    @endforelse
  </div>
</div>
<div class="grid lg:grid-cols-2 gap-6">
  <form method="POST" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">@csrf<input type="hidden" name="aksi" value="hasil">
    <h2 class="text-base font-bold text-pine border-b border-slate-100 pb-2">Hasil Pemeriksaan</h2>
    <div>
      <label class="block text-xs font-semibold text-slate-600 mb-1">Keluhan Pasien</label>
      <textarea name="keluhan" rows="2" placeholder="Keluhan" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm">{{ $k->keluhan }}</textarea>
    </div>
    <div>
      <label class="block text-xs font-semibold text-slate-600 mb-1">Tanda-Tanda Vital (Opsional)</label>
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
        <input name="td" placeholder="TD (120/80)" class="border border-slate-300 rounded-xl px-3 py-1.5 text-xs">
        <input name="suhu" placeholder="Suhu (°C)" class="border border-slate-300 rounded-xl px-3 py-1.5 text-xs">
        <input name="nadi" placeholder="Nadi (/mnt)" class="border border-slate-300 rounded-xl px-3 py-1.5 text-xs">
        <input name="bb" placeholder="BB (kg)" class="border border-slate-300 rounded-xl px-3 py-1.5 text-xs">
      </div>
    </div>
    <div>
      <label class="block text-xs font-semibold text-slate-600 mb-1">Hasil Pemeriksaan Fisik / Medis</label>
      <textarea name="hasilPemeriksaan" rows="3" placeholder="Hasil pemeriksaan" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm">{{ $k->hasilPemeriksaan }}</textarea>
    </div>
    <div>
      <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Tambahan</label>
      <textarea name="catatanTambahan" rows="2" placeholder="Catatan tambahan" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm">{{ $k->catatanTambahan }}</textarea>
    </div>
    <button class="bg-leaf hover:bg-pine text-white rounded-xl px-5 py-2.5 text-sm font-semibold shadow-sm transition">Simpan Hasil Pemeriksaan</button>
  </form>

  <div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
      <h2 class="text-base font-bold text-pine border-b border-slate-100 pb-2 mb-3">Diagnosis</h2>
      @foreach($dx as $d)
      <form method="POST" class="flex flex-wrap gap-2 items-center bg-mint rounded-xl px-3.5 py-2.5 mb-2 text-sm">@csrf
        <input type="hidden" name="aksi" value="ubah"><input type="hidden" name="idDetail" value="{{ $d->idDetailDiagnosis }}">
        <b class="flex-1 text-pine">{{ $d->namaDiagnosis }}</b>
        <select name="idDiagnosis" class="border border-slate-300 bg-white rounded-lg px-2 py-1.5 text-xs">
          @foreach($masterDx as $m)<option value="{{ $m->idDiagnosis }}" @selected($m->idDiagnosis==$d->idDiagnosis)>{{ $m->namaDiagnosis }}</option>@endforeach
        </select>
        <input name="alasan" placeholder="Alasan ubah" class="border border-slate-300 bg-white rounded-lg px-2.5 py-1.5 text-xs w-32">
        <button class="bg-pine hover:bg-pineDark text-white rounded-lg px-3 py-1.5 text-xs font-semibold transition">Ubah</button>
      </form>
      @endforeach

      <form method="POST" class="flex flex-wrap gap-2 mt-4">@csrf<input type="hidden" name="aksi" value="diagnosis">
        <select name="idDiagnosis" class="flex-1 min-w-[160px] border border-slate-300 rounded-xl px-3 py-2 text-sm">@foreach($masterDx as $m)<option value="{{ $m->idDiagnosis }}">{{ $m->namaDiagnosis }}</option>@endforeach</select>
        <input name="namaDiagnosisBaru" placeholder="Atau ketik diagnosis baru..." class="flex-1 min-w-[160px] border border-slate-300 rounded-xl px-3 py-2 text-sm">
        <button class="bg-leaf hover:bg-pine text-white rounded-xl px-4 py-2 text-sm font-semibold transition">Tambah</button>
      </form>

      @if($riwayatDx->count())
      <div class="mt-4 border-t border-slate-200 pt-3 text-xs text-slate-600 space-y-1">
        <div class="font-bold text-slate-700">Riwayat perubahan diagnosis:</div>
        @foreach($riwayatDx as $rw)
          <div class="bg-slate-50 rounded-lg px-3 py-1.5">{{ $rw->waktuPerubahan }}: {{ $rw->diagnosisLama }} → <b>{{ $rw->diagnosisBaru }}</b> @if($rw->alasan)({{ $rw->alasan }})@endif</div>
        @endforeach
      </div>
      @endif
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
      <h2 class="text-base font-bold text-pine border-b border-slate-100 pb-2 mb-3">Tindakan</h2>
      @foreach($tk as $t)
        <div class="flex justify-between items-center bg-mint rounded-xl px-3.5 py-2.5 mb-2 text-sm">
          <span class="font-medium text-pine">{{ $t->namaTindakan }} × {{ $t->jumlah }}</span>
          <div class="flex items-center gap-3">
            <span class="font-bold text-pine">Rp {{ number_format($t->biayaSaatDilakukan*$t->jumlah,0,',','.') }}</span>
            @if($k->statusKunjungan !== 'SELESAI')
              <form method="POST" class="inline">@csrf<input type="hidden" name="aksi" value="hapus_tindakan"><input type="hidden" name="idDetailTindakan" value="{{ $t->idDetailTindakan }}">
                <button class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
              </form>
            @endif
          </div>
        </div>
      @endforeach
      <form method="POST" class="space-y-2 mt-4">@csrf<input type="hidden" name="aksi" value="tindakan">
        <div id="tindakan-list" class="space-y-2">
          <div class="flex flex-wrap gap-2 tindakan-row">
            <select name="tindakan_items[0][idTindakan]" class="flex-1 min-w-[200px] border border-slate-300 rounded-xl px-3 py-2 text-sm">
              @foreach($masterTk as $m)<option value="{{ $m->idTindakan }}">{{ $m->namaTindakan }} (Rp {{ number_format($m->biayaStandar,0,',','.') }})</option>@endforeach
            </select>
            <input name="tindakan_items[0][jumlah]" type="number" min="1" value="1" class="w-20 border border-slate-300 rounded-xl px-3 py-2 text-sm">
          </div>
        </div>
        <div class="flex gap-2">
          <button type="button" onclick="tambahBarisTindakan()" class="border border-pine text-pine hover:bg-mint rounded-xl px-3.5 py-2 text-xs font-semibold transition">+ Tambah Baris</button>
          <button class="bg-leaf hover:bg-pine text-white rounded-xl px-4 py-2 text-sm font-semibold transition">Simpan Tindakan</button>
        </div>
      </form>
      <script>
        let tkIdx = 1;
        function tambahBarisTindakan() {
          const wrap = document.getElementById('tindakan-list');
          const row = wrap.querySelector('.tindakan-row').cloneNode(true);
          row.querySelector('select').name = `tindakan_items[${tkIdx}][idTindakan]`;
          const inp = row.querySelector('input');
          inp.name = `tindakan_items[${tkIdx}][jumlah]`;
          inp.value = 1;
          wrap.appendChild(row);
          tkIdx++;
        }
      </script>
      <form method="POST" class="flex flex-wrap gap-2 mt-4 pt-4 border-t border-slate-100">@csrf<input type="hidden" name="aksi" value="tindakan_baru">
        <input name="namaTindakanBaru" required placeholder="Atau ketik tindakan baru..." class="flex-1 min-w-[160px] border border-slate-300 rounded-xl px-3 py-2 text-sm">
        <input name="biayaBaru" type="number" min="0" required placeholder="Biaya (Rp)" class="w-32 border border-slate-300 rounded-xl px-3 py-2 text-sm">
        <input name="jumlahBaru" type="number" min="1" value="1" required class="w-20 border border-slate-300 rounded-xl px-3 py-2 text-sm">
        <button class="bg-pine hover:bg-pineDark text-white rounded-xl px-4 py-2 text-sm font-semibold transition">Tambah Baru</button>
      </form>
    </div>

    @if($resepItems->count())
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
      <div class="flex items-center justify-between border-b border-slate-100 pb-2 mb-3">
        <h2 class="text-base font-bold text-pine">Resep Obat Kunjungan Ini</h2>
        <a href="/dokter/resep/{{ $k->idKunjungan }}" class="text-xs font-bold text-leaf hover:underline">Kelola Resep →</a>
      </div>
      <div class="space-y-1.5 text-xs">
        @foreach($resepItems as $ri)
          <div class="flex items-center justify-between bg-slate-50 rounded-lg px-3 py-2">
            <span><b>{{ $ri->namaObat }}</b> × {{ $ri->jumlah }} ({{ $ri->aturanPenggunaan }})</span>
            <span class="rounded-full bg-mint text-pine px-2 py-0.5 font-bold">{{ $ri->statusPenebusan }}</span>
          </div>
        @endforeach
      </div>
    </div>
    @endif
  </div>
</div>

<div class="mt-6 flex flex-wrap gap-3">
  @if(in_array($k->statusKunjungan, ['TERDAFTAR', 'DIPANGGIL']))
    <form method="POST">@csrf<input type="hidden" name="aksi" value="selesai">
      <button class="bg-pine hover:bg-pineDark text-white rounded-xl px-6 py-2.5 text-sm font-semibold shadow-sm transition">Selesaikan Pemeriksaan</button>
    </form>
  @endif
  <a href="/dokter/resep/{{ $k->idKunjungan }}" class="border border-pine text-pine hover:bg-mint rounded-xl px-5 py-2.5 text-sm font-semibold bg-white transition">Buat / Lihat Resep</a>
  <a href="/dokter/rekam-medis/{{ $k->idPasien }}" class="border border-leaf text-leaf hover:bg-mint rounded-xl px-5 py-2.5 text-sm font-semibold bg-white transition">Rekam Medis Pasien</a>
  <a href="/dokter" class="border border-slate-300 text-slate-700 hover:bg-slate-100 rounded-xl px-5 py-2.5 text-sm font-semibold bg-white transition">Kembali</a>
</div>
@endsection
