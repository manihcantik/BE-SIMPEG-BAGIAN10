<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ReferenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('');
        $this->command->info('');
        $this->command->info('');
        $this->command->info('');

        // Jalankan semua seeder reference data
        $this->call([
            RolesSeeder::class,
            AgamaSeeder::class,
            PendidikanSeeder::class,
            StatusKawinSeeder::class,
            GolonganDarahSeeder::class,
            JenisJabatanSeeder::class,
            GolonganSeeder::class,
            PangkatSeeder::class,
            TipeDokumenSeeder::class,
            JenisPegawaiSeeder::class,
            StatusKepegawaianSeeder::class,
            UnitKerjaSeeder::class,
            JabatanSeeder::class,

        ]);

        $this->command->info('');
        $this->command->info('');
        $this->command->info('');
        $this->command->info('');
        $this->command->info('');
    }
}