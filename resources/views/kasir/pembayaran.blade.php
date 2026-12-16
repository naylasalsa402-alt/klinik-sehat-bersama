@extends('layouts.app')
@section('title','Pembayaran')
@section('sub','Tunai atau asuransi. Transaksi hanya bisa ditutup jika semua biaya sudah jelas statusnya')
@section('content')
<div class="grid md:grid-cols-2 gap-6">
  <div class="bg-white rounded-xl border p-5">
    <h2 class="font-semibold mb-3">Metode pembayaran</h2>
    <div class="flex gap-2 mb-4"><button class="flex-1 border rounded-lg py-2">Tunai</button><button class="flex-1 rounded-lg py-2 bg-mint border border-leaf font-medium">Asuransi</button></div>
    <select class="w-full border rounded-lg px-3 py-2 mb-3"><option>Asuransi A — Polis 889120 (Aktif)</option><option>Asuransi B — Polis 774411 (Aktif)</option></select>
    <button class="w-full bg-leaf text-white rounded-lg py-2">Ajukan klaim</button>
    <hr class="my-4"><div class="flex gap-2"><input class="flex-1 border rounded-lg px-3 py-2" placeholder="Jumlah dibayar pasien"><button class="bg-pine text-white rounded-lg px-4">Catat</button></div>
  </div>
  <div class="bg-white rounded-xl border p-5">
    <h2 class="font-semibold mb-3">Hasil klaim per komponen</h2>
    <table class="w-full text-sm"><thead class="text-left text-slate-500"><tr><th>Komponen</th><th>Disetujui</th><th>Status</th></tr></thead><tbody>
    <tr class="border-t"><td class="py-2">Pemeriksaan</td><td>Rp 50.000</td><td class="text-green-700">Disetujui</td></tr>
    <tr class="border-t"><td class="py-2">Nebulizer</td><td>Rp 0</td><td class="text-red-700">Ditolak</td></tr></tbody></table>
    <div class="mt-4 text-sm space-y-1"><div class="flex justify-between"><span>Total biaya</span><b>Rp 170.000</b></div>
    <div class="flex justify-between"><span>Porsi asuransi</span><b>Rp 70.000</b></div><div class="flex justify-between"><span>Porsi pasien</span><b>Rp 100.000</b></div></div>
    <div class="mt-4 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-sm p-3">Status BELUM_LUNAS. Transaksi belum bisa ditutup.</div>
    <button class="mt-3 w-full bg-slate-300 text-white rounded-lg py-2 cursor-not-allowed" disabled>Tutup transaksi</button>
  </div>
</div>
@endsection
