<?php
namespace App\Services;

/**
 * Aktor "Sistem Perusahaan Asuransi" (Use case: Memproses Klaim).
 * Memutuskan nominal yang disetujui per komponen biaya berdasarkan jenis asuransi.
 */
class SistemAsuransi
{
    public static function putuskan(string $jenisAsuransi, string $komponen, float $nominal): float
    {
        $persen = $jenisAsuransi === 'Pemerintah'
            ? ($komponen === 'PENDAFTARAN' ? 0 : 100)   // BPJS: semua kecuali pendaftaran
            : ($komponen === 'TINDAKAN' ? 0 : 70);       // Swasta: 70%, tindakan tidak ditanggung
        return round($nominal * $persen / 100, 2);
    }
}
