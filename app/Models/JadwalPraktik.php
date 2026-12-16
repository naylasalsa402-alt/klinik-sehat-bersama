<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalPraktik extends Model
{
    protected $table = 'jadwal_praktik';
    protected $primaryKey = 'idJadwal';
    protected $guarded = [];

    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'idDokter', 'idDokter');
    }

    public function kehadiran()
    {
        return $this->hasOne(KehadiranDokter::class, 'idJadwal', 'idJadwal');
    }

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class, 'idJadwal', 'idJadwal');
    }

    public function cekKetersediaan(): bool { return optional($this->kehadiran)->status === 'HADIR'; }
}
