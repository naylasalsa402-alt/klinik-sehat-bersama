<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenyesuaianTagihan extends Model
{
    protected $table = 'penyesuaian_tagihan';
    protected $primaryKey = 'idPenyesuaian';
    protected $guarded = [];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class, 'idTagihan', 'idTagihan');
    }

    public static function buatPenyesuaian($idTagihan, $selisih, $jenis, $alasan): self
    {
        return static::create(['idTagihan' => $idTagihan, 'selisihBiaya' => $selisih, 'jenis' => $jenis, 'waktu' => now(), 'alasan' => $alasan]);
    }
}
