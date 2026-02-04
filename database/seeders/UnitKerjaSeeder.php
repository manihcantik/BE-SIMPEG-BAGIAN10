<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UnitKerjaSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $data = [
            ['nama_unit' => 'UIN Imam Bonjol Padang', 'jenis_unit' => 'Universitas', 'parent_id' => null],
            ['nama_unit' => 'Biro Administrasi Akademik, Kemahasiswaan, dan Kerjasama', 'jenis_unit' => 'Biro', 'parent_id' => 1],
            ['nama_unit' => 'Biro Administrasi Umum, Perencanaan, dan Keuangan', 'jenis_unit' => 'Biro', 'parent_id' => 1],
            ['nama_unit' => 'Biro Sumber Daya Manusia dan Organisasi', 'jenis_unit' => 'Biro', 'parent_id' => 1],
            ['nama_unit' => 'Lembaga Penelitian dan Pengabdian kepada Masyarakat (LP2M)', 'jenis_unit' => 'Lembaga', 'parent_id' => 1],
            ['nama_unit' => 'Lembaga Penjaminan Mutu (LPM)', 'jenis_unit' => 'Lembaga', 'parent_id' => 1],
            ['nama_unit' => 'Fakultas Tarbiyah dan Keguruan', 'jenis_unit' => 'Fakultas', 'parent_id' => 1],
            ['nama_unit' => 'Fakultas Syariah', 'jenis_unit' => 'Fakultas', 'parent_id' => 1],
            ['nama_unit' => 'Fakultas Ushuluddin, Adab, dan Dakwah', 'jenis_unit' => 'Fakultas', 'parent_id' => 1],
            ['nama_unit' => 'Fakultas Ekonomi dan Bisnis Islam', 'jenis_unit' => 'Fakultas', 'parent_id' => 1],
            ['nama_unit' => 'Fakultas Ilmu Sosial dan Ilmu Politik', 'jenis_unit' => 'Fakultas', 'parent_id' => 1],
            ['nama_unit' => 'Jurusan Pendidikan Agama Islam', 'jenis_unit' => 'Jurusan', 'parent_id' => 7],
            ['nama_unit' => 'Jurusan Pendidikan Bahasa Arab', 'jenis_unit' => 'Jurusan', 'parent_id' => 7],
            ['nama_unit' => 'Program Studi Hukum Keluarga Islam', 'jenis_unit' => 'Program Studi', 'parent_id' => 8],
            ['nama_unit' => 'Bagian Akademik', 'jenis_unit' => 'Bagian', 'parent_id' => 2],
            ['nama_unit' => 'Bagian Kemahasiswaan', 'jenis_unit' => 'Bagian', 'parent_id' => 2],
            ['nama_unit' => 'Bagian Administrasi Umum', 'jenis_unit' => 'Bagian', 'parent_id' => 3],
        ];

        foreach ($data as $item) {
            DB::table('unit_kerja')->updateOrInsert(
                ['nama_unit' => $item['nama_unit']], 
                [
                    'jenis_unit' => $item['jenis_unit'],
                    'parent_id'  => $item['parent_id'],
                    'deleted_at' => null,        
                    'deleted_by' => null,
                    'updated_at' => $now,
                    'created_at' => $now,
                    'created_by' => 1,           
                    'updated_by' => 1,
                ]
            );
        }

        $this->command->info('Unit Kerja berhasil di-seed ');
    }
}
