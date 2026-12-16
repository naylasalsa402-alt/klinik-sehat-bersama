<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatDiagnosis extends Model
{
    protected $table = 'riwayat_diagnosis';
    protected $primaryKey = 'idRiwayat';
    protected $guarded = [];

    public function detailDiagnosis()
    {
        return $this->belongsTo(DetailDiagnosis::class, 'idDetailDiagnosis', 'idDetailDiagnosis');
    }

    public static function simpanRiwayat($idDetail, $lama, $baru, $alasan = null): self
    {
        return static::create(['idDetailDiagnosis' => $idDetail, 'diagnosisLama' => $lama, 'diagnosisBaru' => $baru, 'waktuPerubahan' => now(), 'alasan' => $alasan]);
    }
}
