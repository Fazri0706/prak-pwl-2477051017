@extends('layouts.app')

@section('content')
<h2>Tambah User</h2>

<form action="/store-user" method="POST">
    @csrf

    <input type="text" name="nama" placeholder="Nama"><br>
    <input type="text" name="npm" placeholder="NPM"><br>

    <select name="kelas_id">
        @foreach($kelas as $k)
            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
        @endforeach
    </select><br>

    <button type="submit">Simpan</button>
</form>
@endsection