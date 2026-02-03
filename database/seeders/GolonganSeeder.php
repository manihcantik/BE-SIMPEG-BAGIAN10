<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GolonganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('golongan')->insert([
            // Golongan I
            ['nama_golongan' => 'I/a', 'created_at' => now(), 'updated_at' => now()],
            ['nama_golongan' => 'I/b', 'created_at' => now(), 'updated_at' => now()],
            ['nama_golongan' => 'I/c', 'created_at' => now(), 'updated_at' => now()],
            ['nama_golongan' => 'I/d', 'created_at' => now(), 'updated_at' => now()],

            // Golongan II
            ['nama_golongan' => 'II/a', 'created_at' => now(), 'updated_at' => now()],
            ['nama_golongan' => 'II/b', 'created_at' => now(), 'updated_at' => now()],
            ['nama_golongan' => 'II/c', 'created_at' => now(), 'updated_at' => now()],
            ['nama_golongan' => 'II/d', 'created_at' => now(), 'updated_at' => now()],

            // Golongan III
            ['nama_golongan' => 'III/a', 'created_at' => now(), 'updated_at' => now()],
            ['nama_golongan' => 'III/b', 'created_at' => now(), 'updated_at' => now()],
            ['nama_golongan' => 'III/c', 'created_at' => now(), 'updated_at' => now()],
            ['nama_golongan' => 'III/d', 'created_at' => now(), 'updated_at' => now()],

            // Golongan IV
            ['nama_golongan' => 'IV/a', 'created_at' => now(), 'updated_at' => now()],
            ['nama_golongan' => 'IV/b', 'created_at' => now(), 'updated_at' => now()],
            ['nama_golongan' => 'IV/c', 'created_at' => now(), 'updated_at' => now()],
            ['nama_golongan' => 'IV/d', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('✅ Golongan berhasil di-seed!');
    }
}