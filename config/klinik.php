<?php
return [
    // Tarif dasar. Ubah lewat .env (BIAYA_PENDAFTARAN / BIAYA_PEMERIKSAAN) tanpa mengubah kode.
    'biaya_pendaftaran' => (int) env('BIAYA_PENDAFTARAN', 20000),
    'biaya_pemeriksaan' => (int) env('BIAYA_PEMERIKSAAN', 50000),
];
