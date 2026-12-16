<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KlaimAsuransi extends Model
{
    protected $table = 'klaim_asuransi';
    protected $primaryKey = 'idKlaim';
    protected $guarded = [];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class, 'idTagihan', 'idTagihan');
    }

    public function kepesertaan()
    {
        return $this->belongsTo(KepesertaanAsuransi::class, 'idKepesertaan', 'idKepesertaan');
    }

    public function detail()
    {
        return $this->hasMany(DetailKlaim::class, 'idKlaim', 'idKlaim');
    }

    public static function ajukanKlaim($idTagihan, $idKepesertaan, $nominal): self
    {
        return static::create(['idTagihan' => $idTagihan, 'idKepesertaan' => $idKepesertaan, 'nominalDiajukan' => $nominal, 'statusKlaim' => 'DIAJUKAN', 'tanggalPengajuan' => now()]);
    }

    public function catatKeputusan($disetujui, $status) { return $this->update(['nominalDisetujui' => $disetujui, 'statusKlaim' => $status, 'tanggalKeputusan' => now()]); }
}
