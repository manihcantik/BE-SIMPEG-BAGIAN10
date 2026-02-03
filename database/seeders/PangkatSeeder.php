<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PangkatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pangkat')->insert([
            // === GOLONGAN I ===
            ['kode_pangkat' => 'JU', 'nama_pangkat' => 'Juru', 'golongan_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['kode_pangkat' => 'JU/TM', 'nama_pangkat' => 'Juru Tingkat I', 'golongan_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['kode_pangkat' => 'JU/M', 'nama_pangkat' => 'Juru Muda', 'golongan_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['kode_pangkat' => 'JU/MT', 'nama_pangkat' => 'Juru Muda Tingkat I', 'golongan_id' => 4, 'created_at' => now(), 'updated_at' => now()],

            // === GOLONGAN II ===
            ['kode_pangkat' => 'PENG', 'nama_pangkat' => 'Pengatur', 'golongan_id' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['kode_pangkat' => 'PENG/TM', 'nama_pangkat' => 'Pengatur Tingkat I', 'golongan_id' => 6, 'created_at' => now(), 'updated_at' => now()],
            ['kode_pangkat' => 'PENG/M', 'nama_pangkat' => 'Pengatur Muda', 'golongan_id' => 7, 'created_at' => now(), 'updated_at' => now()],
            ['kode_pangkat' => 'PENG/MT', 'nama_pangkat' => 'Pengatur Muda Tingkat I', 'golongan_id' => 8, 'created_at' => now(), 'updated_at' => now()],

            // === GOLONGAN III ===
            ['kode_pangkat' => 'PNM', 'nama_pangkat' => 'Penata', 'golongan_id' => 9, 'created_at' => now(), 'updated_at' => now()],
            ['kode_pangkat' => 'PNM/TM', 'nama_pangkat' => 'Penata Tingkat I', 'golongan_id' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['kode_pangkat' => 'PNM/M', 'nama_pangkat' => 'Penata Muda', 'golongan_id' => 11, 'created_at' => now(), 'updated_at' => now()],
            ['kode_pangkat' => 'PNM/MT', 'nama_pangkat' => 'Penata Muda Tingkat I', 'golongan_id' => 12, 'created_at' => now(), 'updated_at' => now()],

            // === GOLONGAN IV ===
            ['kode_pangkat' => 'PMB', 'nama_pangkat' => 'Pembina', 'golongan_id' => 13, 'created_at' => now(), 'updated_at' => now()],
            ['kode_pangkat' => 'PMB/TM', 'nama_pangkat' => 'Pembina Tingkat I', 'golongan_id' => 14, 'created_at' => now(), 'updated_at' => now()],
            ['kode_pangkat' => 'PMB/M', 'nama_pangkat' => 'Pembina Madya', 'golongan_id' => 15, 'created_at' => now(), 'updated_at' => now()],
            ['kode_pangkat' => 'PMB/MT', 'nama_pangkat' => 'Pembina Utama Muda', 'golongan_id' => 16, 'created_at' => now(), 'updated_at' => now()],
            ['kode_pangkat' => 'PMB/U', 'nama_pangkat' => 'Pembina Utama', 'golongan_id' => 16, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('✅ Pangkat berhasil di-seed!');
    }
}