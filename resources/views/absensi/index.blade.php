@extends('layouts.app')

@section('content')

<style>
body {
    background: linear-gradient(135deg, #dbeafe, #1e3a8a);
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
}

.main-content {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    padding: 20px 10px;
    width: 100%;
}

.title-box {
    background: rgba(255,255,255,0.7);
    padding: 15px 20px;
    border-radius: 12px;
}

.card {
    border-radius: 15px;
    border: none;
}

thead th {
    background-color: #1e3a8a;
    color: white;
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

/* 🔵 INPUT BIRU MUDA */
.input-biru {
    background-color: #e0f2fe;
    border: 1px solid #38bdf8;
    color: #0369a1;
    font-weight: 500;
}

.input-biru:focus {
    background-color: #bae6fd;
    border-color: #0ea5e9;
    box-shadow: none;
}

/* 🔘 BUTTON DOWNLOAD */
.btn-download {
    background: #0ea5e9;
    color: white;
    border-radius: 10px;
    padding: 8px 16px;
    font-weight: 500;
    border: none;
}

.btn-download:hover {
    background: #0284c7;
}

.table-responsive {
    width: 100%;
}
</style>

<div class="container-fluid mt-4 px-1">
<div class="main-content">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 title-box">
        <h4 class="fw-bold m-0" style="color:#1e3a8a;">
            📊 Absensi Siswa
        </h4>

        <form action="{{ route('export') }}" method="POST" class="d-flex gap-2">
            @csrf

            <!-- JENIS -->
            <select name="type" class="form-select input-biru" id="type" onchange="ubahInput()" required>
                <option value="">Jenis</option>
                <option value="hari">Harian</option>
                <option value="minggu">Mingguan</option>
                <option value="bulan">Bulanan</option>
                <option value="tahun">Tahunan</option>
                <option value="range">Range</option>
            </select>

            <!-- INPUT DINAMIS -->
            <div id="inputArea" class="d-flex gap-2"></div>

            <!-- BUTTON DOWNLOAD -->
            <button class="btn-download">
                ⬇ Download
            </button>
        </form>
    </div>

    <!-- NOTIF -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- FORM ABSENSI -->
    <form action="{{ route('absensi.store') }}" method="POST">
        @csrf

        <!-- TANGGAL -->
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <input type="date" name="tanggal" 
                    class="form-control input-biru" 
                    value="{{ date('Y-m-d') }}">
            </div>
        </div>

        <!-- TABEL -->
        <div class="card shadow">
            <div class="table-responsive">
            <table class="table align-middle mb-0 text-center">

                <thead>
                    <tr>
                        <th>No</th>
                        <th class="text-start">Nama</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($siswa as $s)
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
                            <select name="status[{{ $s->id }}]" 
                                class="form-select text-center input-biru">
                                <option value="hadir">Hadir</option>
                                <option value="izin">Izin</option>
                                <option value="sakit">Sakit</option>
                                <option value="alfa">Alfa</option>
                            </select>
                        </td>

                    </tr>
                    @endforeach
                </tbody>

            </table>
            </div>
        </div>

        <!-- BUTTON SIMPAN -->
        <button class="btn btn-primary mt-3 w-100">
            💾 Simpan Absensi
        </button>

    </form>

</div>
</div>

<script>
function ubahInput() {
    let type = document.getElementById('type').value;
    let area = document.getElementById('inputArea');

    if (type === 'hari') {
        area.innerHTML = `<input type="date" name="tanggal" class="form-control input-biru">`;
    } 
    else if (type === 'minggu') {
        area.innerHTML = `
            <select name="minggu" class="form-select input-biru">
                <option value="">Minggu</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
            </select>
            <input type="month" name="bulan" class="form-control input-biru">
        `;
    } 
    else if (type === 'bulan') {
        area.innerHTML = `<input type="month" name="bulan" class="form-control input-biru">`;
    } 
    else if (type === 'tahun') {
        area.innerHTML = `<input type="number" name="tahun" class="form-control input-biru" placeholder="2026">`;
    } 
    else if (type === 'range') {
        area.innerHTML = `
            <input type="date" name="dari" class="form-control input-biru">
            <input type="date" name="sampai" class="form-control input-biru">
        `;
    } 
    else {
        area.innerHTML = '';
    }
}
</script>

@endsection