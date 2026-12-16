<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Laporan Klinik</title></head>
<body>
<h3>LAPORAN KLINIK SEHAT BERSAMA</h3>
<p>Tanggal Export: {{ now()->format('Y-m-d H:i') }}</p>

<h4>1. Laporan Medis Detail, Kunjungan &amp; Tagihan</h4>
<table border="1" cellpadding="5" cellspacing="0">
  <thead>
    <tr>
      <th>No. Kunjungan</th><th>Tanggal</th><th>Pasien</th><th>Jenis Kelamin</th><th>Dokter</th><th>Status</th>
      <th>Keluhan</th><th>Hasil Pemeriksaan</th><th>Diagnosis</th><th>Tindakan</th><th>Obat Resep</th>
      <th>Total Tagihan</th><th>Asuransi</th><th>Pasien</th><th>Status Tagihan</th><th>Metode Pelunasan</th>
    </tr>
  </thead>
  <tbody>
    @foreach($detailKunjungan as $dk)
      <tr>
        <td>K-{{ str_pad($dk->idKunjungan, 4, '0', STR_PAD_LEFT) }}</td>
        <td>{{ $dk->tanggal }}</td>
        <td>{{ $dk->namaPasien }}</td>
        <td>{{ $dk->jenisKelamin === 'L' ? 'Laki-laki' : ($dk->jenisKelamin === 'P' ? 'Perempuan' : '-') }}</td>
        <td>{{ $dk->namaDokter }}</td>
        <td>{{ $dk->statusKunjungan }}</td>
        <td>{{ $dk->keluhan ?? '-' }}</td>
        <td>{{ $dk->hasilPemeriksaan ?? '-' }}</td>
        <td>{{ $dk->diagnosis_list ?: '-' }}</td>
        <td>{{ $dk->tindakan_list ?: '-' }}</td>
        <td>{{ $dk->obat_list ?: '-' }}</td>
        <td>{{ $dk->totalBiaya ?? 0 }}</td>
        <td>{{ $dk->ditanggungAsuransi ?? 0 }}</td>
        <td>{{ $dk->ditanggungPasien ?? 0 }}</td>
        <td>{{ $dk->statusTagihan ?? '-' }}</td>
        <td>{{ $dk->metodeLunas }}</td>
      </tr>
    @endforeach
  </tbody>
</table>

<br>
<h4>2. Laporan Penghasilan Harian</h4>
<table border="1" cellpadding="5" cellspacing="0">
  <thead><tr><th>Tanggal</th><th>Transaksi</th><th>Tunai</th><th>Asuransi</th><th>Total</th></tr></thead>
  <tbody>
    @foreach($penghasilanHarian as $ph)
      <tr><td>{{ $ph->tanggal }}</td><td>{{ $ph->transaksi }}</td><td>{{ $ph->tunai }}</td><td>{{ $ph->asuransi }}</td><td>{{ $ph->total }}</td></tr>
    @endforeach
  </tbody>
</table>

<br>
<h4>3. Rekap Pasien per Dokter</h4>
<table border="1" cellpadding="5" cellspacing="0">
  <thead><tr><th>Dokter</th><th>Spesialisasi</th><th>Hari Ini</th><th>Selesai</th><th>Batal</th><th>Total Ditangani</th></tr></thead>
  <tbody>
    @foreach($rekapDokter as $d)
      <tr><td>{{ $d->namaDokter }}</td><td>{{ $d->spesialisasi }}</td><td>{{ $d->hari_ini }}</td><td>{{ $d->selesai }}</td><td>{{ $d->batal }}</td><td>{{ $d->total_pasien }}</td></tr>
    @endforeach
  </tbody>
</table>
</body>
</html>
