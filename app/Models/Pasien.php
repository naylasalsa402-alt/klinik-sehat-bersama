<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $table = 'pasien';
    protected $primaryKey = 'idPasien';
    protected $guarded = [];

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class, 'idPasien', 'idPasien');
    }

    public function kepesertaan()
    {
        return $this->hasMany(KepesertaanAsuransi::class, 'idPasien', 'idPasien');
    }

    // Operasi class diagram: cariByNomorIdentitas()
    public static function cariByNomorIdentitas(string $nik): ?self
    {
        return static::where('nomorIdentitas', $nik)->first();
    }

    public static function buatPasienBaru(array $data): self { return static::create($data); }

    public static function rekamMedisLengkap(int $idPasien): array
    {
        $pasien = static::findOrFail($idPasien);
        $kunjungan = \Illuminate\Support\Facades\DB::table('kunjungan as k')
            ->join('jadwal_praktik as j', 'j.idJadwal', '=', 'k.idJadwal')
            ->join('dokter as d', 'd.idDokter', '=', 'j.idDokter')
            ->where('k.idPasien', $idPasien)
            ->select('k.*', 'j.tanggal', 'j.jamMulai', 'd.namaDokter', 'd.spesialisasi')
            ->orderByDesc('k.idKunjungan')
            ->get();

        foreach ($kunjungan as $k) {
            $k->diagnosis = \Illuminate\Support\Facades\DB::table('detail_diagnosis as dd')
                ->join('diagnosis as g', 'g.idDiagnosis', '=', 'dd.idDiagnosis')
                ->where('dd.idKunjungan', $k->idKunjungan)
                ->select('dd.*', 'g.namaDiagnosis')
                ->get();
            $k->riwayatDx = \Illuminate\Support\Facades\DB::table('riwayat_diagnosis as r')
                ->join('detail_diagnosis as dd', 'dd.idDetailDiagnosis', '=', 'r.idDetailDiagnosis')
                ->where('dd.idKunjungan', $k->idKunjungan)
                ->select('r.*')
                ->get();
            $k->tindakan = \Illuminate\Support\Facades\DB::table('detail_tindakan as dt')
                ->join('tindakan as t', 't.idTindakan', '=', 'dt.idTindakan')
                ->where('dt.idKunjungan', $k->idKunjungan)
                ->select('dt.*', 't.namaTindakan')
                ->get();
            $k->resep = \Illuminate\Support\Facades\DB::table('resep as rs')
                ->join('detail_resep as dr', 'dr.idResep', '=', 'rs.idResep')
                ->join('obat as o', 'o.idObat', '=', 'dr.idObat')
                ->where('rs.idKunjungan', $k->idKunjungan)
                ->select('dr.*', 'o.namaObat', 'rs.statusResep')
                ->get();
        }

        return compact('pasien', 'kunjungan');
    }
}
