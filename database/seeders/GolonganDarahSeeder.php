<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GolonganDarahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('golongan_darah')->insert([
            ['kode' => 'A', 'keterangan' => 'Golongan Darah A', 'created_at' => now(), 'updated_at' => now()],
            ['kode' => 'B', 'keterangan' => 'Golongan Darah B', 'created_at' => now(), 'updated_at' => now()],
            ['kode' => 'AB', 'keterangan' => 'Golongan Darah AB', 'created_at' => now(), 'updated_at' => now()],
            ['kode' => 'O', 'keterangan' => 'Golongan Darah O', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('✅ Golongan Darah berhasil di-seed!');
    }
}