<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserManagementController extends Controller
{

    public function index()
    {
        $users=[
            [
                'nama'=> 'Ilham Khoirul Saputra',
                'npm'=> '2407051007',
                'jurusan'=>'Ilmu Komputer',
                'prodi'=>'D3 Manajemen Informatika',
            ],
            [
                'nama'=> 'Fazrika Helva Alimni',
                'npm'=> '2477051017',
                'jurusan'=>'Ilmu Komputer',
                'prodi'=>'D3 Manajemen Informatika',
            ],
            [
                'nama'=> 'Farrel Pratama',
                'npm'=> '2477051015',
                'jurusan'=>'Ilmu Komputer',
                'prodi'=>'D3 Manajemen Informatika',
            ],
            [
                'nama'=> 'Syawal Putra Akbar',
                'npm'=> '2407051002',
                'jurusan'=>'Ilmu Komputer',
                'prodi'=>'D3 Manajemen Informatika',
            ],
             [
                'nama'=> 'Fauzan Adzim',
                'npm'=> '2407051017',
                'jurusan'=>'Ilmu Komputer',
                'prodi'=>'D3 Manajemen Informatika',
            ]
            
        ];
        return view('user-management', compact('users'));
    }

}
