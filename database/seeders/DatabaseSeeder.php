<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $hari = now()->toDateString();
        $besok = now()->addDay()->toDateString();
        $ins = fn ($t, $rows) => DB::table($t)->insert(array_map(fn ($r) => $r + ['created_at' => $now, 'updated_at' => $now], $rows));

        $ins('petugas', [
            ['namaPetugas' => 'Rina Marlina', 'peran' => 'ADMIN'],
            ['namaPetugas' => 'Doni Saputra', 'peran' => 'KASIR'],
        ]);
        $ins('dokter', [
            ['namaDokter' => 'dr. Andi Pratama', 'spesialisasi' => 'Umum', 'noTelepon' => '081200000011'],
            ['namaDokter' => 'dr. Sari Wulandari', 'spesialisasi' => 'Umum', 'noTelepon' => '081200000012'],
            ['namaDokter' => 'drg. Budi Santoso', 'spesialisasi' => 'Gigi', 'noTelepon' => '081200000013'],
            ['namaDokter' => 'dr. Maya Putri, Sp.A', 'spesialisasi' => 'Anak', 'noTelepon' => '081200000014'],
        ]);
        $ins('pasien', [
            ['nomorIdentitas' => '3573010101900001', 'nama' => 'Budi Hartono', 'jenisKelamin' => 'L', 'tanggalLahir' => '1990-01-01', 'alamat' => 'Jl. Soekarno Hatta 10, Malang', 'noTelepon' => '081200000001'],
            ['nomorIdentitas' => '3573010202950002', 'nama' => 'Siti Aminah', 'jenisKelamin' => 'P', 'tanggalLahir' => '1995-02-02', 'alamat' => 'Jl. Ijen 5, Malang', 'noTelepon' => '081200000002'],
            ['nomorIdentitas' => '3573010303000003', 'nama' => 'Rudi Setiawan', 'jenisKelamin' => 'L', 'tanggalLahir' => '2000-03-03', 'alamat' => 'Jl. Veteran 21, Malang', 'noTelepon' => '081200000003'],
            ['nomorIdentitas' => '3573010404850004', 'nama' => 'Dewi Lestari', 'jenisKelamin' => 'P', 'tanggalLahir' => '1985-04-04', 'alamat' => 'Jl. Dieng 8, Malang', 'noTelepon' => '081200000004'],
        ]);
        $ins('jadwal_praktik', [
            ['idDokter' => 1, 'tanggal' => $hari, 'jamMulai' => '08:00', 'jamSelesai' => '12:00'],
            ['idDokter' => 2, 'tanggal' => $hari, 'jamMulai' => '08:00', 'jamSelesai' => '12:00'],
            ['idDokter' => 3, 'tanggal' => $hari, 'jamMulai' => '13:00', 'jamSelesai' => '16:00'],
            ['idDokter' => 4, 'tanggal' => $hari, 'jamMulai' => '09:00', 'jamSelesai' => '12:00'],
            ['idDokter' => 1, 'tanggal' => $besok, 'jamMulai' => '08:00', 'jamSelesai' => '12:00'],
        ]);
        // Kondisi 1: jadwal 1 (dr. Andi) tidak hadir
        $ins('kehadiran_dokter', [
            ['idJadwal' => 1, 'status' => 'TIDAK_HADIR', 'waktuPembaruan' => $now, 'idPetugas' => 1],
            ['idJadwal' => 2, 'status' => 'HADIR', 'waktuPembaruan' => $now, 'idPetugas' => 1],
            ['idJadwal' => 3, 'status' => 'HADIR', 'waktuPembaruan' => $now, 'idPetugas' => 1],
            ['idJadwal' => 4, 'status' => 'HADIR', 'waktuPembaruan' => $now, 'idPetugas' => 1],
            ['idJadwal' => 5, 'status' => 'HADIR', 'waktuPembaruan' => null, 'idPetugas' => null],
        ]);
        $ins('diagnosis', [
            ['namaDiagnosis' => 'ISPA', 'deskripsi' => 'Infeksi saluran pernapasan akut'],
            ['namaDiagnosis' => 'Demam', 'deskripsi' => null],
            ['namaDiagnosis' => 'Migrain', 'deskripsi' => null],
            ['namaDiagnosis' => 'Gastritis', 'deskripsi' => null],
            ['namaDiagnosis' => 'Sakit kepala', 'deskripsi' => null],
            ['namaDiagnosis' => 'Karies Gigi (Gigi Berlubang)', 'deskripsi' => 'Kerusakan jaringan keras gigi'],
        ]);
        $ins('tindakan', [
            ['namaTindakan' => 'Cek Tekanan Darah', 'biayaStandar' => 15000],
            ['namaTindakan' => 'Suntik / Injeksi', 'biayaStandar' => 35000],
            ['namaTindakan' => 'Jahit Luka', 'biayaStandar' => 150000],
            ['namaTindakan' => 'Cabut Gigi', 'biayaStandar' => 200000],
            ['namaTindakan' => 'Tes Laboratorium Darah', 'biayaStandar' => 80000],
            ['namaTindakan' => 'Nebulizer', 'biayaStandar' => 60000],
        ]);
        $ins('obat', [
            ['namaObat' => 'Paracetamol 500 mg', 'satuan' => 'tablet', 'hargaSatuan' => 3000],
            ['namaObat' => 'Amoxicillin 500 mg', 'satuan' => 'kapsul', 'hargaSatuan' => 8000],
            ['namaObat' => 'Ibuprofen 400 mg', 'satuan' => 'tablet', 'hargaSatuan' => 5000],
            ['namaObat' => 'Vitamin C 500 mg', 'satuan' => 'tablet', 'hargaSatuan' => 2000],
            ['namaObat' => 'Antasida Doen', 'satuan' => 'tablet', 'hargaSatuan' => 4000],
        ]);
        // Kondisi 2: Vitamin C (obat 4) stok habis
        $ins('stok_obat', [
            ['idObat' => 1, 'jumlahStok' => 190, 'tanggalPembaruan' => $now],
            ['idObat' => 2, 'jumlahStok' => 100, 'tanggalPembaruan' => $now],
            ['idObat' => 3, 'jumlahStok' => 3, 'tanggalPembaruan' => $now],
            ['idObat' => 4, 'jumlahStok' => 0, 'tanggalPembaruan' => $now],
            ['idObat' => 5, 'jumlahStok' => 50, 'tanggalPembaruan' => $now],
        ]);
        $ins('asuransi', [
            ['namaPerusahaan' => 'BPJS Kesehatan', 'jenisAsuransi' => 'Pemerintah'],
            ['namaPerusahaan' => 'Asuransi Sehat Sentosa', 'jenisAsuransi' => 'Swasta'],
        ]);
        // Kondisi 3: pasien 2 (Siti Aminah) punya dua asuransi
        $ins('kepesertaan_asuransi', [
            ['idPasien' => 2, 'idAsuransi' => 2, 'nomorPolis' => 'SS-7788', 'statusKepesertaan' => 'AKTIF'],
            ['idPasien' => 2, 'idAsuransi' => 1, 'nomorPolis' => 'BPJS-0002', 'statusKepesertaan' => 'AKTIF'],
            ['idPasien' => 1, 'idAsuransi' => 1, 'nomorPolis' => 'BPJS-0001', 'statusKepesertaan' => 'AKTIF'],
        ]);
        $ins('kunjungan', [
            ['idPasien' => 2, 'idJadwal' => 2, 'tanggalDaftar' => $now, 'statusKunjungan' => 'SELESAI', 'keluhan' => 'Demam dan batuk', 'hasilPemeriksaan' => 'Suhu 38,5 C', 'catatanTambahan' => 'Banyak minum', 'alasanPembatalan' => null],
            ['idPasien' => 4, 'idJadwal' => 2, 'tanggalDaftar' => $now, 'statusKunjungan' => 'SELESAI', 'keluhan' => 'Pusing', 'hasilPemeriksaan' => 'TD 120/80', 'catatanTambahan' => null, 'alasanPembatalan' => null],
            ['idPasien' => 1, 'idJadwal' => 3, 'tanggalDaftar' => $now, 'statusKunjungan' => 'TERDAFTAR', 'keluhan' => 'Sakit gigi', 'hasilPemeriksaan' => null, 'catatanTambahan' => null, 'alasanPembatalan' => null],
            // Kondisi 5: dibatalkan
            ['idPasien' => 3, 'idJadwal' => 4, 'tanggalDaftar' => $now, 'statusKunjungan' => 'DIBATALKAN', 'keluhan' => 'Kontrol', 'hasilPemeriksaan' => null, 'catatanTambahan' => null, 'alasanPembatalan' => 'Pasien berhalangan hadir'],
        ]);
        // Kondisi 1: kunjungan 1 dipindahkan dari jadwal 1 ke jadwal 2
        $ins('pemindahan_kunjungan', [
            ['idKunjungan' => 1, 'idJadwalAsal' => 1, 'idJadwalTujuan' => 2, 'waktuPemindahan' => $now, 'alasan' => 'Dokter tidak hadir', 'idPetugas' => 1],
        ]);
        $ins('detail_diagnosis', [
            ['idKunjungan' => 1, 'idDiagnosis' => 1, 'tanggalDicatat' => $now, 'statusDiagnosis' => 'AKTIF'],
            ['idKunjungan' => 1, 'idDiagnosis' => 2, 'tanggalDicatat' => $now, 'statusDiagnosis' => 'AKTIF'],
            ['idKunjungan' => 2, 'idDiagnosis' => 3, 'tanggalDicatat' => $now, 'statusDiagnosis' => 'DIUBAH'],
        ]);
        // Kondisi 6: diagnosis kunjungan 2 diubah setelah tagihan dibuat
        $ins('riwayat_diagnosis', [
            ['idDetailDiagnosis' => 3, 'diagnosisLama' => 'Sakit kepala', 'diagnosisBaru' => 'Migrain', 'waktuPerubahan' => $now, 'alasan' => 'Hasil pemeriksaan lanjutan'],
        ]);
        $ins('detail_tindakan', [
            ['idKunjungan' => 1, 'idTindakan' => 1, 'jumlah' => 1, 'biayaSaatDilakukan' => 15000],
            ['idKunjungan' => 1, 'idTindakan' => 6, 'jumlah' => 1, 'biayaSaatDilakukan' => 60000],
        ]);
        // Kondisi 7: resep 2 belum ditebus (obat stok habis). Resep 1 sebagian ditebus.
        $ins('resep', [
            ['idKunjungan' => 1, 'tanggalResep' => $now, 'statusResep' => 'SEBAGIAN'],
            ['idKunjungan' => 2, 'tanggalResep' => $now, 'statusResep' => 'BELUM_DITEBUS'],
        ]);
        $ins('detail_resep', [
            ['idResep' => 1, 'idObat' => 1, 'jumlah' => 10, 'aturanPenggunaan' => '3 x 1 sesudah makan', 'hargaSaatDiresepkan' => 3000, 'statusPenebusan' => 'DITEBUS'],
            ['idResep' => 1, 'idObat' => 4, 'jumlah' => 5, 'aturanPenggunaan' => '1 x 1', 'hargaSaatDiresepkan' => 2000, 'statusPenebusan' => 'BELUM_DITEBUS'],
            ['idResep' => 2, 'idObat' => 4, 'jumlah' => 3, 'aturanPenggunaan' => '1 x 1', 'hargaSaatDiresepkan' => 2000, 'statusPenebusan' => 'BELUM_DITEBUS'],
        ]);

        // Tagihan 1: Siti Aminah, dua asuransi, klaim sebagian, sisa dibayar tunai
        $ins('tagihan', [
            ['idKunjungan' => 1, 'totalBiaya' => 180000, 'ditanggungAsuransi' => 144000, 'ditanggungPasien' => 36000, 'statusTagihan' => 'DITUTUP'],
            ['idKunjungan' => 2, 'totalBiaya' => 75000, 'ditanggungAsuransi' => 0, 'ditanggungPasien' => 75000, 'statusTagihan' => 'BELUM_LUNAS'],
        ]);
        $ins('detail_tagihan', [
            ['idTagihan' => 1, 'jenisBiaya' => 'PENDAFTARAN', 'referensiBiaya' => null, 'deskripsi' => 'Biaya pendaftaran', 'jumlah' => 1, 'subtotal' => 25000],
            ['idTagihan' => 1, 'jenisBiaya' => 'PEMERIKSAAN', 'referensiBiaya' => null, 'deskripsi' => 'Pemeriksaan dokter umum', 'jumlah' => 1, 'subtotal' => 50000],
            ['idTagihan' => 1, 'jenisBiaya' => 'TINDAKAN', 'referensiBiaya' => 1, 'deskripsi' => 'Cek Tekanan Darah', 'jumlah' => 1, 'subtotal' => 15000],
            ['idTagihan' => 1, 'jenisBiaya' => 'TINDAKAN', 'referensiBiaya' => 6, 'deskripsi' => 'Nebulizer', 'jumlah' => 1, 'subtotal' => 60000],
            ['idTagihan' => 1, 'jenisBiaya' => 'OBAT', 'referensiBiaya' => 1, 'deskripsi' => 'Paracetamol 500 mg x10', 'jumlah' => 10, 'subtotal' => 30000],
            ['idTagihan' => 2, 'jenisBiaya' => 'PENDAFTARAN', 'referensiBiaya' => null, 'deskripsi' => 'Biaya pendaftaran', 'jumlah' => 1, 'subtotal' => 25000],
            ['idTagihan' => 2, 'jenisBiaya' => 'PEMERIKSAAN', 'referensiBiaya' => null, 'deskripsi' => 'Pemeriksaan dokter umum', 'jumlah' => 1, 'subtotal' => 50000],
        ]);
        $ins('klaim_asuransi', [
            ['idTagihan' => 1, 'idKepesertaan' => 1, 'nominalDiajukan' => 180000, 'nominalDisetujui' => 84000, 'statusKlaim' => 'SEBAGIAN', 'tanggalPengajuan' => $now, 'tanggalKeputusan' => $now],
            ['idTagihan' => 1, 'idKepesertaan' => 2, 'nominalDiajukan' => 96000, 'nominalDisetujui' => 60000, 'statusKlaim' => 'SEBAGIAN', 'tanggalPengajuan' => $now, 'tanggalKeputusan' => $now],
        ]);
        // Kondisi 4: klaim hanya menanggung sebagian komponen (per detail tagihan)
        $ins('detail_klaim', [
            ['idKlaim' => 1, 'idDetailTagihan' => 1, 'nominalDiajukan' => 25000, 'nominalDisetujui' => 17500, 'statusKlaim' => 'DISETUJUI'],
            ['idKlaim' => 1, 'idDetailTagihan' => 2, 'nominalDiajukan' => 50000, 'nominalDisetujui' => 35000, 'statusKlaim' => 'DISETUJUI'],
            ['idKlaim' => 1, 'idDetailTagihan' => 3, 'nominalDiajukan' => 15000, 'nominalDisetujui' => 10500, 'statusKlaim' => 'DISETUJUI'],
            ['idKlaim' => 1, 'idDetailTagihan' => 4, 'nominalDiajukan' => 60000, 'nominalDisetujui' => 0, 'statusKlaim' => 'DITOLAK'],
            ['idKlaim' => 1, 'idDetailTagihan' => 5, 'nominalDiajukan' => 30000, 'nominalDisetujui' => 21000, 'statusKlaim' => 'DISETUJUI'],
            ['idKlaim' => 2, 'idDetailTagihan' => 4, 'nominalDiajukan' => 60000, 'nominalDisetujui' => 60000, 'statusKlaim' => 'DISETUJUI'],
            ['idKlaim' => 2, 'idDetailTagihan' => 1, 'nominalDiajukan' => 7500, 'nominalDisetujui' => 0, 'statusKlaim' => 'DITOLAK'],
            ['idKlaim' => 2, 'idDetailTagihan' => 2, 'nominalDiajukan' => 15000, 'nominalDisetujui' => 0, 'statusKlaim' => 'DITOLAK'],
            ['idKlaim' => 2, 'idDetailTagihan' => 3, 'nominalDiajukan' => 4500, 'nominalDisetujui' => 0, 'statusKlaim' => 'DITOLAK'],
            ['idKlaim' => 2, 'idDetailTagihan' => 5, 'nominalDiajukan' => 9000, 'nominalDisetujui' => 0, 'statusKlaim' => 'DITOLAK'],
        ]);
        $ins('pembayaran', [
            ['idTagihan' => 1, 'metodePembayaran' => 'ASURANSI', 'jumlahDibayar' => 84000, 'statusPembayaran' => 'LUNAS', 'tanggalPembayaran' => $now],
            ['idTagihan' => 1, 'metodePembayaran' => 'ASURANSI', 'jumlahDibayar' => 60000, 'statusPembayaran' => 'LUNAS', 'tanggalPembayaran' => $now],
            ['idTagihan' => 1, 'metodePembayaran' => 'TUNAI', 'jumlahDibayar' => 36000, 'statusPembayaran' => 'LUNAS', 'tanggalPembayaran' => $now],
        ]);
        // Kondisi 6: tagihan awal 225.000 turun jadi 75.000 setelah diagnosis diubah
        $ins('penyesuaian_tagihan', [
            ['idTagihan' => 2, 'selisihBiaya' => -150000, 'jenis' => 'LEBIH', 'waktu' => $now, 'alasan' => 'Diagnosis diubah, tindakan jahit luka tidak jadi dihitung'],
        ]);

        // Akun login (password semua: password)
        $pw = Hash::make('password');
        $u = fn ($n, $e, $role, $dk, $pt) => ['name' => $n, 'email' => $e, 'password' => $pw, 'role' => $role, 'idDokter' => $dk, 'idPetugas' => $pt, 'created_at' => $now, 'updated_at' => $now];
        DB::table('users')->insert([
            $u('Rina Marlina', 'admin@klinik.test', 'admin', null, 1),
            $u('Doni Saputra', 'kasir@klinik.test', 'kasir', null, 2),
            $u('dr. Andi Pratama', 'dokter1@klinik.test', 'dokter', 1, null),
            $u('dr. Sari Wulandari', 'dokter2@klinik.test', 'dokter', 2, null),
            $u('drg. Budi Santoso', 'dokter3@klinik.test', 'dokter', 3, null),
            $u('dr. Maya Putri, Sp.A', 'dokter4@klinik.test', 'dokter', 4, null),
        ]);
    }
}
