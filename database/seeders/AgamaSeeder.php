<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AgamaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data agama yang umum di Indonesia
        $agamas = [
            [
                'id' => 1,
                'nama_agama' => 'Islam',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'created_by' => 1,
                'updated_by' => 1,
            ],
            [
                'id' => 2,
                'nama_agama' => 'Kristen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'created_by' => 1,
                'updated_by' => 1,
            ],
            [
                'id' => 3,
                'nama_agama' => 'Katolik',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'created_by' => 1,
                'updated_by' => 1,
            ],
            [
                'id' => 4,
                'nama_agama' => 'Hindu',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'created_by' => 1,
                'updated_by' => 1,
            ],
            [
                'id' => 5,
                'nama_agama' => 'Buddha',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'created_by' => 1,
                'updated_by' => 1,
            ],
            [
                'id' => 6,
                'nama_agama' => 'Konghucu',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'created_by' => 1,
                'updated_by' => 1,
            ],
            [
                'id' => 7,
                'nama_agama' => 'Kepercayaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
                'created_by' => 1,
                'updated_by' => 1,
            ],
        ];

        // Insert data ke tabel agama
        DB::table('agama')->insert($agamas);

        $this->command->info('✅ Data agama berhasil di-seed!');
        $this->command->info('   - Total: ' . count($agamas) . ' data agama');
    }
}