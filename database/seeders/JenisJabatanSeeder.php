<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JenisJabatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jenis_jabatan')->insert([
            ['nama_jenis' => 'Struktural', 'created_at' => now(), 'updated_at' => now()],
            ['nama_jenis' => 'Fungsional', 'created_at' => now(), 'updated_at' => now()],
            ['nama_jenis' => 'Teknis', 'created_at' => now(), 'updated_at' => now()],
            ['nama_jenis' => 'Pendukung', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('✅ Jenis Jabatan berhasil di-seed!');
    }
}