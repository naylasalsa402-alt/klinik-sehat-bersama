<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tindakan extends Model
{
    protected $table = 'tindakan';
    protected $primaryKey = 'idTindakan';
    protected $guarded = [];

    public function hitungBiaya($jumlah = 1): float { return (float) $this->biayaStandar * $jumlah; }
}
