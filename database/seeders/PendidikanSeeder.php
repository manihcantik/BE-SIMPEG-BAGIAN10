<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PendidikanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pendidikan')->insert([
            ['nama_jenjang' => 'SD',  'created_at' => now(), 'updated_at' => now()],
            ['nama_jenjang' => 'SMP', 'created_at' => now(), 'updated_at' => now()],
            ['nama_jenjang' => 'SMA', 'created_at' => now(), 'updated_at' => now()],
            ['nama_jenjang' => 'D1',  'created_at' => now(), 'updated_at' => now()],
            ['nama_jenjang' => 'D2',  'created_at' => now(), 'updated_at' => now()],
            ['nama_jenjang' => 'D3',  'created_at' => now(), 'updated_at' => now()],
            ['nama_jenjang' => 'D4',  'created_at' => now(), 'updated_at' => now()],
            ['nama_jenjang' => 'S1',  'created_at' => now(), 'updated_at' => now()],
            ['nama_jenjang' => 'S2',  'created_at' => now(), 'updated_at' => now()],
            ['nama_jenjang' => 'S3',  'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('✅ Pendidikan berhasil di-seed!');
    }
}