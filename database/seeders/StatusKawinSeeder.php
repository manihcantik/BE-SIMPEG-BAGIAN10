<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StatusKawinSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('status_kawin')->insert([
            ['status' => 'Belum Kawin', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['status' => 'Kawin', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['status' => 'Cerai Hidup', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
            ['status' => 'Cerai Mati', 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()],
        ]);

        $this->command->info('✅ Status Kawin berhasil di-seed!');
    }
}