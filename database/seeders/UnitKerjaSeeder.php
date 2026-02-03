<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitKerjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('unit_kerja')->insert([
            // === LEVEL 0: UNIVERSITAS ===
            [
                'nama_unit' => 'UIN Imam Bonjol Padang',
                'jenis_unit' => 'Universitas',
                'parent_id' => null,
                'created_at' => now(),
                'updated_at' => now()
            ], // id = 1

            // === LEVEL 1: BIRO & LEMBAGA ===
            [
                'nama_unit' => 'Biro Administrasi Akademik, Kemahasiswaan, dan Kerjasama',
                'jenis_unit' => 'Biro',
                'parent_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ], // id = 2

            [
                'nama_unit' => 'Biro Administrasi Umum, Perencanaan, dan Keuangan',
                'jenis_unit' => 'Biro',
                'parent_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ], // id = 3

            [
                'nama_unit' => 'Biro Sumber Daya Manusia dan Organisasi',
                'jenis_unit' => 'Biro',
                'parent_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ], // id = 4

            [
                'nama_unit' => 'Lembaga Penelitian dan Pengabdian kepada Masyarakat (LP2M)',
                'jenis_unit' => 'Lembaga',
                'parent_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ], // id = 5

            [
                'nama_unit' => 'Lembaga Penjaminan Mutu (LPM)',
                'jenis_unit' => 'Lembaga',
                'parent_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ], // id = 6

            // === LEVEL 1: FAKULTAS ===
            [
                'nama_unit' => 'Fakultas Tarbiyah dan Keguruan',
                'jenis_unit' => 'Fakultas',
                'parent_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ], // id = 7

            [
                'nama_unit' => 'Fakultas Syariah',
                'jenis_unit' => 'Fakultas',
                'parent_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ], // id = 8

            [
                'nama_unit' => 'Fakultas Ushuluddin, Adab, dan Dakwah',
                'jenis_unit' => 'Fakultas',
                'parent_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ], // id = 9

            [
                'nama_unit' => 'Fakultas Ekonomi dan Bisnis Islam',
                'jenis_unit' => 'Fakultas',
                'parent_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ], // id = 10

            [
                'nama_unit' => 'Fakultas Ilmu Sosial dan Ilmu Politik',
                'jenis_unit' => 'Fakultas',
                'parent_id' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ], // id = 11

            // === LEVEL 2: JURUSAN / PRODI ===
            [
                'nama_unit' => 'Jurusan Pendidikan Agama Islam',
                'jenis_unit' => 'Jurusan',
                'parent_id' => 7,
                'created_at' => now(),
                'updated_at' => now()
            ], // id = 12

            [
                'nama_unit' => 'Jurusan Pendidikan Bahasa Arab',
                'jenis_unit' => 'Jurusan',
                'parent_id' => 7,
                'created_at' => now(),
                'updated_at' => now()
            ], // id = 13

            [
                'nama_unit' => 'Program Studi Hukum Keluarga Islam',
                'jenis_unit' => 'Program Studi',
                'parent_id' => 8,
                'created_at' => now(),
                'updated_at' => now()
            ], // id = 14

            // === LEVEL 2: BAGIAN ===
            [
                'nama_unit' => 'Bagian Akademik',
                'jenis_unit' => 'Bagian',
                'parent_id' => 2,
                'created_at' => now(),
                'updated_at' => now()
            ], // id = 15

            [
                'nama_unit' => 'Bagian Kemahasiswaan',
                'jenis_unit' => 'Bagian',
                'parent_id' => 2,
                'created_at' => now(),
                'updated_at' => now()
            ], // id = 16

            [
                'nama_unit' => 'Bagian Administrasi Umum',
                'jenis_unit' => 'Bagian',
                'parent_id' => 3,
                'created_at' => now(),
                'updated_at' => now()
            ], // id = 17
        ]);

        $this->command->info(' Unit Kerja berhasil di-seed!');
    }
}