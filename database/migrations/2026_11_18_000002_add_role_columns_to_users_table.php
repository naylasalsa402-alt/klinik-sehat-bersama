<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin', 'dokter', 'kasir'])->default('admin')->after('password');
            }
            if (!Schema::hasColumn('users', 'idDokter')) {
                $table->unsignedBigInteger('idDokter')->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'idPetugas')) {
                $table->unsignedBigInteger('idPetugas')->nullable()->after('idDokter');
            }
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE kunjungan MODIFY statusKunjungan ENUM('TERDAFTAR','DIPANGGIL','SELESAI','DIBATALKAN') NOT NULL DEFAULT 'TERDAFTAR'");
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $cols = array_filter(['role', 'idDokter', 'idPetugas'], fn ($c) => Schema::hasColumn('users', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
