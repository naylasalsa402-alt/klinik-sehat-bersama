<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk — Klinik Sehat Bersama</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config={theme:{extend:{fontFamily:{sans:['Inter','sans-serif']}}}}</script>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#0F2342] via-[#1B365D] to-[#0284C7] font-sans flex items-center justify-center p-6">
<div class="w-full max-w-4xl bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden grid md:grid-cols-2">
  <div class="bg-[#1B365D] text-white p-8 md:p-10 flex flex-col justify-center">
    <div class="text-xs font-semibold tracking-wider uppercase text-sky-300">Sistem Informasi Klinik</div>
    <h1 class="text-2xl md:text-3xl font-bold mt-2">Klinik Sehat Bersama</h1>
    <p class="text-slate-200 mt-3 text-sm leading-relaxed">
      Pengelolaan pendaftaran pasien, jadwal praktik dokter, rekam medis pemeriksaan, resep obat, dan pembayaran asuransi maupun tunai.
    </p>
  </div>

  <div class="p-8 md:p-10 flex flex-col justify-center">
    <h2 class="text-xl font-bold text-[#1B365D]">Masuk Akun</h2>
    <p class="text-slate-500 text-sm mt-1 mb-6">Silakan masukkan email dan password Anda.</p>
    @if($errors->any())
      <div class="mb-4 rounded-lg bg-red-50 border border-red-300 text-red-800 text-sm p-3">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="/login" class="space-y-4">@csrf
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="Email" class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0284C7]">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
        <input id="password" name="password" type="password" required placeholder="Password" class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0284C7]">
      </div>
      <button class="w-full bg-[#1B365D] hover:bg-[#122643] text-white rounded-lg py-2.5 font-semibold text-sm transition">Masuk</button>
    </form>
  </div>
</div>
</body>
</html>
