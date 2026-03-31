@extends('layouts.app')

@section('title', 'User Management')

@section('content')

<div class="container mt-5">
    <h2 class="text-center text-danger mb-4">User Management</h2>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    {{-- SEARCH --}}
    <form method="GET" action="/user-management" class="mb-3 d-flex">
        <input type="text" name="search" class="form-control me-2" placeholder="Cari nama...">
        <button class="btn btn-danger">Cari</button>
    </form>

    {{-- BUTTON TAMBAH --}}
    <a href="/create-user" class="btn btn-dark mb-3">+ Tambah User</a>

    <table class="table table-dark table-striped text-center">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>NPM</th>
                <th>Kelas</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        @foreach ($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->nama }}</td>
            <td>{{ $user->npm }}</td>
            <td>{{ $user->nama_kelas }}</td>

            <td>
                
                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $user->id }}">
                    Edit
                </button>

                
                <a href="/delete-user/{{ $user->id }}" class="btn btn-danger">
                    Hapus
                </a>
            </td>
        </tr>

        
        <div class="modal fade" id="editModal{{ $user->id }}">
            <div class="modal-dialog">
                <div class="modal-content bg-dark text-white">

                    <div class="modal-header">
                        <h5>Edit User</h5>
                        <button class="btn-close bg-white" data-bs-dismiss="modal"></button>
                    </div>

                    <form action="/update-user/{{ $user->id }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <input type="text" name="nama" value="{{ $user->nama }}" class="form-control mb-2">
                            <input type="text" name="npm" value="{{ $user->npm }}" class="form-control">
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-danger">Update</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        @endforeach
        </tbody>
    </table>

    {{-- PAGINATION --}}
    <div class="d-flex justify-content-center mt-3">
    <div class="pagination pagination-sm">
        {{ $users->links() }}
    </div>
</div>

</div>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Yakin hapus?',
        text: "Data tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: 'red',
        cancelButtonColor: 'gray',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '/delete-user/' + id;
        }
    })
}
</script>

@endsection