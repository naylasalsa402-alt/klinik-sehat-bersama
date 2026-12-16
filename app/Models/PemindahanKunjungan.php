<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemindahanKunjungan extends Model
{
    protected $table = 'pemindahan_kunjungan';
    protected $primaryKey = 'idPemindahan';
    protected $guarded = [];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'idKunjungan', 'idKunjungan');
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'idPetugas', 'idPetugas');
    }

    public static function catatPemindahan($idKunjungan, $asal, $tujuan, $alasan, $idPetugas): self
    {
        return static::create(['idKunjungan' => $idKunjungan, 'idJadwalAsal' => $asal, 'idJadwalTujuan' => $tujuan, 'waktuPemindahan' => now(), 'alasan' => $alasan, 'idPetugas' => $idPetugas]);
    }
}
