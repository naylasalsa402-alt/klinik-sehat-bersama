<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KepesertaanAsuransi extends Model
{
    protected $table = 'kepesertaan_asuransi';
    protected $primaryKey = 'idKepesertaan';
    protected $guarded = [];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'idPasien', 'idPasien');
    }

    public function asuransi()
    {
        return $this->belongsTo(Asuransi::class, 'idAsuransi', 'idAsuransi');
    }

    public function klaim()
    {
        return $this->hasMany(KlaimAsuransi::class, 'idKepesertaan', 'idKepesertaan');
    }

    public function cekStatusAktif(): bool { return $this->statusKepesertaan === 'AKTIF'; }
}
