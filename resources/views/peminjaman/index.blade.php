<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
            font-family:'Segoe UI',sans-serif;
        }

        .sidebar{
            width:250px;
            min-height:100vh;
            position:fixed;
            left:0;
            top:0;
            background:#0f172a;
            color:white;
            padding:20px;
        }

        .sidebar h3{
            margin-bottom:30px;
            text-align:center;
        }

        .sidebar a{
            display:block;
            color:#cbd5e1;
            text-decoration:none;
            padding:12px;
            border-radius:10px;
            margin-bottom:8px;
        }

        .sidebar a:hover{
            background:#1e293b;
            color:white;
        }

        .content{
            margin-left:270px;
            padding:25px;
        }

        .topbar{
            background:white;
            padding:20px;
            border-radius:15px;
            box-shadow:0 2px 10px rgba(0,0,0,0.08);
            margin-bottom:20px;
        }

        .card-custom{
            background:white;
            border-radius:15px;
            padding:20px;
            box-shadow:0 2px 10px rgba(0,0,0,0.08);
        }

        @media(max-width:768px){
            .sidebar{
                width:100%;
                position:relative;
                min-height:auto;
            }

            .content{
                margin-left:0;
            }
        }
    </style>
</head>
<body>
    
@extends('layouts.app')

<div class="sidebar">
    <h3>TEFA PPLG</h3>

    <a href="/dashboard">
        <i class="bi bi-speedometer2"></i>
        Dashboard
    </a>

    <a href="/pengguna">
        <i class="bi bi-people"></i>
        Pengguna
    </a>

    <a href="/peralatan">
        <i class="bi bi-tools"></i>
        Peralatan
    </a>

    <a href="/peminjaman">
        <i class="bi bi-journal-text"></i>
        Peminjaman
    </a>
</div>

<div class="content">

    <div class="topbar">
        <h3 class="mb-0">Data Peminjaman</h3>
    </div>

    <div class="card-custom">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Data Peminjaman</h4>

            <a href="{{ route('peminjaman.create') }}"
               class="btn btn-primary">
                + Tambah Peminjaman
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Pengguna</th>
                        <th>Peralatan</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Jumlah Pinjam</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $peminjaman)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{ $peminjaman->pengguna->nama }}<br>
                                <small class="text-muted">
                                    {{ $peminjaman->pengguna->kelas }} - {{ $peminjaman->pengguna->jurusan }}
                                </small>
                            </td>
                            <td>{{ $peminjaman->peralatan->nama_peralatan }}</td>
                            <td>{{ $peminjaman->tanggal_pinjam }}</td>
                            <td>{{ $peminjaman->tanggal_kembali ?? '-' }}</td>
                            <td>{{ $peminjaman->jumlah_pinjam }}</td>
                            <td>
                                <a href="{{ route('peminjaman.edit', $peminjaman->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('peminjaman.destroy', $peminjaman->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin hapus data ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data peminjaman</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>