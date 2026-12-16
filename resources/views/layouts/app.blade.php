@php
  $seg = request()->segment(1);
  $menus = [
    'admin' => [
      'Dashboard' => '/admin',
      'Pendaftaran Pasien' => '/admin/pendaftaran',
      'Jadwal & Kehadiran' => '/admin/jadwal',
      'Riwayat Pemindahan' => '/admin/pemindahan',
      'Master Data' => '/admin/master',
      'Laporan Klinik' => '/admin/laporan',
    ],
    'dokter' => [
      'Antrean Pasien' => '/dokter',
      'Jadwal Praktik' => '/dokter/jadwal',
      'Pasien & Rekam Medis' => '/dokter/riwayat',
      'Referensi Obat & Tarif' => '/dokter/referensi',
    ],
    'kasir' => [
      'Kasir & Tagihan' => '/kasir',
      'Data Klaim Asuransi' => '/kasir/klaim',
      'Penebusan Resep' => '/kasir/resep',
      'Stok Obat' => '/kasir/stok',
      'Rekap Pendapatan' => '/kasir/pendapatan',
    ],
  ];
  $nama = ['admin' => 'Petugas Administrasi', 'dokter' => 'Dokter', 'kasir' => 'Petugas Kasir'][$seg] ?? '';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') — Klinik Sehat Bersama</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  theme: {
    extend: {
      fontFamily: { sans: ['Inter', 'sans-serif'] },
      colors: {
        pine: '#1B365D',
        pineDark: '#122643',
        mint: '#EBF3FA',
        sand: '#F5F7FA',
        leaf: '#0284C7'
      }
    }
  }
}
</script>
</head>
<body class="bg-gradient-to-br from-[#EEF4FA] via-[#F8FAFC] to-[#E4EEF8] font-sans text-slate-800 antialiased">
<div class="flex min-h-screen flex-col lg:flex-row w-full">
  <aside class="print:hidden bg-gradient-to-b from-[#0B1B36] via-[#1B365D] to-[#0E4A7B] text-white lg:w-64 lg:shrink-0 p-5 flex flex-col gap-5 shadow-xl">
    <div class="border-b border-white/15 pb-4">
      <div class="text-lg font-bold tracking-tight">Klinik Sehat Bersama</div>
      <div class="text-xs text-sky-200 mt-0.5">Sistem Informasi Klinik</div>
      <div class="mt-3 rounded-xl bg-gradient-to-r from-[#0F2342]/90 to-[#163B68]/90 border border-white/10 px-3 py-2.5 text-xs shadow-inner">
        <div class="font-semibold text-white truncate">{{ auth()->user()->name }}</div>
        <div class="text-[11px] text-sky-300">{{ $nama }}</div>
      </div>
    </div>

    <nav class="flex flex-row lg:flex-col gap-1 overflow-x-auto">
      @php
        $icons = [
          'Dashboard' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6',
          'Pendaftaran Pasien' => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z',
          'Jadwal & Kehadiran' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
          'Riwayat Pemindahan' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4',
          'Master Data' => 'M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4',
          'Laporan Klinik' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
          'Antrean Pasien' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
          'Jadwal Praktik' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
          'Pasien & Rekam Medis' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
          'Referensi Obat & Tarif' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z',
          'Kasir & Tagihan' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z',
          'Data Klaim Asuransi' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
          'Penebusan Resep' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
          'Stok Obat' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
          'Rekap Pendapatan' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ];
      @endphp
      @foreach($menus[$seg] ?? [] as $label => $url)
        @php $aktif = $url === "/$seg" ? request()->is($seg) : request()->is(ltrim($url, '/').'*'); @endphp
        <a href="{{ $url }}" class="flex items-center gap-2.5 whitespace-nowrap rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ $aktif ? 'bg-gradient-to-r from-[#0284C7] to-[#0EA5E9] text-white font-semibold shadow-md shadow-sky-950/30' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
          <svg class="w-4 h-4 shrink-0 opacity-85" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$label] ?? 'M4 6h16M4 12h16M4 18h16' }}"/></svg>
          <span>{{ $label }}</span>
        </a>
      @endforeach
    </nav>

    <form method="POST" action="/logout" class="mt-auto pt-4 border-t border-white/15">@csrf
      <button class="w-full rounded-lg bg-white/10 hover:bg-red-600 px-3.5 py-2 text-sm font-medium text-white transition text-left">
        Keluar
      </button>
    </form>
  </aside>

  <div class="flex-1 min-w-0 flex flex-col">
    <header class="print:hidden bg-gradient-to-r from-white via-white to-[#EEF5FC] border-b border-slate-200/80 px-6 md:px-8 py-4 flex flex-wrap items-center justify-between gap-3 shadow-sm">
      <div>
        <h1 class="text-xl font-bold text-pine">@yield('title')</h1>
        <p class="text-xs md:text-sm text-slate-500 mt-0.5">@yield('sub')</p>
      </div>
      <div class="flex items-center gap-3 text-xs">
        <span class="text-slate-500 hidden sm:inline">{{ now()->format('d/m/Y') }}</span>
        <span class="font-semibold text-pine bg-mint border border-sky-200 px-3 py-1 rounded-md">
          {{ $nama }}
        </span>
      </div>
    </header>

    <main class="flex-1 w-full p-6 md:p-8">
      @if(session('ok'))
        <div class="mb-5 rounded-lg bg-emerald-50 border border-emerald-300 text-emerald-900 text-sm font-medium px-4 py-3">{{ session('ok') }}</div>
      @endif
      @if(session('warn'))
        <div class="mb-5 rounded-lg bg-amber-50 border border-amber-300 text-amber-900 text-sm font-medium px-4 py-3">{{ session('warn') }}</div>
      @endif
      @if($errors->any())
        <div class="mb-5 rounded-lg bg-red-50 border border-red-300 text-red-900 text-sm font-medium px-4 py-3">{{ $errors->first() }}</div>
      @endif
      @yield('content')
    </main>
  </div>
</div>
</body>
</html>
