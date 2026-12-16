<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $table = 'dokter';
    protected $primaryKey = 'idDokter';
    protected $guarded = [];

    public function jadwal()
    {
        return $this->hasMany(JadwalPraktik::class, 'idDokter', 'idDokter');
    }

    public function lihatDaftarKunjungan() { return Kunjungan::whereIn('idJadwal', $this->jadwal()->pluck('idJadwal'))->get(); }
}
