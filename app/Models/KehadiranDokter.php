<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KehadiranDokter extends Model
{
    protected $table = 'kehadiran_dokter';
    protected $primaryKey = 'idKehadiran';
    protected $guarded = [];

    public function jadwal()
    {
        return $this->belongsTo(JadwalPraktik::class, 'idJadwal', 'idJadwal');
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'idPetugas', 'idPetugas');
    }

    public function ubahStatus($status, $idPetugas = null)
    {
        $this->update(['status' => $status, 'waktuPembaruan' => now(), 'idPetugas' => $idPetugas]);
        return $this;
    }
}
