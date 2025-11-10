<?php

namespace Database\Seeders;

use App\Models\BukuTamu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseBukuTamu extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BukuTamu::factory()->create([

            'nama' => 'Arief Maulana Rizki',
            'instansi' => 'SMK Negeri 2 Tasikmalaya',
            'tujuan' => 'Berkunjung',
            'no_hp' => '081990706575',

        ]);
    }
}
