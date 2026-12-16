<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokObat extends Model
{
    protected $table = 'stok_obat';
    protected $primaryKey = 'idStok';
    protected $guarded = [];

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'idObat', 'idObat');
    }

    public function cekStok(): int { return (int) $this->jumlahStok; }
    public function kurangiStok($jumlah) { return $this->decrement('jumlahStok', $jumlah, ['tanggalPembaruan' => now()]); }
}
