<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Petugas extends Model
{
    protected $table = 'petugas';
    protected $primaryKey = 'idPetugas';
    protected $guarded = [];

    public function ubahKehadiran($idJadwal, $status) { return KehadiranDokter::where('idJadwal', $idJadwal)->firstOrFail()->ubahStatus($status, $this->idPetugas); }
    public function pindahKunjungan($idKunjungan, $idJadwalTujuan, $alasan) { return Kunjungan::findOrFail($idKunjungan)->pindahkan($idJadwalTujuan, $alasan, $this->idPetugas); }
}
