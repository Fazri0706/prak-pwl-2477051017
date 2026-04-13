<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserModel;
use App\Models\Kelas;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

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

    // ================= STORE =================
    public function store(Request $request)
    {
        try {
            // VALIDASI
            $request->validate([
                'nama' => 'required|string|max:255',
                'npm' => 'required|string|max:255',
                'kelas_id' => 'required|exists:kelas,id'
            ]);

            // SIMPAN DATA
            $this->userModel->create([
                'nama' => $request->input('nama'),
                'npm' => $request->input('npm'),
                'kelas_id' => $request->input('kelas_id')
            ]);

            // LOG SUCCESS
            Log::info('User created successfully');

            return redirect('/user-management')->with('success', 'User berhasil dibuat');

        } catch (Exception $e) {

            // LOG ERROR
            Log::error('User creation failed: ' . $e->getMessage());

            return redirect('/user-management')->with('error', 'User gagal dibuat');
        }
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        try {
            // VALIDASI
            $request->validate([
                'nama' => 'required|string|max:255',
                'npm' => 'required|string|max:255',
                'kelas_id' => 'required|exists:kelas,id'
            ]);

            // TRANSACTION
            DB::transaction(function () use ($id, $request) {
                $user = UserModel::findOrFail($id);

                $user->update([
                    'nama' => $request->input('nama'),
                    'npm' => $request->input('npm'),
                    'kelas_id' => $request->input('kelas_id')
                ]);
            });

            // LOG SUCCESS
            Log::info('User updated successfully');

            return redirect('/user-management')->with('success', 'User berhasil diupdate');

        } catch (Exception $e) {

            // LOG ERROR
            Log::error('User update failed: ' . $e->getMessage());

            return redirect('/user-management')->with('error', 'User gagal diupdate');
        }
    }

    // ================= DESTROY =================
    public function destroy($id)
    {
        try {

            DB::transaction(function () use ($id) {
                $user = UserModel::findOrFail($id);
                $user->delete();
            });

            // LOG SUCCESS
            Log::info('User deleted successfully');

            return redirect('/user-management')->with('success', 'User berhasil dihapus');

        } catch (Exception $e) {

            // LOG ERROR
            Log::error('User deletion failed: ' . $e->getMessage());

            return redirect('/user-management')->with('error', 'User gagal dihapus');
        }
    }
}