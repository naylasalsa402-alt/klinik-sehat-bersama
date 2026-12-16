<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obat';
    protected $primaryKey = 'idObat';
    protected $guarded = [];

    public function stok()
    {
        return $this->hasOne(StokObat::class, 'idObat', 'idObat');
    }

    // Operasi class diagram: cekKetersediaan()
    public function cekKetersediaan(int $jumlah): bool
    {
        return (int) optional($this->stok)->jumlahStok >= $jumlah;
    }
}
