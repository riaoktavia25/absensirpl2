@extends('layouts.app')

@section('content')
<div class="container mt-4">

    {{-- ================= GURU ================= --}}
    @if(auth()->user()->role == 'guru')

    <!-- WELCOME -->
    <div class="text-center mb-5">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" 
             width="120" class="mb-3">

        <h2 class="fw-bold">Welcome to</h2>
        <h1 class="fw-bold text-primary">Absensi XI RPL 2</h1>

        <p class="text-muted">Sistem Absensi Digital Kelas XI RPL 2 🚀</p>
    </div>

    <!-- STATISTIK -->
    <div class="row g-4 text-center">

        <div class="col-md-3">
            <div class="card shadow border-0 p-4">
                <h6>Total Siswa</h6>
                <h2 class="fw-bold text-primary">{{ $totalSiswa ?? 0 }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0 p-4">
                <h6>Hadir</h6>
                <h2 class="fw-bold text-success">{{ $hadir ?? 0 }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0 p-4">
                <h6>Tidak Hadir</h6>
                <h2 class="fw-bold text-danger">{{ $tidakHadir ?? 0 }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0 p-4">
                <h6>Kehadiran</h6>
                <h2 class="fw-bold text-warning">{{ $persen ?? 0 }}%</h2>
            </div>
        </div>

    </div>

    <!-- PROGRESS -->
    <div class="card shadow border-0 mt-5">
        <div class="card-body">
            <h6 class="mb-3">Progress Kehadiran Hari Ini</h6>

            <div class="progress" style="height: 25px;">
                <div class="progress-bar bg-success" 
                     style="width: {{ $persen ?? 0 }}%">
                    {{ $persen ?? 0 }}%
                </div>
            </div>
        </div>
    </div>

    {{-- ================= SISWA ================= --}}
    @else

    <div class="text-center mb-5">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" 
             width="100" class="mb-3">

        <h2 class="fw-bold">Halo, {{ auth()->user()->nama_lengkap }}</h2>
        <p class="text-muted">Rekap Absensi Kamu</p>
    </div>

    <div class="row g-4 text-center">

        <div class="col-md-3">
            <div class="card shadow p-3 bg-success text-white">
                <h6>Hadir</h6>
                <h3>{{ $hadir ?? 0 }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow p-3 bg-warning text-dark">
                <h6>Izin</h6>
                <h3>{{ $izin ?? 0 }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow p-3 bg-info text-white">
                <h6>Sakit</h6>
                <h3>{{ $sakit ?? 0 }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow p-3 bg-danger text-white">
                <h6>Alfa</h6>
                <h3>{{ $alfa ?? 0 }}</h3>
            </div>
        </div>

    </div>

    @endif

</div>

<!-- STYLE -->
<style>
    img {
        border-radius: 50%;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    h1 {
        letter-spacing: 1px;
    }

    .card {
        border-radius: 15px;
        transition: 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
    }
</style>

@endsection