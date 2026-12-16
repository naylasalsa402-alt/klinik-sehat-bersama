<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';
    protected $primaryKey = 'idKunjungan';
    protected $guarded = [];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'idPasien', 'idPasien');
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalPraktik::class, 'idJadwal', 'idJadwal');
    }

    public function pemindahan()
    {
        return $this->hasMany(PemindahanKunjungan::class, 'idKunjungan', 'idKunjungan');
    }

    public function detailDiagnosis()
    {
        return $this->hasMany(DetailDiagnosis::class, 'idKunjungan', 'idKunjungan');
    }

    public function detailTindakan()
    {
        return $this->hasMany(DetailTindakan::class, 'idKunjungan', 'idKunjungan');
    }

    public function resep()
    {
        return $this->hasMany(Resep::class, 'idKunjungan', 'idKunjungan');
    }

    public function tagihan()
    {
        return $this->hasOne(Tagihan::class, 'idKunjungan', 'idKunjungan');
    }

    public static function daftar($idPasien, $idJadwal, $keluhan = null): self
    {
        return static::create(['idPasien' => $idPasien, 'idJadwal' => $idJadwal, 'tanggalDaftar' => now(), 'statusKunjungan' => 'TERDAFTAR', 'keluhan' => $keluhan]);
    }

    public function batalkan($alasan): bool { return $this->update(['statusKunjungan' => 'DIBATALKAN', 'alasanPembatalan' => $alasan]); }

    public function pindahkan($idJadwalTujuan, $alasan, $idPetugas)
    {
        $asal = $this->idJadwal;
        $this->update(['idJadwal' => $idJadwalTujuan]);
        return PemindahanKunjungan::catatPemindahan($this->idKunjungan, $asal, $idJadwalTujuan, $alasan, $idPetugas);
    }
}
