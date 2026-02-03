<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusKepegawaianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('status_kepegawaian')->insert([
            ['nama_status' => 'Aktif', 'created_at' => now(), 'updated_at' => now()],
            ['nama_status' => 'Tidak Aktif', 'created_at' => now(), 'updated_at' => now()],
            ['nama_status' => 'Cuti', 'created_at' => now(), 'updated_at' => now()],
            ['nama_status' => 'Pensiun', 'created_at' => now(), 'updated_at' => now()],
            ['nama_status' => 'Meninggal Dunia', 'created_at' => now(), 'updated_at' => now()],
            ['nama_status' => 'Diberhentikan', 'created_at' => now(), 'updated_at' => now()],
            ['nama_status' => 'Mutasi Keluar', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('✅ Status Kepegawaian berhasil di-seed!');
    }
}