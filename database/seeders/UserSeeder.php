<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $pw = Hash::make('password');

        $accounts = [
            ['name' => 'Rina Marlina', 'email' => 'admin@klinik.test', 'role' => 'admin', 'idDokter' => null, 'idPetugas' => 1],
            ['name' => 'Doni Saputra', 'email' => 'kasir@klinik.test', 'role' => 'kasir', 'idDokter' => null, 'idPetugas' => 2],
            ['name' => 'dr. Andi Pratama', 'email' => 'dokter1@klinik.test', 'role' => 'dokter', 'idDokter' => 1, 'idPetugas' => null],
            ['name' => 'dr. Sari Wulandari', 'email' => 'dokter2@klinik.test', 'role' => 'dokter', 'idDokter' => 2, 'idPetugas' => null],
            ['name' => 'drg. Budi Santoso', 'email' => 'dokter3@klinik.test', 'role' => 'dokter', 'idDokter' => 3, 'idPetugas' => null],
            ['name' => 'dr. Maya Putri, Sp.A', 'email' => 'dokter4@klinik.test', 'role' => 'dokter', 'idDokter' => 4, 'idPetugas' => null],
        ];

        foreach ($accounts as $acc) {
            DB::table('users')->updateOrInsert(
                ['email' => $acc['email']],
                $acc + ['password' => $pw, 'created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}
