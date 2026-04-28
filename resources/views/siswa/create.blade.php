@extends('layouts.app')

@section('content')

<style>
body {
    background: linear-gradient(135deg, #dbeafe, #1e3a8a);
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
}

/* JUDUL */
h3 {
    color: white;
    font-weight: 600;
}

/* LABEL */
label {
    color: white;
    font-weight: 500;
}

/* INPUT BIAR KELIHATAN */
.form-control {
    background-color: white !important;
    color: black !important;
    border-radius: 10px;
    padding: 10px;
    border: none;
}

/* BUTTON */
.btn-success {
    border-radius: 10px;
    padding: 10px;
}
</style>

<div class="container mt-4">

    <h3 class="mb-4">➕ Tambah Siswa</h3>

    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>No Absen</label>
            <input type="number" name="no_absen" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>NISN</label>
            <input type="text" name="nisn" class="form-control" required>
        </div>

        <button class="btn btn-success">Simpan</button>

    </form>

</div>

@endsection