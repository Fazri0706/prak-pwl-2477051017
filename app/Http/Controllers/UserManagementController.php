<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserModel;
use App\Models\Kelas;

class UserManagementController extends Controller
{
    public $userModel;
    public $kelasModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->kelasModel = new Kelas();
    }

    public function index(Request $request)
    {
        $query = UserModel::query()
            ->join('kelas', 'kelas.id', '=', 'user.kelas_id')
            ->select('user.*', 'kelas.nama_kelas');

        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $users = $query->paginate(5);

        return view('user-management', compact('users'));
    }

    public function create()
    {
        $kelas = $this->kelasModel->all();
        return view('create-user', compact('kelas'));
    }

    public function store(Request $request)
    {
        UserModel::create($request->all());
        return redirect('/user-management')->with('success', 'Data berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $user = UserModel::find($id);
        $user->update($request->all());

        return redirect('/user-management')->with('success', 'Data berhasil diupdate');
    }

    public function delete($id)
    {
        UserModel::find($id)->delete();
        return redirect('/user-management')->with('success', 'Data berhasil dihapus');
    }
}