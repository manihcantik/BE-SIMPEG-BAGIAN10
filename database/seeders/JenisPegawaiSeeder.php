<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JenisPegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jenis_pegawai')->insert([
            ['nama' => 'PNS', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'CPNS', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Dosen Tetap Yayasan', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Tenaga Kependidikan Tetap', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Dosen Kontrak', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Tenaga Administrasi Kontrak', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Honorer', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Magang', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Pensiunan', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('✅ Jenis Pegawai berhasil di-seed!');
    }
}