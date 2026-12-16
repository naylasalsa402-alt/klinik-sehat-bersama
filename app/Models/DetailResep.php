<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailResep extends Model
{
    protected $table = 'detail_resep';
    protected $primaryKey = 'idDetailResep';
    protected $guarded = [];

    public function resep()
    {
        return $this->belongsTo(Resep::class, 'idResep', 'idResep');
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'idObat', 'idObat');
    }

    public function cekStok(): bool { return $this->obat->cekKetersediaan($this->jumlah); }
    public function ubahStatusPenebusan($status) { return $this->update(['statusPenebusan' => $status]); }
}
