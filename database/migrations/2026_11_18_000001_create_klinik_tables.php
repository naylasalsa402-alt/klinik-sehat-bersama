<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('petugas', function (Blueprint $t) {
            $t->id('idPetugas'); $t->string('namaPetugas');
            $t->enum('peran', ['ADMIN', 'KASIR']); $t->timestamps();
        });
        Schema::create('dokter', function (Blueprint $t) {
            $t->id('idDokter'); $t->string('namaDokter');
            $t->string('spesialisasi'); $t->string('noTelepon', 20)->nullable(); $t->timestamps();
        });
        Schema::create('pasien', function (Blueprint $t) {
            $t->id('idPasien'); $t->string('nomorIdentitas', 20)->unique();
            $t->string('nama'); $t->date('tanggalLahir'); $t->string('alamat');
            $t->string('noTelepon', 20)->nullable(); $t->timestamps();
        });
        Schema::create('jadwal_praktik', function (Blueprint $t) {
            $t->id('idJadwal'); $t->foreignId('idDokter')->constrained('dokter', 'idDokter');
            $t->date('tanggal'); $t->time('jamMulai'); $t->time('jamSelesai'); $t->timestamps();
        });
        Schema::create('kehadiran_dokter', function (Blueprint $t) {
            $t->id('idKehadiran'); $t->foreignId('idJadwal')->constrained('jadwal_praktik', 'idJadwal');
            $t->enum('status', ['HADIR', 'TIDAK_HADIR'])->default('HADIR');
            $t->dateTime('waktuPembaruan')->nullable();
            $t->foreignId('idPetugas')->nullable()->constrained('petugas', 'idPetugas'); $t->timestamps();
        });
        Schema::create('kunjungan', function (Blueprint $t) {
            $t->id('idKunjungan'); $t->foreignId('idPasien')->constrained('pasien', 'idPasien');
            $t->foreignId('idJadwal')->constrained('jadwal_praktik', 'idJadwal');
            $t->dateTime('tanggalDaftar');
            $t->enum('statusKunjungan', ['TERDAFTAR', 'DIPANGGIL', 'SELESAI', 'DIBATALKAN'])->default('TERDAFTAR');
            $t->text('keluhan')->nullable(); $t->text('hasilPemeriksaan')->nullable();
            $t->text('catatanTambahan')->nullable(); $t->string('alasanPembatalan')->nullable(); $t->timestamps();
        });
        Schema::create('pemindahan_kunjungan', function (Blueprint $t) {
            $t->id('idPemindahan'); $t->foreignId('idKunjungan')->constrained('kunjungan', 'idKunjungan');
            $t->unsignedBigInteger('idJadwalAsal'); $t->unsignedBigInteger('idJadwalTujuan');
            $t->dateTime('waktuPemindahan'); $t->string('alasan');
            $t->foreignId('idPetugas')->constrained('petugas', 'idPetugas'); $t->timestamps();
        });
        Schema::create('diagnosis', function (Blueprint $t) {
            $t->id('idDiagnosis'); $t->string('namaDiagnosis'); $t->text('deskripsi')->nullable(); $t->timestamps();
        });
        Schema::create('detail_diagnosis', function (Blueprint $t) {
            $t->id('idDetailDiagnosis'); $t->foreignId('idKunjungan')->constrained('kunjungan', 'idKunjungan');
            $t->foreignId('idDiagnosis')->constrained('diagnosis', 'idDiagnosis');
            $t->dateTime('tanggalDicatat'); $t->enum('statusDiagnosis', ['AKTIF', 'DIUBAH'])->default('AKTIF'); $t->timestamps();
        });
        Schema::create('riwayat_diagnosis', function (Blueprint $t) {
            $t->id('idRiwayat'); $t->foreignId('idDetailDiagnosis')->constrained('detail_diagnosis', 'idDetailDiagnosis');
            $t->string('diagnosisLama'); $t->string('diagnosisBaru');
            $t->dateTime('waktuPerubahan'); $t->string('alasan')->nullable(); $t->timestamps();
        });
        Schema::create('tindakan', function (Blueprint $t) {
            $t->id('idTindakan'); $t->string('namaTindakan'); $t->decimal('biayaStandar', 12, 2); $t->timestamps();
        });
        Schema::create('detail_tindakan', function (Blueprint $t) {
            $t->id('idDetailTindakan'); $t->foreignId('idKunjungan')->constrained('kunjungan', 'idKunjungan');
            $t->foreignId('idTindakan')->constrained('tindakan', 'idTindakan');
            $t->integer('jumlah')->default(1); $t->decimal('biayaSaatDilakukan', 12, 2); $t->timestamps();
        });
        Schema::create('obat', function (Blueprint $t) {
            $t->id('idObat'); $t->string('namaObat'); $t->string('satuan', 30); $t->decimal('hargaSatuan', 12, 2); $t->timestamps();
        });
        Schema::create('stok_obat', function (Blueprint $t) {
            $t->id('idStok'); $t->foreignId('idObat')->constrained('obat', 'idObat');
            $t->integer('jumlahStok')->default(0); $t->dateTime('tanggalPembaruan')->nullable(); $t->timestamps();
        });
        Schema::create('resep', function (Blueprint $t) {
            $t->id('idResep'); $t->foreignId('idKunjungan')->constrained('kunjungan', 'idKunjungan');
            $t->dateTime('tanggalResep');
            $t->enum('statusResep', ['BELUM_DITEBUS', 'SEBAGIAN', 'DITEBUS'])->default('BELUM_DITEBUS'); $t->timestamps();
        });
        Schema::create('detail_resep', function (Blueprint $t) {
            $t->id('idDetailResep'); $t->foreignId('idResep')->constrained('resep', 'idResep');
            $t->foreignId('idObat')->constrained('obat', 'idObat');
            $t->integer('jumlah'); $t->string('aturanPenggunaan'); $t->decimal('hargaSaatDiresepkan', 12, 2);
            $t->enum('statusPenebusan', ['BELUM_DITEBUS', 'DITEBUS'])->default('BELUM_DITEBUS'); $t->timestamps();
        });
        Schema::create('asuransi', function (Blueprint $t) {
            $t->id('idAsuransi'); $t->string('namaPerusahaan'); $t->string('jenisAsuransi'); $t->timestamps();
        });
        Schema::create('kepesertaan_asuransi', function (Blueprint $t) {
            $t->id('idKepesertaan'); $t->foreignId('idPasien')->constrained('pasien', 'idPasien');
            $t->foreignId('idAsuransi')->constrained('asuransi', 'idAsuransi');
            $t->string('nomorPolis'); $t->enum('statusKepesertaan', ['AKTIF', 'NONAKTIF'])->default('AKTIF'); $t->timestamps();
        });
        Schema::create('tagihan', function (Blueprint $t) {
            $t->id('idTagihan'); $t->foreignId('idKunjungan')->constrained('kunjungan', 'idKunjungan');
            $t->decimal('totalBiaya', 12, 2)->default(0); $t->decimal('ditanggungAsuransi', 12, 2)->default(0);
            $t->decimal('ditanggungPasien', 12, 2)->default(0);
            $t->enum('statusTagihan', ['BELUM_LUNAS', 'LUNAS', 'DITUTUP'])->default('BELUM_LUNAS'); $t->timestamps();
        });
        Schema::create('detail_tagihan', function (Blueprint $t) {
            $t->id('idDetailTagihan'); $t->foreignId('idTagihan')->constrained('tagihan', 'idTagihan');
            $t->enum('jenisBiaya', ['PENDAFTARAN', 'PEMERIKSAAN', 'TINDAKAN', 'OBAT']);
            $t->unsignedBigInteger('referensiBiaya')->nullable(); $t->string('deskripsi');
            $t->integer('jumlah')->default(1); $t->decimal('subtotal', 12, 2); $t->timestamps();
        });
        Schema::create('klaim_asuransi', function (Blueprint $t) {
            $t->id('idKlaim'); $t->foreignId('idTagihan')->constrained('tagihan', 'idTagihan');
            $t->foreignId('idKepesertaan')->constrained('kepesertaan_asuransi', 'idKepesertaan');
            $t->decimal('nominalDiajukan', 12, 2); $t->decimal('nominalDisetujui', 12, 2)->default(0);
            $t->enum('statusKlaim', ['DIAJUKAN', 'DISETUJUI', 'SEBAGIAN', 'DITOLAK'])->default('DIAJUKAN');
            $t->dateTime('tanggalPengajuan'); $t->dateTime('tanggalKeputusan')->nullable(); $t->timestamps();
        });
        Schema::create('detail_klaim', function (Blueprint $t) {
            $t->id('idDetailKlaim'); $t->foreignId('idKlaim')->constrained('klaim_asuransi', 'idKlaim');
            $t->foreignId('idDetailTagihan')->constrained('detail_tagihan', 'idDetailTagihan');
            $t->decimal('nominalDiajukan', 12, 2); $t->decimal('nominalDisetujui', 12, 2)->default(0);
            $t->enum('statusKlaim', ['DIAJUKAN', 'DISETUJUI', 'DITOLAK'])->default('DIAJUKAN'); $t->timestamps();
        });
        Schema::create('pembayaran', function (Blueprint $t) {
            $t->id('idPembayaran'); $t->foreignId('idTagihan')->constrained('tagihan', 'idTagihan');
            $t->enum('metodePembayaran', ['TUNAI', 'ASURANSI']); $t->decimal('jumlahDibayar', 12, 2);
            $t->enum('statusPembayaran', ['LUNAS', 'BELUM_LUNAS'])->default('LUNAS');
            $t->dateTime('tanggalPembayaran'); $t->timestamps();
        });
        Schema::create('penyesuaian_tagihan', function (Blueprint $t) {
            $t->id('idPenyesuaian'); $t->foreignId('idTagihan')->constrained('tagihan', 'idTagihan');
            $t->decimal('selisihBiaya', 12, 2); $t->enum('jenis', ['KURANG', 'LEBIH', 'REFUND']);
            $t->dateTime('waktu'); $t->string('alasan'); $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['penyesuaian_tagihan','pembayaran','detail_klaim','klaim_asuransi','detail_tagihan','tagihan',
            'kepesertaan_asuransi','asuransi','detail_resep','resep','stok_obat','obat','detail_tindakan','tindakan',
            'riwayat_diagnosis','detail_diagnosis','diagnosis','pemindahan_kunjungan','kunjungan',
            'kehadiran_dokter','jadwal_praktik','pasien','dokter','petugas'] as $tb) {
            Schema::dropIfExists($tb);
        }
    }
};
