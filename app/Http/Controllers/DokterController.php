<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DokterController extends Controller
{
    public function index()
    {
        $idDokter = Auth::user()->idDokter;
        $rows = DB::table('kunjungan as k')->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')
            ->join('jadwal_praktik as j', 'j.idJadwal', '=', 'k.idJadwal')->join('dokter as d', 'd.idDokter', '=', 'j.idDokter')
            ->where('k.statusKunjungan', '!=', 'DIBATALKAN')->where('j.idDokter', $idDokter)
            ->select('k.*', 'p.nama', 'p.jenisKelamin', 'd.namaDokter', 'j.tanggal as tanggalJadwal')
            ->orderBy('k.statusKunjungan', 'desc')->orderBy('k.idKunjungan')->get();

        $ringkas = [
            'hariIni' => $rows->filter(fn ($r) => $r->tanggalJadwal == today()->toDateString())->count(),
            'menunggu' => $rows->whereIn('statusKunjungan', ['TERDAFTAR', 'DIPANGGIL'])->count(),
            'selesai' => $rows->where('statusKunjungan', 'SELESAI')->count(),
        ];
        $jadwalHariIni = DB::table('jadwal_praktik as j')
            ->leftJoin('kehadiran_dokter as h', 'h.idJadwal', '=', 'j.idJadwal')
            ->where('j.idDokter', $idDokter)
            ->whereDate('j.tanggal', today())
            ->select('j.*', 'h.status as statusKehadiran')
            ->get();
        return view('dokter.kunjungan', compact('rows', 'ringkas', 'jadwalHariIni'));
    }

    private function izin($id)
    {
        $d = DB::table('kunjungan as k')->join('jadwal_praktik as j', 'j.idJadwal', '=', 'k.idJadwal')->where('k.idKunjungan', $id)->value('j.idDokter');
        abort_unless($d && $d == auth()->user()->idDokter, 403, 'Kunjungan ini bukan milik Anda.');
    }

    private function kunjungan($id)
    {
        return DB::table('kunjungan as k')->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')
            ->where('k.idKunjungan', $id)
            ->select('k.*', 'p.nama', 'p.nomorIdentitas', 'p.jenisKelamin', 'p.tanggalLahir', 'p.alamat', 'p.noTelepon')
            ->first();
    }

    public function periksa($id)
    {
        $this->izin($id);
        $k = $this->kunjungan($id);
        if (!$k || $k->statusKunjungan === 'DIBATALKAN') return redirect('/dokter')->withErrors('Kunjungan tidak valid atau sudah dibatalkan.');
        $dx = DB::table('detail_diagnosis as dd')->join('diagnosis as g', 'g.idDiagnosis', '=', 'dd.idDiagnosis')->where('dd.idKunjungan', $id)->select('dd.*', 'g.namaDiagnosis')->get();
        $tk = DB::table('detail_tindakan as dt')->join('tindakan as t', 't.idTindakan', '=', 'dt.idTindakan')->where('dt.idKunjungan', $id)->select('dt.*', 't.namaTindakan')->get();
        $masterDx = DB::table('diagnosis')->orderBy('namaDiagnosis')->get();
        $masterTk = DB::table('tindakan')->orderBy('namaTindakan')->get();
        $riwayatDx = DB::table('riwayat_diagnosis as r')
            ->join('detail_diagnosis as dd', 'dd.idDetailDiagnosis', '=', 'r.idDetailDiagnosis')
            ->where('dd.idKunjungan', $id)
            ->select('r.*')
            ->orderByDesc('r.idRiwayat')
            ->get();
        $asuransi = DB::table('kepesertaan_asuransi as ks')
            ->join('asuransi as a', 'a.idAsuransi', '=', 'ks.idAsuransi')
            ->where(['ks.idPasien' => $k->idPasien, 'ks.statusKepesertaan' => 'AKTIF'])
            ->select('a.namaPerusahaan', 'ks.nomorPolis')
            ->get();
        $resepItems = DB::table('resep as rs')
            ->join('detail_resep as dr', 'dr.idResep', '=', 'rs.idResep')
            ->join('obat as o', 'o.idObat', '=', 'dr.idObat')
            ->where('rs.idKunjungan', $id)
            ->select('o.namaObat', 'dr.jumlah', 'dr.aturanPenggunaan', 'dr.statusPenebusan')
            ->get();
        return view('dokter.pemeriksaan', compact('k', 'dx', 'tk', 'masterDx', 'masterTk', 'riwayatDx', 'asuransi', 'resepItems'));
    }

    public function simpanPeriksa($id, Request $r)
    {
        $this->izin($id);
        $k = $this->kunjungan($id);
        if (!$k || $k->statusKunjungan === 'DIBATALKAN') {
            return redirect('/dokter')->withErrors('Kunjungan tidak valid atau sudah dibatalkan.');
        }
        $now = now();
        switch ($r->aksi) {
            case 'panggil':
                DB::table('kunjungan')->where(['idKunjungan' => $id, 'statusKunjungan' => 'TERDAFTAR'])->update(['statusKunjungan' => 'DIPANGGIL', 'updated_at' => $now]);
                return $r->boolean('stay') ? back()->with('ok', 'Pasien dipanggil.') : redirect('/dokter')->with('ok', 'Pasien dipanggil.');
            case 'hasil':
                $ttv = array_filter([
                    $r->filled('td') ? 'TD: ' . trim($r->td) . ' mmHg' : null,
                    $r->filled('suhu') ? 'Suhu: ' . trim($r->suhu) . ' °C' : null,
                    $r->filled('nadi') ? 'Nadi: ' . trim($r->nadi) . ' x/mnt' : null,
                    $r->filled('bb') ? 'BB: ' . trim($r->bb) . ' kg' : null,
                ]);
                $hasil = trim(($ttv ? implode(' | ', $ttv) . "\n" : '') . ($r->hasilPemeriksaan ?? ''));
                DB::table('kunjungan')->where('idKunjungan', $id)->update(['keluhan' => $r->keluhan, 'hasilPemeriksaan' => $hasil, 'catatanTambahan' => $r->catatanTambahan, 'updated_at' => $now]);
                return back()->with('ok', 'Hasil pemeriksaan & tanda vital disimpan.');
            case 'diagnosis':
                if ($r->filled('namaDiagnosisBaru')) {
                    $nama = trim($r->namaDiagnosisBaru);
                    $idDx = DB::table('diagnosis')->where('namaDiagnosis', $nama)->value('idDiagnosis')
                        ?? DB::table('diagnosis')->insertGetId(['namaDiagnosis' => $nama, 'created_at' => $now, 'updated_at' => $now]);
                } else {
                    $r->validate(['idDiagnosis' => 'required|exists:diagnosis,idDiagnosis']);
                    $idDx = $r->idDiagnosis;
                }
                DB::table('detail_diagnosis')->insert(['idKunjungan' => $id, 'idDiagnosis' => $idDx, 'tanggalDicatat' => $now, 'statusDiagnosis' => 'AKTIF', 'created_at' => $now, 'updated_at' => $now]);
                return back()->with('ok', 'Diagnosis ditambahkan.');
            case 'ubah':
                $r->validate(['idDetail' => 'required', 'idDiagnosis' => 'required|exists:diagnosis,idDiagnosis']);
                abort_unless(DB::table('detail_diagnosis')->where(['idDetailDiagnosis' => $r->idDetail, 'idKunjungan' => $id])->exists(), 403, 'Diagnosis ini bukan bagian dari kunjungan Anda.');
                $lama = DB::table('detail_diagnosis as dd')->join('diagnosis as g', 'g.idDiagnosis', '=', 'dd.idDiagnosis')->where('dd.idDetailDiagnosis', $r->idDetail)->value('g.namaDiagnosis');
                $baru = DB::table('diagnosis')->where('idDiagnosis', $r->idDiagnosis)->value('namaDiagnosis');
                if ($lama === $baru) {
                    return back()->withErrors('Pilih diagnosis baru yang berbeda dari diagnosis sebelumnya.');
                }
                DB::table('riwayat_diagnosis')->insert(['idDetailDiagnosis' => $r->idDetail, 'diagnosisLama' => $lama, 'diagnosisBaru' => $baru, 'waktuPerubahan' => $now, 'alasan' => $r->alasan, 'created_at' => $now, 'updated_at' => $now]);
                DB::table('detail_diagnosis')->where('idDetailDiagnosis', $r->idDetail)->update(['idDiagnosis' => $r->idDiagnosis, 'statusDiagnosis' => 'DIUBAH', 'updated_at' => $now]);
                $adaTagihan = DB::table('tagihan')->where('idKunjungan', $id)->exists();
                return back()->with('ok', "Diagnosis diubah ($lama → $baru). Riwayat perubahan dicatat." . ($adaTagihan ? ' Tagihan sudah ada: kasir perlu menghitung ulang untuk mengevaluasi dampak biaya.' : ''));
            case 'tindakan':
                $items = $r->input('tindakan_items');
                if (is_array($items) && count($items)) {
                    $r->validate([
                        'tindakan_items.*.idTindakan' => 'required|exists:tindakan,idTindakan',
                        'tindakan_items.*.jumlah' => 'required|integer|min:1',
                    ]);
                    foreach ($items as $it) {
                        $biaya = DB::table('tindakan')->where('idTindakan', $it['idTindakan'])->value('biayaStandar');
                        DB::table('detail_tindakan')->insert(['idKunjungan' => $id, 'idTindakan' => $it['idTindakan'], 'jumlah' => $it['jumlah'], 'biayaSaatDilakukan' => $biaya, 'created_at' => $now, 'updated_at' => $now]);
                    }
                    return back()->with('ok', count($items) . ' tindakan ditambahkan.');
                }
                $r->validate(['idTindakan' => 'required|exists:tindakan,idTindakan', 'jumlah' => 'required|integer|min:1']);
                $biaya = DB::table('tindakan')->where('idTindakan', $r->idTindakan)->value('biayaStandar');
                DB::table('detail_tindakan')->insert(['idKunjungan' => $id, 'idTindakan' => $r->idTindakan, 'jumlah' => $r->jumlah, 'biayaSaatDilakukan' => $biaya, 'created_at' => $now, 'updated_at' => $now]);
                return back()->with('ok', 'Tindakan ditambahkan.');
            case 'tindakan_baru':
                $r->validate([
                    'namaTindakanBaru' => 'required|string|max:255',
                    'biayaBaru' => 'required|numeric|min:0',
                    'jumlahBaru' => 'required|integer|min:1',
                ]);
                $nama = trim($r->namaTindakanBaru);
                $tkRow = DB::table('tindakan')->where('namaTindakan', $nama)->first();
                $idTk = $tkRow
                    ? $tkRow->idTindakan
                    : DB::table('tindakan')->insertGetId(['namaTindakan' => $nama, 'biayaStandar' => $r->biayaBaru, 'created_at' => $now, 'updated_at' => $now]);
                $biaya = $tkRow ? $tkRow->biayaStandar : $r->biayaBaru;
                DB::table('detail_tindakan')->insert([
                    'idKunjungan' => $id, 'idTindakan' => $idTk, 'jumlah' => $r->jumlahBaru,
                    'biayaSaatDilakukan' => $biaya, 'created_at' => $now, 'updated_at' => $now,
                ]);
                return back()->with('ok', "Tindakan baru '$nama' ditambahkan.");
            case 'hapus_tindakan':
                $r->validate(['idDetailTindakan' => 'required|integer']);
                if (DB::table('tagihan')->where('idKunjungan', $id)->exists()) {
                    return back()->withErrors('Tindakan tidak bisa dihapus karena tagihan sudah dibuat.');
                }
                DB::table('detail_tindakan')->where(['idDetailTindakan' => $r->idDetailTindakan, 'idKunjungan' => $id])->delete();
                return back()->with('ok', 'Tindakan dihapus.');
            case 'selesai':
                if (!DB::table('detail_diagnosis')->where('idKunjungan', $id)->exists()) return back()->withErrors('Tambahkan minimal satu diagnosis sebelum menyelesaikan pemeriksaan.');
                DB::table('kunjungan')->where('idKunjungan', $id)->update(['statusKunjungan' => 'SELESAI', 'updated_at' => $now]);
                return redirect('/dokter')->with('ok', 'Pemeriksaan selesai. Kunjungan siap ditagihkan oleh kasir.');
        }
        return back();
    }

    public function resep($id)
    {
        $this->izin($id);
        $k = $this->kunjungan($id);
        if (!$k || $k->statusKunjungan === 'DIBATALKAN') {
            return redirect('/dokter')->withErrors('Kunjungan tidak valid atau sudah dibatalkan.');
        }
        $items = DB::table('resep as rs')->join('detail_resep as dr', 'dr.idResep', '=', 'rs.idResep')->join('obat as o', 'o.idObat', '=', 'dr.idObat')
            ->leftJoin('stok_obat as s', 's.idObat', '=', 'o.idObat')->where('rs.idKunjungan', $id)->select('dr.*', 'o.namaObat', 's.jumlahStok')->get();
        $obat = DB::table('obat as o')->leftJoin('stok_obat as s', 's.idObat', '=', 'o.idObat')->select('o.*', 's.jumlahStok')->orderBy('o.namaObat')->get();
        return view('dokter.resep', compact('k', 'items', 'obat'));
    }

    public function simpanResep($id, Request $r)
    {
        $this->izin($id);
        $k = $this->kunjungan($id);
        if (!$k || $k->statusKunjungan === 'DIBATALKAN') {
            return redirect('/dokter')->withErrors('Kunjungan tidak valid atau sudah dibatalkan.');
        }
        $now = now();
        $items = $r->input('obat_items');
        if (is_array($items) && count($items)) {
            $r->validate([
                'obat_items.*.idObat' => 'required|exists:obat,idObat',
                'obat_items.*.jumlah' => 'required|integer|min:1',
                'obat_items.*.aturan' => 'required|string',
            ]);
        } else {
            $r->validate(['idObat' => 'required|exists:obat,idObat', 'jumlah' => 'required|integer|min:1', 'aturan' => 'required']);
            $items = [['idObat' => $r->idObat, 'jumlah' => $r->jumlah, 'aturan' => $r->aturan]];
        }

        $rid = DB::table('resep')->where('idKunjungan', $id)->value('idResep')
            ?? DB::table('resep')->insertGetId(['idKunjungan' => $id, 'tanggalResep' => $now, 'statusResep' => 'BELUM_DITEBUS', 'created_at' => $now, 'updated_at' => $now]);

        $peringatan = [];
        foreach ($items as $it) {
            $o = DB::table('obat')->where('idObat', $it['idObat'])->first();
            $stok = (int) DB::table('stok_obat')->where('idObat', $it['idObat'])->value('jumlahStok');
            DB::table('detail_resep')->insert([
                'idResep' => $rid, 'idObat' => $it['idObat'], 'jumlah' => $it['jumlah'], 'aturanPenggunaan' => $it['aturan'],
                'hargaSaatDiresepkan' => $o->hargaSatuan, 'statusPenebusan' => 'BELUM_DITEBUS', 'created_at' => $now, 'updated_at' => $now,
            ]);
            if ($stok < $it['jumlah']) {
                $peringatan[] = "{$o->namaObat} (tersedia $stok)";
            }
        }

        return count($peringatan)
            ? back()->with('warn', 'Peringatan stok tidak mencukupi: ' . implode(', ', $peringatan) . '. Resep tetap disimpan dengan status BELUM_DITEBUS.')
            : back()->with('ok', count($items) . ' obat ditambahkan ke resep. Stok belum dikurangi sampai obat ditebus.');
    }

    public function hapusResep(int $id, int $idDetail)
    {
        $this->izin($id);
        $dr = DB::table('detail_resep as dr')->join('resep as rs', 'rs.idResep', '=', 'dr.idResep')
            ->where(['dr.idDetailResep' => $idDetail, 'rs.idKunjungan' => $id])->select('dr.*')->first();
        if (!$dr || $dr->statusPenebusan === 'DITEBUS') {
            return back()->withErrors('Item resep sudah ditebus atau tidak ditemukan.');
        }
        DB::table('detail_resep')->where('idDetailResep', $idDetail)->delete();
        return back()->with('ok', 'Item obat dihapus dari resep.');
    }

    public function rekamMedis(int $idPasien)
    {
        return view('rekam_medis', \App\Models\Pasien::rekamMedisLengkap($idPasien) + ['backUrl' => '/dokter']);
    }

    public function jadwalSaya()
    {
        $idDokter = Auth::user()->idDokter;
        $jadwal = DB::table('jadwal_praktik as j')
            ->leftJoin('kehadiran_dokter as h', 'h.idJadwal', '=', 'j.idJadwal')
            ->leftJoin('kunjungan as k', fn ($join) => $join->on('k.idJadwal', '=', 'j.idJadwal')->where('k.statusKunjungan', '!=', 'DIBATALKAN'))
            ->where('j.idDokter', $idDokter)
            ->select('j.*', 'h.status as statusKehadiran', DB::raw('COUNT(k.idKunjungan) as jumlahPasien'))
            ->groupBy('j.idJadwal', 'j.idDokter', 'j.tanggal', 'j.jamMulai', 'j.jamSelesai', 'j.created_at', 'j.updated_at', 'h.status')
            ->orderByDesc('j.tanggal')
            ->get();
        return view('dokter.jadwal', compact('jadwal'));
    }

    public function riwayatPasien()
    {
        $idDokter = Auth::user()->idDokter;
        $pasien = DB::table('kunjungan as k')
            ->join('jadwal_praktik as j', 'j.idJadwal', '=', 'k.idJadwal')
            ->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')
            ->where('j.idDokter', $idDokter)
            ->where('k.statusKunjungan', '!=', 'DIBATALKAN')
            ->select('p.idPasien', 'p.nomorIdentitas', 'p.nama', 'p.jenisKelamin', 'p.tanggalLahir', DB::raw('COUNT(k.idKunjungan) as total_kunjungan'), DB::raw('MAX(j.tanggal) as terakhir_periksa'))
            ->groupBy('p.idPasien', 'p.nomorIdentitas', 'p.nama', 'p.jenisKelamin', 'p.tanggalLahir')
            ->orderByDesc('terakhir_periksa')
            ->get();
        return view('dokter.riwayat', compact('pasien'));
    }

    public function referensi()
    {
        $obat = DB::table('obat as o')->leftJoin('stok_obat as s', 's.idObat', '=', 'o.idObat')
            ->select('o.*', 's.jumlahStok')->orderBy('o.namaObat')->get();
        $tindakan = DB::table('tindakan')->orderBy('namaTindakan')->get();
        $diagnosis = DB::table('diagnosis')->orderBy('namaDiagnosis')->get();
        return view('dokter.referensi', compact('obat', 'tindakan', 'diagnosis'));
    }
}
