@extends('layouts.app')

@section('title', 'Dashboard TEFA PPLG')
@section('page_title', 'Dashboard')

@section('content')
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4 p-md-5">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="fw-bold mb-3">Dashboard Sistem Peminjaman Peralatan</h1>
                <p class="text-muted mb-0">
                    Aplikasi ini digunakan untuk mengelola data pengguna, peralatan, dan peminjaman peralatan
                    di Lab TEFA PPLG.
                </p>
            </div>
            <div class="col-lg-4 text-center mt-4 mt-lg-0">
                <div style="font-size: 5rem;">📊</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 text-center">
                <div style="font-size: 3rem;">👥</div>
                <h6 class="text-muted mt-2">Total Pengguna</h6>
                <h2 class="fw-bold">{{ $totalPengguna }}</h2>
                <a href="{{ route('pengguna.index') }}" class="btn btn-primary mt-2 w-100">
                    Buka Data Pengguna
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 text-center">
                <div style="font-size: 3rem;">🛠️</div>
                <h6 class="text-muted mt-2">Total Peralatan</h6>
                <h2 class="fw-bold">{{ $totalPeralatan }}</h2>
                <a href="{{ route('peralatan.index') }}" class="btn btn-success mt-2 w-100">
                    Buka Data Peralatan
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4 text-center">
                <div style="font-size: 3rem;">📋</div>
                <h6 class="text-muted mt-2">Total Peminjaman</h6>
                <h2 class="fw-bold">{{ $totalPeminjaman }}</h2>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-warning mt-2 w-100 text-white">
                    Buka Data Peminjaman
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-4">Pengguna Terbaru</h4>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Jurusan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestPenggunas as $pengguna)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $pengguna->nama }}</td>
                                    <td>{{ $pengguna->kelas }}</td>
                                    <td>{{ $pengguna->jurusan }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Belum ada data pengguna</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-4">Peminjaman Terbaru</h4>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Pengguna</th>
                                <th>Peralatan</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestPeminjamans as $peminjaman)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        {{ $peminjaman->pengguna->nama ?? '-' }}<br>
                                        <small class="text-muted">
                                            {{ $peminjaman->pengguna->kelas ?? '-' }}
                                        </small>
                                    </td>
                                    <td>{{ $peminjaman->peralatan->nama_peralatan ?? '-' }}</td>
                                    <td>{{ $peminjaman->jumlah_pinjam }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Belum ada data peminjaman</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection