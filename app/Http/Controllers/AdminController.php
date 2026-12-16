<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    private function petugas() { return Auth::user()->idPetugas; }

    public function dashboard()
    {
        $stat = DB::table('kunjungan')->select('statusKunjungan', DB::raw('count(*) n'))->groupBy('statusKunjungan')->pluck('n', 'statusKunjungan');
        $hariIni = DB::table('kunjungan as k')
            ->join('jadwal_praktik as j', 'j.idJadwal', '=', 'k.idJadwal')
            ->where(function ($q) {
                $q->whereDate('k.tanggalDaftar', today())
                  ->orWhereDate('j.tanggal', today());
            })
            ->where('k.statusKunjungan', '!=', 'DIBATALKAN')
            ->count();
        $tidakHadir = DB::table('kehadiran_dokter')->where('status', 'TIDAK_HADIR')->count();
        $pendapatanHariIni = (float) DB::table('pembayaran')->whereDate('tanggalPembayaran', today())->sum('jumlahDibayar');

        $jadwalHariIni = DB::table('jadwal_praktik as j')
            ->join('dokter as d', 'd.idDokter', '=', 'j.idDokter')
            ->leftJoin('kehadiran_dokter as h', 'h.idJadwal', '=', 'j.idJadwal')
            ->leftJoin('kunjungan as k', fn ($join) => $join->on('k.idJadwal', '=', 'j.idJadwal')->where('k.statusKunjungan', '!=', 'DIBATALKAN'))
            ->whereDate('j.tanggal', today())
            ->select('j.*', 'd.namaDokter', 'd.spesialisasi', 'h.status as statusKehadiran', DB::raw('COUNT(k.idKunjungan) as totalPasien'))
            ->groupBy('j.idJadwal', 'j.idDokter', 'j.tanggal', 'j.jamMulai', 'j.jamSelesai', 'j.created_at', 'j.updated_at', 'd.namaDokter', 'd.spesialisasi', 'h.status')
            ->orderBy('j.jamMulai')
            ->get();

        $stokKritis = DB::table('obat as o')
            ->leftJoin('stok_obat as s', 's.idObat', '=', 'o.idObat')
            ->whereRaw('COALESCE(s.jumlahStok, 0) <= 5')
            ->select('o.namaObat', 'o.satuan', DB::raw('COALESCE(s.jumlahStok, 0) as jumlahStok'))
            ->orderBy('jumlahStok')
            ->get();

        $rows = DB::table('kunjungan as k')->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')
            ->join('jadwal_praktik as j', 'j.idJadwal', '=', 'k.idJadwal')->join('dokter as d', 'd.idDokter', '=', 'j.idDokter')
            ->leftJoin('tagihan as t', 't.idKunjungan', '=', 'k.idKunjungan')
            ->select('k.*', 'p.nama', 'p.jenisKelamin', 'd.namaDokter', 'j.tanggal as tanggalJadwal', 't.statusTagihan', 't.totalBiaya')
            ->orderByDesc('k.idKunjungan')->get();
        return view('admin.dashboard', compact('stat', 'hariIni', 'tidakHadir', 'pendapatanHariIni', 'jadwalHariIni', 'stokKritis', 'rows'));
    }

    public function pendaftaran(Request $r)
    {
        $nik = $r->query('nik');
        $pasien = $nik ? \App\Models\Pasien::cariByNomorIdentitas($nik) : null;
        $jadwal = DB::table('jadwal_praktik as j')->join('dokter as d', 'd.idDokter', '=', 'j.idDokter')
            ->join('kehadiran_dokter as h', 'h.idJadwal', '=', 'j.idJadwal')
            ->where('j.tanggal', '>=', today()->toDateString())->where('h.status', 'HADIR')
            ->select('j.*', 'd.namaDokter', 'd.spesialisasi')->orderBy('j.tanggal')->get();
        $riwayat = $pasien
            ? DB::table('kunjungan as k')
                ->join('jadwal_praktik as j', 'j.idJadwal', '=', 'k.idJadwal')
                ->join('dokter as d', 'd.idDokter', '=', 'j.idDokter')
                ->where('k.idPasien', $pasien->idPasien)
                ->select('k.idKunjungan', 'k.tanggalDaftar', 'k.statusKunjungan', 'd.namaDokter', 'j.tanggal')
                ->orderByDesc('k.idKunjungan')
                ->get()
            : collect();
        $kepesertaan = $pasien
            ? DB::table('kepesertaan_asuransi as ks')
                ->join('asuransi as a', 'a.idAsuransi', '=', 'ks.idAsuransi')
                ->where('ks.idPasien', $pasien->idPasien)
                ->select('ks.*', 'a.namaPerusahaan', 'a.jenisAsuransi')
                ->get()
            : collect();
        $asuransi = DB::table('asuransi')->orderBy('namaPerusahaan')->get();
        $daftarPasien = DB::table('pasien as p')
            ->leftJoin('kunjungan as k', 'k.idPasien', '=', 'p.idPasien')
            ->select('p.idPasien', 'p.nomorIdentitas', 'p.nama', 'p.jenisKelamin', 'p.noTelepon', DB::raw('count(k.idKunjungan) as total_kunjungan'))
            ->groupBy('p.idPasien', 'p.nomorIdentitas', 'p.nama', 'p.jenisKelamin', 'p.noTelepon')
            ->orderBy('p.nama')
            ->get();
        return view('admin.pendaftaran', compact('nik', 'pasien', 'jadwal', 'riwayat', 'kepesertaan', 'asuransi', 'daftarPasien'));
    }

    public function simpanPasien(Request $r)
    {
        $d = $r->validate(['nomorIdentitas' => 'required|unique:pasien,nomorIdentitas', 'nama' => 'required', 'jenisKelamin' => 'required|in:L,P', 'tanggalLahir' => 'required|date', 'alamat' => 'required', 'noTelepon' => 'nullable']);
        DB::table('pasien')->insert($d + ['created_at' => now(), 'updated_at' => now()]);
        return redirect('/admin/pendaftaran?nik=' . $d['nomorIdentitas'])->with('ok', 'Pasien baru disimpan.');
    }

    public function simpanKepesertaan(Request $r)
    {
        $d = $r->validate([
            'idPasien' => 'required|exists:pasien,idPasien',
            'idAsuransi' => 'required|exists:asuransi,idAsuransi',
            'nomorPolis' => 'required|string|max:100',
        ]);
        $nik = DB::table('pasien')->where('idPasien', $d['idPasien'])->value('nomorIdentitas');
        DB::table('kepesertaan_asuransi')->insert($d + ['statusKepesertaan' => 'AKTIF', 'created_at' => now(), 'updated_at' => now()]);
        return redirect('/admin/pendaftaran?nik=' . $nik)->with('ok', 'Kepesertaan asuransi ditambahkan.');
    }

    public function toggleKepesertaan(int $id)
    {
        $kp = DB::table('kepesertaan_asuransi')->where('idKepesertaan', $id)->first();
        abort_unless($kp, 404);
        $baru = $kp->statusKepesertaan === 'AKTIF' ? 'NONAKTIF' : 'AKTIF';
        DB::table('kepesertaan_asuransi')->where('idKepesertaan', $id)->update(['statusKepesertaan' => $baru, 'updated_at' => now()]);
        return back()->with('ok', "Status kepesertaan asuransi diubah menjadi $baru.");
    }

    public function simpanKunjungan(Request $r)
    {
        $r->validate(['idPasien' => 'required|exists:pasien,idPasien', 'idJadwal' => 'required|exists:jadwal_praktik,idJadwal']);
        if (DB::table('kehadiran_dokter')->where('idJadwal', $r->idJadwal)->value('status') !== 'HADIR')
            return back()->withErrors('Dokter pada jadwal ini tidak hadir. Pilih jadwal lain.');
        if (DB::table('kunjungan')->where(['idPasien' => $r->idPasien, 'idJadwal' => $r->idJadwal])->where('statusKunjungan', '!=', 'DIBATALKAN')->exists())
            return back()->withErrors('Pasien sudah terdaftar pada jadwal ini.');
        $id = DB::table('kunjungan')->insertGetId(['idPasien' => $r->idPasien, 'idJadwal' => $r->idJadwal, 'tanggalDaftar' => now(),
            'statusKunjungan' => 'TERDAFTAR', 'keluhan' => $r->keluhan, 'created_at' => now(), 'updated_at' => now()]);
        return redirect('/admin')->with('ok', 'Kunjungan tersimpan. Nomor: K-' . str_pad($id, 4, '0', STR_PAD_LEFT));
    }

    public function batal(int $id, Request $r)
    {
        $r->validate(['alasan' => 'required']);
        $k = DB::table('kunjungan')->where('idKunjungan', $id)->first();
        $t = DB::table('tagihan')->where('idKunjungan', $id)->first();
        if (!$k || $k->statusKunjungan === 'DIBATALKAN' || ($t && $t->statusTagihan === 'DITUTUP'))
            return back()->withErrors('Kunjungan ini tidak bisa dibatalkan (sudah dibatalkan atau transaksi sudah ditutup).');
        DB::transaction(function () use ($id, $r, $t) {
            DB::table('kunjungan')->where('idKunjungan', $id)->update(['statusKunjungan' => 'DIBATALKAN', 'alasanPembatalan' => $r->alasan, 'updated_at' => now()]);
            if ($t) { // sudah ada biaya: tagihan disesuaikan, histori tidak dihapus
                $tn = DB::table('pembayaran')->where(['idTagihan' => $t->idTagihan, 'metodePembayaran' => 'TUNAI'])->sum('jumlahDibayar');
                DB::table('penyesuaian_tagihan')->insert(['idTagihan' => $t->idTagihan, 'selisihBiaya' => -$t->totalBiaya, 'jenis' => $tn > 0 ? 'REFUND' : 'LEBIH', 'waktu' => now(), 'alasan' => 'Pembatalan kunjungan: ' . $r->alasan, 'created_at' => now(), 'updated_at' => now()]);
                DB::table('tagihan')->where('idTagihan', $t->idTagihan)->update(['totalBiaya' => 0, 'ditanggungAsuransi' => 0, 'ditanggungPasien' => 0, 'statusTagihan' => 'LUNAS', 'updated_at' => now()]);
            }
        });
        return back()->with('ok', 'Kunjungan dibatalkan. Riwayat pendaftaran tetap tersimpan' . ($t ? ' dan tagihan disesuaikan.' : '.'));
    }

    public function jadwal()
    {
        $jadwal = DB::table('jadwal_praktik as j')->join('dokter as d', 'd.idDokter', '=', 'j.idDokter')
            ->join('kehadiran_dokter as h', 'h.idJadwal', '=', 'j.idJadwal')
            ->where('j.tanggal', '>=', today()->toDateString())->select('j.*', 'd.namaDokter', 'h.status')->orderBy('j.tanggal')->get();
        foreach ($jadwal as $j) {
            $j->kunjungan = DB::table('kunjungan as k')->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')
                ->where('k.idJadwal', $j->idJadwal)->whereIn('k.statusKunjungan', ['TERDAFTAR', 'DIPANGGIL'])->select('k.idKunjungan', 'p.nama')->get();
            $j->pengganti = $jadwal->filter(fn ($x) => $x->tanggal == $j->tanggal && $x->status == 'HADIR' && $x->idJadwal != $j->idJadwal);
        }
        $riwayat = DB::table('pemindahan_kunjungan as m')
            ->join('kunjungan as k', 'k.idKunjungan', '=', 'm.idKunjungan')
            ->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')
            ->join('jadwal_praktik as ja', 'ja.idJadwal', '=', 'm.idJadwalAsal')
            ->join('dokter as da', 'da.idDokter', '=', 'ja.idDokter')
            ->join('jadwal_praktik as jt', 'jt.idJadwal', '=', 'm.idJadwalTujuan')
            ->join('dokter as dt', 'dt.idDokter', '=', 'jt.idDokter')
            ->join('petugas as pt', 'pt.idPetugas', '=', 'm.idPetugas')
            ->select('m.*', 'p.nama', 'da.namaDokter as dokterAsal', 'dt.namaDokter as dokterTujuan', 'ja.jamMulai as jamAsal', 'jt.jamMulai as jamTujuan', 'pt.namaPetugas')
            ->orderByDesc('m.idPemindahan')->limit(10)->get();
        $dokter = DB::table('dokter')->orderBy('namaDokter')->get();
        return view('admin.jadwal', compact('jadwal', 'riwayat', 'dokter'));
    }

    public function simpanJadwal(Request $r)
    {
        $d = $r->validate([
            'idDokter' => 'required|exists:dokter,idDokter',
            'tanggal' => 'required|date',
            'jamMulai' => 'required',
            'jamSelesai' => 'required|after:jamMulai',
        ]);
        DB::transaction(function () use ($d) {
            $idJadwal = DB::table('jadwal_praktik')->insertGetId($d + ['created_at' => now(), 'updated_at' => now()]);
            DB::table('kehadiran_dokter')->insert(['idJadwal' => $idJadwal, 'status' => 'HADIR', 'waktuPembaruan' => now(), 'idPetugas' => $this->petugas(), 'created_at' => now(), 'updated_at' => now()]);
        });
        return back()->with('ok', 'Jadwal praktik baru ditambahkan dengan status HADIR.');
    }

    public function kehadiran(int $id, Request $r)
    {
        $r->validate(['status' => 'required|in:HADIR,TIDAK_HADIR']);
        \App\Models\KehadiranDokter::where('idJadwal', $id)->firstOrFail()->ubahStatus($r->status, $this->petugas());
        return back()->with('ok', 'Status kehadiran diubah menjadi ' . $r->status . '.');
    }

    public function pindah(Request $r)
    {
        $r->validate(['idKunjungan' => 'required', 'idJadwalTujuan' => 'required']);
        $k = DB::table('kunjungan')->where('idKunjungan', $r->idKunjungan)->first();
        $asal = DB::table('jadwal_praktik')->where('idJadwal', $k->idJadwal)->first();
        $tujuan = DB::table('jadwal_praktik')->where('idJadwal', $r->idJadwalTujuan)->first();
        if (!$tujuan || $tujuan->tanggal != $asal->tanggal || DB::table('kehadiran_dokter')->where('idJadwal', $tujuan->idJadwal)->value('status') !== 'HADIR')
            return back()->withErrors('Dokter pengganti harus berjadwal dan hadir pada hari yang sama.');
        DB::transaction(function () use ($k, $tujuan, $r) {
            DB::table('kunjungan')->where('idKunjungan', $k->idKunjungan)->update(['idJadwal' => $tujuan->idJadwal, 'updated_at' => now()]);
            DB::table('pemindahan_kunjungan')->insert(['idKunjungan' => $k->idKunjungan, 'idJadwalAsal' => $k->idJadwal, 'idJadwalTujuan' => $tujuan->idJadwal,
                'waktuPemindahan' => now(), 'alasan' => $r->alasan ?: 'Dokter tidak hadir', 'idPetugas' => $this->petugas(), 'created_at' => now(), 'updated_at' => now()]);
        });
        return back()->with('ok', 'Kunjungan dipindahkan dan riwayat pemindahan dicatat.');
    }

    public function master()
    {
        $dokter = DB::table('dokter')->orderBy('idDokter')->get();
        $pasien = DB::table('pasien as p')
            ->leftJoin('kunjungan as k', 'k.idPasien', '=', 'p.idPasien')
            ->select('p.idPasien', 'p.nomorIdentitas', 'p.nama', 'p.jenisKelamin', 'p.tanggalLahir', 'p.alamat', 'p.noTelepon', DB::raw('count(k.idKunjungan) as total_kunjungan'))
            ->groupBy('p.idPasien', 'p.nomorIdentitas', 'p.nama', 'p.jenisKelamin', 'p.tanggalLahir', 'p.alamat', 'p.noTelepon')
            ->orderBy('p.idPasien')
            ->get();
        $obat = DB::table('obat as o')
            ->leftJoin('stok_obat as s', 's.idObat', '=', 'o.idObat')
            ->select('o.*', 's.jumlahStok', 's.tanggalPembaruan')
            ->orderBy('o.idObat')
            ->get();
        $tindakan = DB::table('tindakan')->orderBy('idTindakan')->get();
        $diagnosis = DB::table('diagnosis')->orderBy('idDiagnosis')->get();
        $asuransi = DB::table('asuransi')->orderBy('idAsuransi')->get();

        return view('admin.master', compact('dokter', 'pasien', 'obat', 'tindakan', 'diagnosis', 'asuransi'));
    }

    public function simpanMaster(string $jenis, Request $r)
    {
        $now = now();
        switch ($jenis) {
            case 'dokter':
                $d = $r->validate(['namaDokter' => 'required|string', 'spesialisasi' => 'required|string', 'noTelepon' => 'nullable|string']);
                DB::table('dokter')->insert($d + ['created_at' => $now, 'updated_at' => $now]);
                return back()->with('ok', 'Dokter baru ditambahkan ke master.');
            case 'obat':
                $d = $r->validate(['namaObat' => 'required|string', 'satuan' => 'required|string', 'hargaSatuan' => 'required|numeric|min:0', 'stokAwal' => 'required|integer|min:0']);
                DB::transaction(function () use ($d, $now) {
                    $idObat = DB::table('obat')->insertGetId(['namaObat' => $d['namaObat'], 'satuan' => $d['satuan'], 'hargaSatuan' => $d['hargaSatuan'], 'created_at' => $now, 'updated_at' => $now]);
                    DB::table('stok_obat')->insert(['idObat' => $idObat, 'jumlahStok' => $d['stokAwal'], 'tanggalPembaruan' => $now, 'created_at' => $now, 'updated_at' => $now]);
                });
                return back()->with('ok', 'Obat baru & stok awal ditambahkan.');
            case 'tindakan':
                $d = $r->validate(['namaTindakan' => 'required|string', 'biayaStandar' => 'required|numeric|min:0']);
                DB::table('tindakan')->insert($d + ['created_at' => $now, 'updated_at' => $now]);
                return back()->with('ok', 'Tindakan baru ditambahkan ke master.');
            case 'diagnosis':
                $d = $r->validate(['namaDiagnosis' => 'required|string', 'deskripsi' => 'nullable|string']);
                DB::table('diagnosis')->insert($d + ['created_at' => $now, 'updated_at' => $now]);
                return back()->with('ok', 'Diagnosis baru ditambahkan ke master.');
            case 'asuransi':
                $d = $r->validate(['namaPerusahaan' => 'required|string', 'jenisAsuransi' => 'required|in:Pemerintah,Swasta']);
                DB::table('asuransi')->insert($d + ['created_at' => $now, 'updated_at' => $now]);
                return back()->with('ok', 'Perusahaan asuransi baru ditambahkan ke master.');
            default:
                abort(404);
        }
    }

    private function buildLaporanData(Request $r): array
    {
        $dari = $r->query('dari');
        $sampai = $r->query('sampai');
        $status = $r->query('status');
        $idDokter = $r->query('idDokter');
        $jk = $r->query('jk');

        $kunjunganQuery = DB::table('kunjungan as k')
            ->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')
            ->join('jadwal_praktik as j', 'j.idJadwal', '=', 'k.idJadwal')
            ->join('dokter as d', 'd.idDokter', '=', 'j.idDokter')
            ->leftJoin('tagihan as t', 't.idKunjungan', '=', 'k.idKunjungan');

        if ($dari) $kunjunganQuery->whereDate('j.tanggal', '>=', $dari);
        if ($sampai) $kunjunganQuery->whereDate('j.tanggal', '<=', $sampai);
        if ($status) $kunjunganQuery->where('k.statusKunjungan', $status);
        if ($idDokter) $kunjunganQuery->where('d.idDokter', $idDokter);
        if ($jk) $kunjunganQuery->where('p.jenisKelamin', $jk);

        $detailKunjungan = $kunjunganQuery
            ->select(
                'k.idKunjungan', 'k.statusKunjungan', 'k.keluhan', 'k.hasilPemeriksaan', 'k.catatanTambahan', 'k.alasanPembatalan',
                'j.tanggal', 'p.idPasien', 'p.nama as namaPasien', 'p.jenisKelamin', 'd.namaDokter',
                't.idTagihan', 't.totalBiaya', 't.ditanggungAsuransi', 't.ditanggungPasien', 't.statusTagihan'
            )
            ->orderByDesc('k.idKunjungan')
            ->get();

        foreach ($detailKunjungan as $dk) {
            if ($dk->idTagihan) {
                $metode = DB::table('pembayaran')->where('idTagihan', $dk->idTagihan)->distinct()->pluck('metodePembayaran')->toArray();
                $dk->metodeLunas = count($metode) ? implode(' + ', $metode) : '-';
            } else {
                $dk->metodeLunas = '-';
            }
            $dk->diagnosis_list = DB::table('detail_diagnosis as dd')
                ->join('diagnosis as g', 'g.idDiagnosis', '=', 'dd.idDiagnosis')
                ->where('dd.idKunjungan', $dk->idKunjungan)
                ->pluck('g.namaDiagnosis')->implode(', ');
            $dk->tindakan_list = DB::table('detail_tindakan as dt')
                ->join('tindakan as tk', 'tk.idTindakan', '=', 'dt.idTindakan')
                ->where('dt.idKunjungan', $dk->idKunjungan)
                ->select('tk.namaTindakan', 'dt.jumlah')
                ->get()->map(fn ($x) => "{$x->namaTindakan} ({$x->jumlah}x)")->implode(', ');
            $dk->obat_list = DB::table('resep as rs')
                ->join('detail_resep as dr', 'dr.idResep', '=', 'rs.idResep')
                ->join('obat as o', 'o.idObat', '=', 'dr.idObat')
                ->where('rs.idKunjungan', $dk->idKunjungan)
                ->select('o.namaObat', 'dr.jumlah', 'dr.statusPenebusan')
                ->get()->map(fn ($x) => "{$x->namaObat} ({$x->jumlah}) [{$x->statusPenebusan}]")->implode(', ');
        }

        $ringkas = [
            'pasien' => DB::table('pasien')->count(),
            'pasienL' => DB::table('pasien')->where('jenisKelamin', 'L')->count(),
            'pasienP' => DB::table('pasien')->where('jenisKelamin', 'P')->count(),
            'dokter' => DB::table('dokter')->count(),
            'kunjungan' => $detailKunjungan->count(),
            'hariIni' => DB::table('kunjungan as k')->join('jadwal_praktik as j', 'j.idJadwal', '=', 'k.idJadwal')
                ->where(fn ($q) => $q->whereDate('k.tanggalDaftar', today())->orWhereDate('j.tanggal', today()))
                ->where('k.statusKunjungan', '!=', 'DIBATALKAN')->count(),
            'selesai' => $detailKunjungan->where('statusKunjungan', 'SELESAI')->count(),
            'dibatalkan' => $detailKunjungan->where('statusKunjungan', 'DIBATALKAN')->count(),
            'totalBiaya' => (float) $detailKunjungan->sum('totalBiaya'),
            'asuransi' => (float) $detailKunjungan->sum('ditanggungAsuransi'),
            'tunai' => (float) DB::table('pembayaran')->where('metodePembayaran', 'TUNAI')
                ->when($dari, fn ($q) => $q->whereDate('tanggalPembayaran', '>=', $dari))
                ->when($sampai, fn ($q) => $q->whereDate('tanggalPembayaran', '<=', $sampai))
                ->sum('jumlahDibayar'),
            'penghasilanHariIni' => (float) DB::table('pembayaran')->whereDate('tanggalPembayaran', today())->sum('jumlahDibayar'),
            'penghasilanKemarin' => (float) DB::table('pembayaran')->whereDate('tanggalPembayaran', today()->subDay())->sum('jumlahDibayar'),
        ];

        $rekapDokter = DB::table('dokter as d')
            ->leftJoin('jadwal_praktik as j', 'j.idDokter', '=', 'd.idDokter')
            ->leftJoin('kunjungan as k', 'k.idJadwal', '=', 'j.idJadwal')
            ->when($dari, fn ($q) => $q->whereDate('j.tanggal', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('j.tanggal', '<=', $sampai))
            ->selectRaw(
                "d.idDokter, d.namaDokter, d.spesialisasi, " .
                "COUNT(CASE WHEN k.statusKunjungan != 'DIBATALKAN' THEN 1 END) as total_pasien, " .
                "COUNT(CASE WHEN k.statusKunjungan = 'SELESAI' THEN 1 END) as selesai, " .
                "COUNT(CASE WHEN k.statusKunjungan = 'DIBATALKAN' THEN 1 END) as batal, " .
                "COUNT(CASE WHEN k.statusKunjungan != 'DIBATALKAN' AND DATE(j.tanggal) = ? THEN 1 END) as hari_ini",
                [today()->toDateString()]
            )
            ->groupBy('d.idDokter', 'd.namaDokter', 'd.spesialisasi')
            ->orderBy('d.idDokter')
            ->get();

        $penghasilanHarian = DB::table('pembayaran')
            ->when($dari, fn ($q) => $q->whereDate('tanggalPembayaran', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('tanggalPembayaran', '<=', $sampai))
            ->selectRaw(
                "DATE(tanggalPembayaran) as tanggal, " .
                "SUM(CASE WHEN metodePembayaran = 'TUNAI' THEN jumlahDibayar ELSE 0 END) as tunai, " .
                "SUM(CASE WHEN metodePembayaran = 'ASURANSI' THEN jumlahDibayar ELSE 0 END) as asuransi, " .
                "SUM(jumlahDibayar) as total, COUNT(*) as transaksi"
            )
            ->groupByRaw('DATE(tanggalPembayaran)')
            ->orderByDesc('tanggal')
            ->get();

        $riwayatPindah = DB::table('pemindahan_kunjungan as m')
            ->join('kunjungan as k', 'k.idKunjungan', '=', 'm.idKunjungan')
            ->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')
            ->join('jadwal_praktik as ja', 'ja.idJadwal', '=', 'm.idJadwalAsal')
            ->join('dokter as da', 'da.idDokter', '=', 'ja.idDokter')
            ->join('jadwal_praktik as jt', 'jt.idJadwal', '=', 'm.idJadwalTujuan')
            ->join('dokter as dt', 'dt.idDokter', '=', 'jt.idDokter')
            ->join('petugas as pt', 'pt.idPetugas', '=', 'm.idPetugas')
            ->select('m.*', 'p.nama as namaPasien', 'pt.namaPetugas', 'da.namaDokter as dokterAsal', 'dt.namaDokter as dokterTujuan')
            ->orderByDesc('m.idPemindahan')
            ->get();

        $riwayatDx = DB::table('riwayat_diagnosis as r')
            ->join('detail_diagnosis as dd', 'dd.idDetailDiagnosis', '=', 'r.idDetailDiagnosis')
            ->join('kunjungan as k', 'k.idKunjungan', '=', 'dd.idKunjungan')
            ->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')
            ->select('r.*', 'k.idKunjungan', 'p.nama as namaPasien')
            ->orderByDesc('r.idRiwayat')
            ->get();

        $riwayatSesuai = DB::table('penyesuaian_tagihan as pn')
            ->join('tagihan as t', 't.idTagihan', '=', 'pn.idTagihan')
            ->join('kunjungan as k', 'k.idKunjungan', '=', 't.idKunjungan')
            ->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')
            ->select('pn.*', 'k.idKunjungan', 'p.nama as namaPasien')
            ->orderByDesc('pn.idPenyesuaian')
            ->get();

        $resepLaporan = DB::table('resep as rs')
            ->join('kunjungan as k', 'k.idKunjungan', '=', 'rs.idKunjungan')
            ->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')
            ->select('rs.*', 'p.nama as namaPasien')
            ->orderByDesc('rs.idResep')
            ->get();

        $dokterList = DB::table('dokter')->orderBy('namaDokter')->get();
        $filter = compact('dari', 'sampai', 'status', 'idDokter', 'jk');

        return compact(
            'ringkas', 'rekapDokter', 'penghasilanHarian', 'detailKunjungan',
            'riwayatPindah', 'riwayatDx', 'riwayatSesuai', 'resepLaporan', 'dokterList', 'filter'
        );
    }

    public function laporan(Request $r)
    {
        return view('admin.laporan', $this->buildLaporanData($r));
    }

    public function exportLaporan(Request $r)
    {
        $data = $this->buildLaporanData($r);
        $filename = 'laporan-klinik-' . now()->format('Y-m-d') . '.xls';
        return response()
            ->view('admin.laporan_excel', $data)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function rekamMedis(int $idPasien)
    {
        return view('rekam_medis', \App\Models\Pasien::rekamMedisLengkap($idPasien) + ['backUrl' => '/admin/master']);
    }

    public function pemindahan(Request $r)
    {
        $dari = $r->query('dari');
        $sampai = $r->query('sampai');
        $riwayat = DB::table('pemindahan_kunjungan as m')
            ->join('kunjungan as k', 'k.idKunjungan', '=', 'm.idKunjungan')
            ->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')
            ->join('jadwal_praktik as ja', 'ja.idJadwal', '=', 'm.idJadwalAsal')
            ->join('dokter as da', 'da.idDokter', '=', 'ja.idDokter')
            ->join('jadwal_praktik as jt', 'jt.idJadwal', '=', 'm.idJadwalTujuan')
            ->join('dokter as dt', 'dt.idDokter', '=', 'jt.idDokter')
            ->join('petugas as pt', 'pt.idPetugas', '=', 'm.idPetugas')
            ->when($dari, fn ($q) => $q->whereDate('m.waktuPemindahan', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('m.waktuPemindahan', '<=', $sampai))
            ->select('m.*', 'k.statusKunjungan', 'p.nama as namaPasien', 'p.nomorIdentitas', 'pt.namaPetugas', 'da.namaDokter as dokterAsal', 'dt.namaDokter as dokterTujuan', 'ja.jamMulai as jamAsal', 'jt.jamMulai as jamTujuan')
            ->orderByDesc('m.idPemindahan')
            ->get();
        return view('admin.pemindahan', compact('riwayat', 'dari', 'sampai'));
    }
}
