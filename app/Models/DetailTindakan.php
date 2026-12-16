<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTindakan extends Model
{
    protected $table = 'detail_tindakan';
    protected $primaryKey = 'idDetailTindakan';
    protected $guarded = [];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'idKunjungan', 'idKunjungan');
    }

    public function tindakan()
    {
        return $this->belongsTo(Tindakan::class, 'idTindakan', 'idTindakan');
    }

    public static function tambahTindakan($idKunjungan, $idTindakan, $jumlah = 1): self
    {
        return static::create(['idKunjungan' => $idKunjungan, 'idTindakan' => $idTindakan, 'jumlah' => $jumlah, 'biayaSaatDilakukan' => Tindakan::findOrFail($idTindakan)->biayaStandar]);
    }
}
