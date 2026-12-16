<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $table = 'tagihan';
    protected $primaryKey = 'idTagihan';
    protected $guarded = [];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'idKunjungan', 'idKunjungan');
    }

    public function detail()
    {
        return $this->hasMany(DetailTagihan::class, 'idTagihan', 'idTagihan');
    }

    public function klaim()
    {
        return $this->hasMany(KlaimAsuransi::class, 'idTagihan', 'idTagihan');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'idTagihan', 'idTagihan');
    }

    public function penyesuaian()
    {
        return $this->hasMany(PenyesuaianTagihan::class, 'idTagihan', 'idTagihan');
    }

    // Operasi class diagram: hitungTotal()
    public function hitungTotal(): float
    {
        return (float) $this->detail()->sum('subtotal');
    }

    public function hitungPorsi(): array
    {
        $asuransi = (float) $this->klaim()->sum('nominalDisetujui');
        return ['asuransi' => $asuransi, 'pasien' => max(0, $this->totalBiaya - $asuransi)];
    }

    public function tutupTransaksi(): bool
    {
        $tunai = (float) $this->pembayaran()->where('metodePembayaran', 'TUNAI')->sum('jumlahDibayar');
        if ($this->hitungPorsi()['pasien'] - $tunai > 0) return false;
        return $this->update(['statusTagihan' => 'DITUTUP']);
    }
}
