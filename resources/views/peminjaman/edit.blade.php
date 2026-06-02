<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peminjaman</title>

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
        <h3 class="mb-0">Edit Peminjaman</h3>
    </div>

    <div class="card-custom">

        <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Pengguna</label>
                <select name="pengguna_id"
                        class="form-select @error('pengguna_id') is-invalid @enderror">
                    <option value="">-- Pilih Pengguna --</option>
                    @foreach($penggunas as $pengguna)
                        <option value="{{ $pengguna->id }}"
                            {{ old('pengguna_id', $peminjaman->pengguna_id) == $pengguna->id ? 'selected' : '' }}>
                            {{ $pengguna->nama }} - {{ $pengguna->kelas }} - {{ $pengguna->jurusan }}
                        </option>
                    @endforeach
                </select>
                @error('pengguna_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Peralatan</label>
                <select name="peralatan_id"
                        class="form-select @error('peralatan_id') is-invalid @enderror">
                    <option value="">-- Pilih Peralatan --</option>
                    @foreach($peralatans as $peralatan)
                        <option value="{{ $peralatan->id }}"
                            {{ old('peralatan_id', $peminjaman->peralatan_id) == $peralatan->id ? 'selected' : '' }}>
                            {{ $peralatan->nama_peralatan }}
                        </option>
                    @endforeach
                </select>
                @error('peralatan_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Pinjam</label>
                <input type="date"
                       name="tanggal_pinjam"
                       class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                       value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam) }}">
                @error('tanggal_pinjam')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Kembali</label>
                <input type="date"
                       name="tanggal_kembali"
                       class="form-control @error('tanggal_kembali') is-invalid @enderror"
                       value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali) }}">
                @error('tanggal_kembali')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Jumlah Pinjam</label>
                <input type="number"
                       name="jumlah_pinjam"
                       class="form-control @error('jumlah_pinjam') is-invalid @enderror"
                       value="{{ old('jumlah_pinjam', $peminjaman->jumlah_pinjam) }}">
                @error('jumlah_pinjam')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>

    </div>

</div>

</body>
</html>