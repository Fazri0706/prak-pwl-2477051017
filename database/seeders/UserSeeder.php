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
        'email' => 'fazri@test.com',
        'kelas_id' => Kelas::where('nama_kelas', 'TI-A')->first()->id
    ]
];

        $dosen = UserModel::firstOrCreate([
            'name' => 'DosenIlkomp',
            'npm' => '1234567890',
            'email' => 'dosen@test.com',
            'kelas_id' => Kelas::where('nama_kelas', 'B')->first()->id
        ]);

        $dosen->assignRole('dosen');

        $mahasiswa = UserModel::firstOrCreate([
            'name' => 'MahasiswaIlkomp',
            'npm' => '1234567891',
            'email' => 'mahasiswa@test.com',
            'kelas_id' => Kelas::where('nama_kelas', 'A')->first()->id
        ]);

        foreach ($users as $user) {
            UserModel::create($user);
        }
    }
}