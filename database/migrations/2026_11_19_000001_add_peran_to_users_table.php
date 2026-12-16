<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            if (!Schema::hasColumn('users', 'role')) {
                $t->enum('role', ['admin', 'dokter', 'kasir'])->default('admin');
            }
            if (!Schema::hasColumn('users', 'idDokter')) {
                $t->unsignedBigInteger('idDokter')->nullable();
            }
            if (!Schema::hasColumn('users', 'idPetugas')) {
                $t->unsignedBigInteger('idPetugas')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $cols = array_filter(['role', 'idDokter', 'idPetugas'], fn ($c) => Schema::hasColumn('users', $c));
            if ($cols) {
                $t->dropColumn($cols);
            }
        });
    }
};
