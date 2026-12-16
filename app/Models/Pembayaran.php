<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'idPembayaran';
    protected $guarded = [];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class, 'idTagihan', 'idTagihan');
    }

    public static function catatPembayaran($idTagihan, $metode, $jumlah): self
    {
        return static::create(['idTagihan' => $idTagihan, 'metodePembayaran' => $metode, 'jumlahDibayar' => $jumlah, 'statusPembayaran' => 'LUNAS', 'tanggalPembayaran' => now()]);
    }
}
