<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailDiagnosis extends Model
{
    protected $table = 'detail_diagnosis';
    protected $primaryKey = 'idDetailDiagnosis';
    protected $guarded = [];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'idKunjungan', 'idKunjungan');
    }

    public function diagnosis()
    {
        return $this->belongsTo(Diagnosis::class, 'idDiagnosis', 'idDiagnosis');
    }

    public function riwayat()
    {
        return $this->hasMany(RiwayatDiagnosis::class, 'idDetailDiagnosis', 'idDetailDiagnosis');
    }

    public static function tambahDiagnosis($idKunjungan, $idDiagnosis): self
    {
        return static::create(['idKunjungan' => $idKunjungan, 'idDiagnosis' => $idDiagnosis, 'tanggalDicatat' => now(), 'statusDiagnosis' => 'AKTIF']);
    }

    public function ubahDiagnosis($idDiagnosisBaru, $alasan = null)
    {
        RiwayatDiagnosis::simpanRiwayat($this->idDetailDiagnosis, $this->diagnosis->namaDiagnosis, Diagnosis::findOrFail($idDiagnosisBaru)->namaDiagnosis, $alasan);
        return $this->update(['idDiagnosis' => $idDiagnosisBaru, 'statusDiagnosis' => 'DIUBAH']);
    }
}
