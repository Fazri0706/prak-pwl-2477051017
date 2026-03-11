<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserModel extends Model
{
    protected $table = 'user';

    protected $fillable = [
        'nama',
        'npm',
        'kelas_id'
    ];

    public function getUser()
    {
        return $this->select('user.*', 'kelas.nama_kelas')
            ->join('kelas', 'kelas.id', '=', 'user.kelas_id')
            ->get();
    }
}