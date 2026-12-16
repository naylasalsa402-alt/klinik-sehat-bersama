<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $table = 'resep';
    protected $primaryKey = 'idResep';
    protected $guarded = [];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'idKunjungan', 'idKunjungan');
    }

    public function detail()
    {
        return $this->hasMany(DetailResep::class, 'idResep', 'idResep');
    }

    public static function buatResep($idKunjungan): self
    {
        return static::create(['idKunjungan' => $idKunjungan, 'tanggalResep' => now(), 'statusResep' => 'BELUM_DITEBUS']);
    }

    public function simpanResep(array $item) { return $this->detail()->create($item + ['statusPenebusan' => 'BELUM_DITEBUS']); }
}
