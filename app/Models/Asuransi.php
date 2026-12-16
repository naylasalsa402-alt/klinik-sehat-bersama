<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asuransi extends Model
{
    protected $table = 'asuransi';
    protected $primaryKey = 'idAsuransi';
    protected $guarded = [];

    public function kepesertaan()
    {
        return $this->hasMany(KepesertaanAsuransi::class, 'idAsuransi', 'idAsuransi');
    }

    public function prosesKlaim(string $komponen, float $nominal): float { return \App\Services\SistemAsuransi::putuskan($this->jenisAsuransi, $komponen, $nominal); }
}
