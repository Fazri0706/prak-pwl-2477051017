<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\UserModel;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
    [
        'nama' => 'Fazri',
        'npm' => '2477051017',
        'kelas_id' => Kelas::where('nama_kelas', 'TI-A')->first()->id
    ]
];

        foreach ($users as $user) {
            UserModel::create($user);
        }
    }
}