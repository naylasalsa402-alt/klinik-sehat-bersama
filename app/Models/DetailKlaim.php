<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailKlaim extends Model
{
    protected $table = 'detail_klaim';
    protected $primaryKey = 'idDetailKlaim';
    protected $guarded = [];

    public function klaim()
    {
        return $this->belongsTo(KlaimAsuransi::class, 'idKlaim', 'idKlaim');
    }

    public function detailTagihan()
    {
        return $this->belongsTo(DetailTagihan::class, 'idDetailTagihan', 'idDetailTagihan');
    }

    public function hitungSelisih(): float { return (float) $this->nominalDiajukan - (float) $this->nominalDisetujui; }
}
