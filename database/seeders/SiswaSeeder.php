<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 50; $i++) {
            Siswa::create([
                'nama' => 'Siswa ' . $i,
                'kelas' => 'Kelas ' . (($i % 5) + 10),
            ]);
        }
    }
}
