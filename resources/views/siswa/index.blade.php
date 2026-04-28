@extends('layouts.app')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #dbeafe, #1e3a8a);
        min-height: 100vh;
        font-family: 'Poppins', sans-serif;
    }

    .main-content {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 20px;
        padding: 20px 10px;
        width: 100%;
    }

    .title-box {
        background: rgba(255,255,255,0.7);
        padding: 15px 20px;
        border-radius: 12px;
    }

    /* 🔥 JUDUL LEBIH BESAR */
    .title-text {
        font-size: 28px;
        color: #1e3a8a;
    }

    .card {
        border-radius: 15px;
        border: none;
    }

    thead th {
        background-color: #1e3a8a;
        color: white;
        letter-spacing: 1px;
        font-size: 15px;
    }

    tbody tr:hover {
        background-color: #f1f5f9;
    }

    .badge-absen {
        background: #64748b;
        color: white;
        padding: 6px 12px;
        border-radius: 8px;
    }

    .badge-nisn {
        background: #0ea5e9;
        color: white;
        padding: 6px 12px;
        border-radius: 8px;
    }

    table {
        width: 100%;
    }

    th, td {
        padding: 14px !important;
    }

    .table-responsive {
        width: 100%;
    }

    /* 🔍 SEARCH BIRU MUDA */
    .input-search {
        background-color: #e0f2fe;
        border: 1px solid #38bdf8;
        color: #0369a1;
        font-weight: 500;
    }

    .input-search::placeholder {
        color: #0284c7;
    }

    .input-search:focus {
        background-color: #bae6fd;
        border-color: #0ea5e9;
        box-shadow: none;
    }
</style>

<div class="container-fluid mt-4 px-1">
<div class="main-content">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 title-box">
        <h2 class="fw-bold m-0 title-text">
            👨‍🎓 Data Siswa
        </h2>

        <a href="{{ route('siswa.create') }}" class="btn btn-primary">
            ➕ Tambah Siswa
        </a>
    </div>

    <!-- NOTIF -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- SEARCH -->
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <input type="text" id="search" 
                class="form-control input-search" 
                placeholder="🔍 Cari nama siswa...">
        </div>
    </div>

    <!-- TABEL -->
    <div class="card shadow">
        <div class="table-responsive">
        <table class="table align-middle mb-0 text-center" id="tabelSiswa">

            <thead>
                <tr>
                    <th>No</th>
                    <th class="text-start">Nama</th>
                    <th>NISN</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($siswa as $s)
                <tr>

                    <td>
                        <span class="badge-absen">
                            {{ $s->no_absen }}
                        </span>
                    </td>

                    <td class="text-start fw-semibold">
                        {{ $s->nama }}
                    </td>

                    <td>
                        <span class="badge-nisn">
                            {{ $s->nisn }}
                        </span>
                    </td>

                    <td>
                        <a href="{{ route('siswa.edit', $s->id) }}" 
                           class="btn btn-warning btn-sm">
                            ✏️
                        </a>

                        <form action="{{ route('siswa.destroy', $s->id) }}" 
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus data?')">
                                🗑️
                            </button>
                        </form>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center p-4">
                        <em>Data siswa belum ada</em>
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
        </div>
    </div>

</div>
</div>

<script>
document.getElementById('search').addEventListener('keyup', function() {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#tabelSiswa tbody tr");

    rows.forEach(row => {
        let nama = row.children[1].textContent.toLowerCase();
        row.style.display = nama.includes(value) ? '' : 'none';
    });
});
</script>

@endsection