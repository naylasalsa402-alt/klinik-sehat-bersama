<?php
namespace App\Http\Controllers;

use App\Services\SistemAsuransi;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    const DAFTAR = 20000;
    const PERIKSA = 50000;

    public function index()
    {
        $rows = DB::table('kunjungan as k')->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')
            ->join('jadwal_praktik as j', 'j.idJadwal', '=', 'k.idJadwal')
            ->join('dokter as d', 'd.idDokter', '=', 'j.idDokter')
            ->leftJoin('tagihan as t', 't.idKunjungan', '=', 'k.idKunjungan')->where('k.statusKunjungan', 'SELESAI')
            ->select('k.idKunjungan', 'k.idPasien', 'p.nama', 'p.jenisKelamin', 'j.tanggal', 'd.namaDokter', 't.idTagihan', 't.totalBiaya', 't.ditanggungAsuransi', 't.ditanggungPasien', 't.statusTagihan')
            ->orderByDesc('k.idKunjungan')->get();

        foreach ($rows as $r) {
            $r->asuransi_list = DB::table('kepesertaan_asuransi as ks')
                ->join('asuransi as a', 'a.idAsuransi', '=', 'ks.idAsuransi')
                ->where(['ks.idPasien' => $r->idPasien, 'ks.statusKepesertaan' => 'AKTIF'])
                ->pluck('a.namaPerusahaan');
            $r->metode_lunas = $r->idTagihan
                ? implode(' + ', DB::table('pembayaran')->where('idTagihan', $r->idTagihan)->distinct()->pluck('metodePembayaran')->toArray())
                : '';
        }

        $ringkas = [
            'total' => (float) DB::table('tagihan')->sum('totalBiaya'),
            'asuransi' => (float) DB::table('tagihan')->sum('ditanggungAsuransi'),
            'tunai' => (float) DB::table('pembayaran')->where('metodePembayaran', 'TUNAI')->sum('jumlahDibayar'),
            'hariIni' => (float) DB::table('pembayaran')->whereDate('tanggalPembayaran', today())->sum('jumlahDibayar'),
            'kemarin' => (float) DB::table('pembayaran')->whereDate('tanggalPembayaran', today()->subDay())->sum('jumlahDibayar'),
            'belumLunas' => DB::table('tagihan')->where('statusTagihan', 'BELUM_LUNAS')->count(),
            'ditutup' => DB::table('tagihan')->where('statusTagihan', 'DITUTUP')->count(),
        ];

        $riwayatBayar = DB::table('pembayaran as b')
            ->join('tagihan as t', 't.idTagihan', '=', 'b.idTagihan')
            ->join('kunjungan as k', 'k.idKunjungan', '=', 't.idKunjungan')
            ->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')
            ->select('b.*', 'k.idKunjungan', 'p.nama')
            ->orderByDesc('b.idPembayaran')->limit(10)->get();

        $riwayatKlaim = DB::table('klaim_asuransi as c')
            ->join('tagihan as t', 't.idTagihan', '=', 'c.idTagihan')
            ->join('kunjungan as k', 'k.idKunjungan', '=', 't.idKunjungan')
            ->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')
            ->join('kepesertaan_asuransi as ks', 'ks.idKepesertaan', '=', 'c.idKepesertaan')
            ->join('asuransi as a', 'a.idAsuransi', '=', 'ks.idAsuransi')
            ->select('c.*', 'k.idKunjungan', 'p.nama', 'a.namaPerusahaan')
            ->orderByDesc('c.idKlaim')->limit(10)->get();

        return view('kasir.index', compact('rows', 'ringkas', 'riwayatBayar', 'riwayatKlaim'));
    }

    private function komponen(int $kid)
    {
        $r = [['PENDAFTARAN', null, 'Biaya pendaftaran', 1, config('klinik.biaya_pendaftaran')], ['PEMERIKSAAN', null, 'Pemeriksaan dokter', 1, config('klinik.biaya_pemeriksaan')]];
        foreach (DB::table('detail_tindakan as dt')->join('tindakan as t', 't.idTindakan', '=', 'dt.idTindakan')->where('dt.idKunjungan', $kid)->select('dt.*', 't.namaTindakan')->get() as $x)
            $r[] = ['TINDAKAN', $x->idTindakan, $x->namaTindakan, $x->jumlah, $x->biayaSaatDilakukan * $x->jumlah];
        foreach (DB::table('resep as rs')->join('detail_resep as dr', 'dr.idResep', '=', 'rs.idResep')->join('obat as o', 'o.idObat', '=', 'dr.idObat')->where('rs.idKunjungan', $kid)->select('dr.*', 'o.namaObat')->get() as $x)
            $r[] = ['OBAT', $x->idObat, $x->namaObat, $x->jumlah, $x->hargaSaatDiresepkan * $x->jumlah];
        return $r;
    }

    public function buatTagihan(int $kid)
    {
        if (DB::table('tagihan')->where('idKunjungan', $kid)->exists()) return back()->withErrors('Tagihan sudah dibuat.');
        $kom = $this->komponen($kid);
        $total = array_sum(array_column($kom, 4));
        $id = DB::transaction(function () use ($kid, $kom, $total) {
            $id = DB::table('tagihan')->insertGetId(['idKunjungan' => $kid, 'totalBiaya' => $total, 'ditanggungAsuransi' => 0, 'ditanggungPasien' => $total, 'statusTagihan' => 'BELUM_LUNAS', 'created_at' => now(), 'updated_at' => now()]);
            foreach ($kom as $c) DB::table('detail_tagihan')->insert(['idTagihan' => $id, 'jenisBiaya' => $c[0], 'referensiBiaya' => $c[1], 'deskripsi' => $c[2], 'jumlah' => $c[3], 'subtotal' => $c[4], 'created_at' => now(), 'updated_at' => now()]);
            return $id;
        });
        return redirect("/kasir/tagihan/$id")->with('ok', 'Tagihan dihitung dari 4 komponen biaya.');
    }

    private function ringkas(int $id)
    {
        $t = DB::table('tagihan')->where('idTagihan', $id)->first();
        $as = (float) DB::table('klaim_asuransi')->where('idTagihan', $id)->sum('nominalDisetujui');
        $tn = (float) DB::table('pembayaran')->where(['idTagihan' => $id, 'metodePembayaran' => 'TUNAI'])->sum('jumlahDibayar');
        $pasien = max(0, $t->totalBiaya - $as);
        return ['t' => $t, 'as' => $as, 'tn' => $tn, 'pasien' => $pasien, 'sisa' => $pasien - $tn];
    }

    private function sinkron(int $id)
    {
        $h = $this->ringkas($id);
        $status = $h['sisa'] <= 0 ? ($h['t']->statusTagihan == 'DITUTUP' ? 'DITUTUP' : 'LUNAS') : 'BELUM_LUNAS';
        DB::table('tagihan')->where('idTagihan', $id)->update(['ditanggungAsuransi' => $h['as'], 'ditanggungPasien' => $h['pasien'], 'statusTagihan' => $status, 'updated_at' => now()]);
    }

    public function tagihan(int $id)
    {
        $h = $this->ringkas($id);
        $t = $h['t'];
        $k = DB::table('kunjungan as k')->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')->where('k.idKunjungan', $t->idKunjungan)->select('k.*', 'p.nama')->first();
        $detail = DB::table('detail_tagihan')->where('idTagihan', $id)->get();
        foreach ($detail as $d) $d->disetujui = (float) DB::table('detail_klaim')->where('idDetailTagihan', $d->idDetailTagihan)->sum('nominalDisetujui');
        $klaim = DB::table('klaim_asuransi as c')->join('kepesertaan_asuransi as ks', 'ks.idKepesertaan', '=', 'c.idKepesertaan')->join('asuransi as a', 'a.idAsuransi', '=', 'ks.idAsuransi')->where('c.idTagihan', $id)->select('c.*', 'a.namaPerusahaan')->get();
        $bayar = DB::table('pembayaran')->where('idTagihan', $id)->get();
        $sesuai = DB::table('penyesuaian_tagihan')->where('idTagihan', $id)->get();
        $peserta = DB::table('kepesertaan_asuransi as ks')->join('asuransi as a', 'a.idAsuransi', '=', 'ks.idAsuransi')->where(['ks.idPasien' => $k->idPasien, 'ks.statusKepesertaan' => 'AKTIF'])->select('ks.*', 'a.namaPerusahaan')->get();
        $resepInfo = DB::table('resep')->where('idKunjungan', $t->idKunjungan)->first();
        $totalSekarang = (float) array_sum(array_column($this->komponen($t->idKunjungan), 4));
        $perluHitungUlang = $t->statusTagihan !== 'DITUTUP' && abs($totalSekarang - (float) $t->totalBiaya) >= 0.01;
        return view('kasir.tagihan', compact('h', 't', 'k', 'detail', 'klaim', 'bayar', 'sesuai', 'peserta', 'resepInfo', 'totalSekarang', 'perluHitungUlang'));
    }

    public function kwitansi(int $id)
    {
        $h = $this->ringkas($id);
        $t = $h['t'];
        $k = DB::table('kunjungan as k')
            ->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')
            ->join('jadwal_praktik as j', 'j.idJadwal', '=', 'k.idJadwal')
            ->join('dokter as d', 'd.idDokter', '=', 'j.idDokter')
            ->where('k.idKunjungan', $t->idKunjungan)
            ->select('k.*', 'p.nama', 'p.nomorIdentitas', 'p.jenisKelamin', 'p.alamat', 'j.tanggal', 'd.namaDokter', 'd.spesialisasi')
            ->first();
        $detail = DB::table('detail_tagihan')->where('idTagihan', $id)->get();
        foreach ($detail as $d) {
            $d->disetujui = (float) DB::table('detail_klaim')->where('idDetailTagihan', $d->idDetailTagihan)->sum('nominalDisetujui');
        }
        $klaim = DB::table('klaim_asuransi as c')
            ->join('kepesertaan_asuransi as ks', 'ks.idKepesertaan', '=', 'c.idKepesertaan')
            ->join('asuransi as a', 'a.idAsuransi', '=', 'ks.idAsuransi')
            ->where('c.idTagihan', $id)
            ->select('c.*', 'a.namaPerusahaan', 'ks.nomorPolis')
            ->get();
        $bayar = DB::table('pembayaran')->where('idTagihan', $id)->get();
        return view('kasir.kwitansi', compact('h', 't', 'k', 'detail', 'klaim', 'bayar'));
    }

    public function tunai(int $id, Request $r)
    {
        $r->validate(['jumlah' => 'required|numeric|min:1']);
        $h = $this->ringkas($id);
        if ($h['t']->statusTagihan === 'DITUTUP') return back()->withErrors('Transaksi sudah ditutup.');
        if ($h['sisa'] <= 0) return back()->withErrors('Tagihan sudah lunas.');
        if (abs((float) $r->jumlah - (float) $h['sisa']) > 0.01) {
            return back()->withErrors('Pembayaran tunai harus lunas sekaligus sesuai sisa tagihan (tidak boleh mencicil).');
        }
        DB::table('pembayaran')->insert(['idTagihan' => $id, 'metodePembayaran' => 'TUNAI', 'jumlahDibayar' => $r->jumlah, 'statusPembayaran' => 'LUNAS', 'tanggalPembayaran' => now(), 'created_at' => now(), 'updated_at' => now()]);
        $this->sinkron($id);
        return back()->with('ok', 'Pembayaran tunai dicatat.');
    }

    public function klaim(int $id)
    {
        $t = DB::table('tagihan')->where('idTagihan', $id)->first();
        if ($t->statusTagihan === 'DITUTUP') return back()->withErrors('Transaksi sudah ditutup.');
        $idPasien = DB::table('kunjungan')->where('idKunjungan', $t->idKunjungan)->value('idPasien');
        $dipakai = DB::table('klaim_asuransi')->where('idTagihan', $id)->pluck('idKepesertaan');
        $peserta = DB::table('kepesertaan_asuransi as ks')->join('asuransi as a', 'a.idAsuransi', '=', 'ks.idAsuransi')
            ->where(['ks.idPasien' => $idPasien, 'ks.statusKepesertaan' => 'AKTIF'])->whereNotIn('ks.idKepesertaan', $dipakai)
            ->select('ks.*', 'a.jenisAsuransi', 'a.namaPerusahaan')->orderBy('ks.idKepesertaan')->get();
        if ($peserta->isEmpty()) return back()->withErrors('Tidak ada kepesertaan asuransi aktif yang belum dipakai untuk tagihan ini.');
        $pesan = [];
        // Klaim berurutan: sisa biaya setelah klaim pertama diajukan ke asuransi berikutnya
        foreach ($peserta as $ps) {
            $diajukan = $disetujui = 0;
            $baris = [];
            foreach (DB::table('detail_tagihan')->where('idTagihan', $id)->get() as $d) {
                $sisa = $d->subtotal - DB::table('detail_klaim')->where('idDetailTagihan', $d->idDetailTagihan)->sum('nominalDisetujui');
                if ($sisa <= 0) continue;
                $ok = SistemAsuransi::putuskan($ps->jenisAsuransi, $d->jenisBiaya, $sisa);
                $diajukan += $sisa; $disetujui += $ok;
                $baris[] = [$d->idDetailTagihan, $sisa, $ok];
            }
            if (!$baris) break;
            $status = $disetujui <= 0 ? 'DITOLAK' : ($disetujui >= $diajukan ? 'DISETUJUI' : 'SEBAGIAN');
            DB::transaction(function () use ($id, $ps, $diajukan, $disetujui, $status, $baris) {
                $kl = DB::table('klaim_asuransi')->insertGetId(['idTagihan' => $id, 'idKepesertaan' => $ps->idKepesertaan, 'nominalDiajukan' => $diajukan, 'nominalDisetujui' => $disetujui, 'statusKlaim' => $status, 'tanggalPengajuan' => now(), 'tanggalKeputusan' => now(), 'created_at' => now(), 'updated_at' => now()]);
                foreach ($baris as [$dt, $sisa, $ok]) DB::table('detail_klaim')->insert(['idKlaim' => $kl, 'idDetailTagihan' => $dt, 'nominalDiajukan' => $sisa, 'nominalDisetujui' => $ok, 'statusKlaim' => $ok > 0 ? 'DISETUJUI' : 'DITOLAK', 'created_at' => now(), 'updated_at' => now()]);
                if ($disetujui > 0) DB::table('pembayaran')->insert(['idTagihan' => $id, 'metodePembayaran' => 'ASURANSI', 'jumlahDibayar' => $disetujui, 'statusPembayaran' => 'LUNAS', 'tanggalPembayaran' => now(), 'created_at' => now(), 'updated_at' => now()]);
            });
            $pesan[] = $ps->namaPerusahaan . ' ' . $status . ' Rp ' . number_format($disetujui, 0, ',', '.');
        }
        $this->sinkron($id);
        return back()->with('ok', 'Klaim diproses berurutan: ' . implode('; ', $pesan) . '. Selisih yang tidak ditanggung menjadi tanggungan pasien (belum lunas sampai dibayar).');
    }

    public function hitungUlang(int $id)
    {
        $t = DB::table('tagihan')->where('idTagihan', $id)->first();
        if ($t->statusTagihan === 'DITUTUP') return back()->withErrors('Transaksi sudah ditutup.');
        $komponen = $this->komponen($t->idKunjungan);
        $baru = array_sum(array_column($komponen, 4));
        $selisih = $baru - $t->totalBiaya;
        if (abs($selisih) < 0.01) return back()->with('ok', 'Tidak ada perubahan biaya. Tagihan dipertahankan.');
        $tn = $this->ringkas($id)['tn'];
        $jenis = $selisih > 0 ? 'KURANG' : ($tn > 0 ? 'REFUND' : 'LEBIH');
        DB::transaction(function () use ($id, $komponen, $baru, $selisih, $jenis) {
            foreach ($komponen as $c) {
                $exists = DB::table('detail_tagihan')
                    ->where(['idTagihan' => $id, 'jenisBiaya' => $c[0], 'referensiBiaya' => $c[1], 'subtotal' => $c[4]])
                    ->exists();
                if (!$exists) {
                    DB::table('detail_tagihan')->insert([
                        'idTagihan' => $id, 'jenisBiaya' => $c[0], 'referensiBiaya' => $c[1],
                        'deskripsi' => $c[2], 'jumlah' => $c[3], 'subtotal' => $c[4],
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
            }
            DB::table('penyesuaian_tagihan')->insert(['idTagihan' => $id, 'selisihBiaya' => $selisih, 'jenis' => $jenis, 'waktu' => now(), 'alasan' => 'Perubahan diagnosis/tindakan setelah tagihan dibuat', 'created_at' => now(), 'updated_at' => now()]);
            DB::table('tagihan')->where('idTagihan', $id)->update(['totalBiaya' => $baru, 'statusTagihan' => 'BELUM_LUNAS', 'updated_at' => now()]);
        });
        $this->sinkron($id);
        return back()->with('ok', "Penyesuaian tagihan dibuat ($jenis, selisih Rp " . number_format($selisih, 0, ',', '.') . '). Tagihan awal tidak dihapus.');
    }

    public function tutup(int $id)
    {
        $h = $this->ringkas($id);
        if ($h['t']->statusTagihan === 'DITUTUP') return back()->withErrors('Transaksi sudah ditutup.');
        if ($h['sisa'] > 0) return back()->withErrors('Transaksi belum bisa ditutup: masih ada biaya yang belum lunas.');
        DB::table('tagihan')->where('idTagihan', $id)->update(['statusTagihan' => 'DITUTUP', 'updated_at' => now()]);
        return redirect('/kasir')->with('ok', 'Transaksi ditutup.');
    }

    public function resep()
    {
        $rows = DB::table('resep as rs')->join('kunjungan as k', 'k.idKunjungan', '=', 'rs.idKunjungan')->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')
            ->leftJoin('tagihan as t', 't.idKunjungan', '=', 'k.idKunjungan')
            ->join('detail_resep as dr', 'dr.idResep', '=', 'rs.idResep')->join('obat as o', 'o.idObat', '=', 'dr.idObat')->leftJoin('stok_obat as s', 's.idObat', '=', 'o.idObat')
            ->select('rs.idResep', 'rs.statusResep', 'p.nama', 't.idTagihan', 't.statusTagihan', 'dr.*', 'o.namaObat', 's.jumlahStok')->orderByDesc('rs.idResep')->get()->groupBy('idResep');
        return view('kasir.penebusan', compact('rows'));
    }

    public function stok()
    {
        $obat = DB::table('obat as o')->leftJoin('stok_obat as s', 's.idObat', '=', 'o.idObat')
            ->select('o.*', 's.jumlahStok', 's.tanggalPembaruan')
            ->orderBy('o.idObat')->get();
        $ringkasStok = [
            'totalJenis' => $obat->count(),
            'aman' => $obat->filter(fn ($o) => ($o->jumlahStok ?? 0) > 5)->count(),
            'menipis' => $obat->filter(fn ($o) => ($o->jumlahStok ?? 0) > 0 && ($o->jumlahStok ?? 0) <= 5)->count(),
            'habis' => $obat->filter(fn ($o) => ($o->jumlahStok ?? 0) <= 0)->count(),
        ];
        return view('kasir.stok', compact('obat', 'ringkasStok'));
    }

    public function tambahStok(Request $r)
    {
        $d = $r->validate(['idObat' => 'required|exists:obat,idObat', 'jumlah' => 'required|integer|min:1']);
        $stok = \App\Models\StokObat::firstOrCreate(['idObat' => $d['idObat']], ['jumlahStok' => 0]);
        $stok->increment('jumlahStok', $d['jumlah'], ['tanggalPembaruan' => now()]);
        return back()->with('ok', 'Stok obat berhasil ditambahkan.');
    }

    public function tebus(int $idDetail)
    {
        $d = DB::table('detail_resep')->where('idDetailResep', $idDetail)->first();
        $stok = (int) DB::table('stok_obat')->where('idObat', $d->idObat)->value('jumlahStok');
        if ($d->statusPenebusan == 'DITEBUS') return back()->withErrors('Obat sudah ditebus.');
        if ($stok < $d->jumlah) return back()->withErrors("Stok tidak cukup (tersedia $stok). Resep tetap BELUM_DITEBUS.");
        DB::transaction(function () use ($d, $idDetail) {
            \App\Models\StokObat::where('idObat', $d->idObat)->firstOrFail()->kurangiStok($d->jumlah);
            DB::table('detail_resep')->where('idDetailResep', $idDetail)->update(['statusPenebusan' => 'DITEBUS', 'updated_at' => now()]);
            $semua = DB::table('detail_resep')->where('idResep', $d->idResep)->count();
            $sudah = DB::table('detail_resep')->where(['idResep' => $d->idResep, 'statusPenebusan' => 'DITEBUS'])->count();
            DB::table('resep')->where('idResep', $d->idResep)->update(['statusResep' => $sudah == $semua ? 'DITEBUS' : 'SEBAGIAN', 'updated_at' => now()]);
        });
        return back()->with('ok', 'Obat diserahkan dan stok dikurangi.');
    }

    public function klaimList()
    {
        $klaim = DB::table('klaim_asuransi as c')
            ->join('tagihan as t', 't.idTagihan', '=', 'c.idTagihan')
            ->join('kunjungan as k', 'k.idKunjungan', '=', 't.idKunjungan')
            ->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')
            ->join('kepesertaan_asuransi as ks', 'ks.idKepesertaan', '=', 'c.idKepesertaan')
            ->join('asuransi as a', 'a.idAsuransi', '=', 'ks.idAsuransi')
            ->select('c.*', 'k.idKunjungan', 'p.nama as namaPasien', 'a.namaPerusahaan', 'a.jenisAsuransi', 'ks.nomorPolis', 't.statusTagihan')
            ->orderByDesc('c.idKlaim')
            ->get();

        foreach ($klaim as $c) {
            $c->komponen = DB::table('detail_klaim as dk')
                ->join('detail_tagihan as dt', 'dt.idDetailTagihan', '=', 'dk.idDetailTagihan')
                ->where('dk.idKlaim', $c->idKlaim)
                ->select('dk.*', 'dt.jenisBiaya', 'dt.deskripsi')
                ->get();
        }

        return view('kasir.klaim', compact('klaim'));
    }

    public function pendapatan(Request $r)
    {
        $dari = $r->query('dari');
        $sampai = $r->query('sampai');

        $harian = DB::table('pembayaran')
            ->when($dari, fn ($q) => $q->whereDate('tanggalPembayaran', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('tanggalPembayaran', '<=', $sampai))
            ->selectRaw(
                "DATE(tanggalPembayaran) as tanggal, COUNT(*) as transaksi, " .
                "SUM(CASE WHEN metodePembayaran = 'TUNAI' THEN jumlahDibayar ELSE 0 END) as tunai, " .
                "SUM(CASE WHEN metodePembayaran = 'ASURANSI' THEN jumlahDibayar ELSE 0 END) as asuransi, " .
                "SUM(jumlahDibayar) as total"
            )
            ->groupByRaw('DATE(tanggalPembayaran)')
            ->orderByDesc('tanggal')
            ->get();

        $transaksi = DB::table('pembayaran as b')
            ->join('tagihan as t', 't.idTagihan', '=', 'b.idTagihan')
            ->join('kunjungan as k', 'k.idKunjungan', '=', 't.idKunjungan')
            ->join('pasien as p', 'p.idPasien', '=', 'k.idPasien')
            ->when($dari, fn ($q) => $q->whereDate('b.tanggalPembayaran', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('b.tanggalPembayaran', '<=', $sampai))
            ->select('b.*', 'k.idKunjungan', 'p.nama as namaPasien', 't.statusTagihan')
            ->orderByDesc('b.idPembayaran')
            ->get();

        $ringkas = [
            'hariIni' => (float) DB::table('pembayaran')->whereDate('tanggalPembayaran', today())->sum('jumlahDibayar'),
            'kemarin' => (float) DB::table('pembayaran')->whereDate('tanggalPembayaran', today()->subDay())->sum('jumlahDibayar'),
            'totalTunai' => (float) $transaksi->where('metodePembayaran', 'TUNAI')->sum('jumlahDibayar'),
            'totalAsuransi' => (float) $transaksi->where('metodePembayaran', 'ASURANSI')->sum('jumlahDibayar'),
        ];

        return view('kasir.pendapatan', compact('harian', 'transaksi', 'ringkas', 'dari', 'sampai'));
    }
}
