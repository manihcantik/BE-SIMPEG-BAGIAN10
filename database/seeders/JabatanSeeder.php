<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JabatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jabatan')->insert([
            // === STRUKTURAL TINGGI ===
            ['kode_jabatan' => 'REKTOR', 'nama_jabatan' => 'Rektor', 'jenis_jabatan_id' => 1, 'golongan_id' => 16, 'kelas_jabatan' => 4, 'tunjangan_jabatan' => 15000000, 'keterangan' => 'Pimpinan tertinggi universitas', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'WR_I', 'nama_jabatan' => 'Wakil Rektor I', 'jenis_jabatan_id' => 1, 'golongan_id' => 15, 'kelas_jabatan' => 3, 'tunjangan_jabatan' => 12000000, 'keterangan' => 'Bidang Akademik dan Kemahasiswaan', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'WR_II', 'nama_jabatan' => 'Wakil Rektor II', 'jenis_jabatan_id' => 1, 'golongan_id' => 15, 'kelas_jabatan' => 3, 'tunjangan_jabatan' => 12000000, 'keterangan' => 'Bidang Administrasi Umum dan Keuangan', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'WR_III', 'nama_jabatan' => 'Wakil Rektor III', 'jenis_jabatan_id' => 1, 'golongan_id' => 14, 'kelas_jabatan' => 2, 'tunjangan_jabatan' => 10000000, 'keterangan' => 'Bidang Kemahasiswaan dan Alumni', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'WR_IV', 'nama_jabatan' => 'Wakil Rektor IV', 'jenis_jabatan_id' => 1, 'golongan_id' => 14, 'kelas_jabatan' => 2, 'tunjangan_jabatan' => 10000000, 'keterangan' => 'Bidang Riset, Inovasi, dan Kerjasama', 'created_at' => now(), 'updated_at' => now()],

            // === DEKAN & WAKIL DEKAN ===
            ['kode_jabatan' => 'DEKAN', 'nama_jabatan' => 'Dekan', 'jenis_jabatan_id' => 1, 'golongan_id' => 14, 'kelas_jabatan' => 2, 'tunjangan_jabatan' => 9000000, 'keterangan' => 'Pimpinan fakultas', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'WD_I', 'nama_jabatan' => 'Wakil Dekan I', 'jenis_jabatan_id' => 1, 'golongan_id' => 13, 'kelas_jabatan' => 2, 'tunjangan_jabatan' => 7500000, 'keterangan' => 'Bidang Akademik', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'WD_II', 'nama_jabatan' => 'Wakil Dekan II', 'jenis_jabatan_id' => 1, 'golongan_id' => 13, 'kelas_jabatan' => 2, 'tunjangan_jabatan' => 7500000, 'keterangan' => 'Bidang Administrasi dan Keuangan', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'WD_III', 'nama_jabatan' => 'Wakil Dekan III', 'jenis_jabatan_id' => 1, 'golongan_id' => 12, 'kelas_jabatan' => 2, 'tunjangan_jabatan' => 6500000, 'keterangan' => 'Bidang Kemahasiswaan', 'created_at' => now(), 'updated_at' => now()],

            // === KEPALA BIRO / LEMBAGA ===
            ['kode_jabatan' => 'KABAG_AKADEMIK', 'nama_jabatan' => 'Kepala Biro Administrasi Akademik', 'jenis_jabatan_id' => 1, 'golongan_id' => 13, 'kelas_jabatan' => 2, 'tunjangan_jabatan' => 8000000, 'keterangan' => 'Mengelola akademik dan kemahasiswaan', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'KALP2M', 'nama_jabatan' => 'Kepala LP2M', 'jenis_jabatan_id' => 1, 'golongan_id' => 14, 'kelas_jabatan' => 2, 'tunjangan_jabatan' => 9000000, 'keterangan' => 'Mengelola penelitian dan pengabdian', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'KALPM', 'nama_jabatan' => 'Kepala Lembaga Penjaminan Mutu', 'jenis_jabatan_id' => 1, 'golongan_id' => 13, 'kelas_jabatan' => 2, 'tunjangan_jabatan' => 8000000, 'keterangan' => 'Mengelola penjaminan mutu', 'created_at' => now(), 'updated_at' => now()],

            // === FUNGSIONAL - DOSEN & TENDIK ===
            ['kode_jabatan' => 'GB', 'nama_jabatan' => 'Guru Besar', 'jenis_jabatan_id' => 2, 'golongan_id' => 16, 'kelas_jabatan' => 0, 'tunjangan_jabatan' => 13000000, 'keterangan' => 'Jabatan akademik tertinggi', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'LK', 'nama_jabatan' => 'Lektor Kepala', 'jenis_jabatan_id' => 2, 'golongan_id' => 14, 'kelas_jabatan' => 0, 'tunjangan_jabatan' => 8000000, 'keterangan' => 'Jabatan fungsional dosen', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'L', 'nama_jabatan' => 'Lektor', 'jenis_jabatan_id' => 2, 'golongan_id' => 12, 'kelas_jabatan' => 0, 'tunjangan_jabatan' => 6000000, 'keterangan' => 'Jabatan fungsional dosen', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'AA', 'nama_jabatan' => 'Asisten Ahli', 'jenis_jabatan_id' => 2, 'golongan_id' => 10, 'kelas_jabatan' => 0, 'tunjangan_jabatan' => 4500000, 'keterangan' => 'Jabatan awal dosen', 'created_at' => now(), 'updated_at' => now()],

            ['kode_jabatan' => 'PU_U', 'nama_jabatan' => 'Pustakawan Ahli Utama', 'jenis_jabatan_id' => 2, 'golongan_id' => 16, 'kelas_jabatan' => 0, 'tunjangan_jabatan' => 12000000, 'keterangan' => 'Jabatan fungsional pustakawan', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'PU_M', 'nama_jabatan' => 'Pustakawan Ahli Madya', 'jenis_jabatan_id' => 2, 'golongan_id' => 14, 'kelas_jabatan' => 0, 'tunjangan_jabatan' => 8000000, 'keterangan' => 'Jabatan fungsional pustakawan', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'PK_U', 'nama_jabatan' => 'Pranata Komputer Ahli Utama', 'jenis_jabatan_id' => 2, 'golongan_id' => 16, 'kelas_jabatan' => 0, 'tunjangan_jabatan' => 12000000, 'keterangan' => 'Jabatan fungsional pranata komputer', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'AK_M', 'nama_jabatan' => 'Analis Kepegawaian Ahli Madya', 'jenis_jabatan_id' => 2, 'golongan_id' => 14, 'kelas_jabatan' => 0, 'tunjangan_jabatan' => 8000000, 'keterangan' => 'Jabatan fungsional analis SDM', 'created_at' => now(), 'updated_at' => now()],

            // === TEKNIS ===
            ['kode_jabatan' => 'PROG', 'nama_jabatan' => 'Programmer', 'jenis_jabatan_id' => 3, 'golongan_id' => 11, 'kelas_jabatan' => 1, 'tunjangan_jabatan' => 5000000, 'keterangan' => 'Tenaga teknis pemrograman', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'TEKLAP', 'nama_jabatan' => 'Teknisi Laboratorium', 'jenis_jabatan_id' => 3, 'golongan_id' => 10, 'kelas_jabatan' => 0, 'tunjangan_jabatan' => 4000000, 'keterangan' => 'Tenaga teknis laboratorium', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'OP_KOM', 'nama_jabatan' => 'Operator Komputer', 'jenis_jabatan_id' => 3, 'golongan_id' => 9, 'kelas_jabatan' => 0, 'tunjangan_jabatan' => 3500000, 'keterangan' => 'Operator sistem informasi', 'created_at' => now(), 'updated_at' => now()],

            // === PENDUKUNG ===
            ['kode_jabatan' => 'STF_ADM', 'nama_jabatan' => 'Staff Administrasi', 'jenis_jabatan_id' => 4, 'golongan_id' => 8, 'kelas_jabatan' => 1, 'tunjangan_jabatan' => 2500000, 'keterangan' => 'Tenaga administrasi umum', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'STF_KEU', 'nama_jabatan' => 'Staff Keuangan', 'jenis_jabatan_id' => 4, 'golongan_id' => 8, 'kelas_jabatan' => 1, 'tunjangan_jabatan' => 2500000, 'keterangan' => 'Tenaga administrasi keuangan', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'SATPAM', 'nama_jabatan' => 'Satuan Pengamanan', 'jenis_jabatan_id' => 4, 'golongan_id' => 6, 'kelas_jabatan' => 0, 'tunjangan_jabatan' => 2000000, 'keterangan' => 'Petugas keamanan kampus', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'PET_KEBERSIHAN', 'nama_jabatan' => 'Petugas Kebersihan', 'jenis_jabatan_id' => 4, 'golongan_id' => 5, 'kelas_jabatan' => 0, 'tunjangan_jabatan' => 1800000, 'keterangan' => 'Petugas kebersihan lingkungan kampus', 'created_at' => now(), 'updated_at' => now()],
            ['kode_jabatan' => 'SOPIR', 'nama_jabatan' => 'Sopir', 'jenis_jabatan_id' => 4, 'golongan_id' => 6, 'kelas_jabatan' => 0, 'tunjangan_jabatan' => 2000000, 'keterangan' => 'Sopir operasional kampus', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('✅ Jabatan berhasil di-seed!');
    }
}