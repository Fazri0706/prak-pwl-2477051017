<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kelas')->insert([
            [
                'nama_kelas' => 'TI-A'
            ],
            [
                'nama_kelas' => 'TI-B'
            ],
            [
                'nama_kelas' => 'TI-C'
            ]
        ]);
    }
}