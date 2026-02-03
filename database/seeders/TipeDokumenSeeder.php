<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipeDokumenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tipe_dokumen')->insert([
            // Identitas & Keluarga
            ['kode_tipe' => 'KTP', 'nama_tipe' => 'Kartu Tanda Penduduk', 'keterangan' => 'Dokumen identitas resmi', 'created_at' => now(), 'updated_at' => now()],
            ['kode_tipe' => 'KK', 'nama_tipe' => 'Kartu Keluarga', 'keterangan' => 'Dokumen data susunan anggota keluarga', 'created_at' => now(), 'updated_at' => now()],
            ['kode_tipe' => 'AK_NIKAH', 'nama_tipe' => 'Akta Nikah', 'keterangan' => 'Dokumen pernikahan resmi suami istri', 'created_at' => now(), 'updated_at' => now()],
            ['kode_tipe' => 'AK_ANAK', 'nama_tipe' => 'Akta Kelahiran Anak', 'keterangan' => 'Dokumen kelahiran anak', 'created_at' => now(), 'updated_at' => now()],

            // Pendidikan & Akademik
            ['kode_tipe' => 'IJAZAH', 'nama_tipe' => 'Ijazah', 'keterangan' => 'Dokumen pendidikan terakhir', 'created_at' => now(), 'updated_at' => now()],
            ['kode_tipe' => 'TRANSKRIP', 'nama_tipe' => 'Transkrip Nilai', 'keterangan' => 'Nilai akademik resmi dari institusi pendidikan', 'created_at' => now(), 'updated_at' => now()],
            ['kode_tipe' => 'KARYA_ILMIAH', 'nama_tipe' => 'Karya Ilmiah', 'keterangan' => 'Publikasi ilmiah seperti jurnal, prosiding, buku', 'created_at' => now(), 'updated_at' => now()],

            // Sertifikasi & Kompetensi
            ['kode_tipe' => 'SERTIFIKAT', 'nama_tipe' => 'Sertifikat Pelatihan', 'keterangan' => 'Dokumen pendukung kompetensi atau pelatihan', 'created_at' => now(), 'updated_at' => now()],

            // Dokumen Kepegawaian (SK)
            ['kode_tipe' => 'SK_CPNS', 'nama_tipe' => 'SK CPNS', 'keterangan' => 'Surat Keputusan Calon Pegawai Negeri Sipil', 'created_at' => now(), 'updated_at' => now()],
            ['kode_tipe' => 'SK_PNS', 'nama_tipe' => 'SK PNS', 'keterangan' => 'Surat Keputusan Pengangkatan sebagai PNS', 'created_at' => now(), 'updated_at' => now()],
            ['kode_tipe' => 'SK_JABATAN', 'nama_tipe' => 'SK Jabatan', 'keterangan' => 'Surat Keputusan Pengangkatan dalam Jabatan', 'created_at' => now(), 'updated_at' => now()],
            ['kode_tipe' => 'SK_PANGKAT', 'nama_tipe' => 'SK Pangkat', 'keterangan' => 'Surat Keputusan Kenaikan Pangkat', 'created_at' => now(), 'updated_at' => now()],
            ['kode_tipe' => 'SK_TUGAS_BELAJAR', 'nama_tipe' => 'SK Tugas Belajar', 'keterangan' => 'Surat Keputusan Izin Tugas Belajar', 'created_at' => now(), 'updated_at' => now()],
            ['kode_tipe' => 'SK_CUTI', 'nama_tipe' => 'SK Cuti', 'keterangan' => 'Surat Keputusan Pemberian Cuti', 'created_at' => now(), 'updated_at' => now()],

            // Administrasi Umum
            ['kode_tipe' => 'NPWP', 'nama_tipe' => 'NPWP', 'keterangan' => 'Nomor Pokok Wajib Pajak', 'created_at' => now(), 'updated_at' => now()],
            ['kode_tipe' => 'BPJS_KESEHATAN', 'nama_tipe' => 'BPJS Kesehatan', 'keterangan' => 'Kartu Jaminan Kesehatan Nasional', 'created_at' => now(), 'updated_at' => now()],
            ['kode_tipe' => 'BPJS_KETENAGAKERJAAN', 'nama_tipe' => 'BPJS Ketenagakerjaan', 'keterangan' => 'Jaminan sosial ketenagakerjaan', 'created_at' => now(), 'updated_at' => now()],

            // Lainnya
            ['kode_tipe' => 'LAINNYA', 'nama_tipe' => 'Dokumen Lainnya', 'keterangan' => 'Dokumen pendukung yang tidak terkategori', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('✅ Tipe Dokumen berhasil di-seed!');
    }
}