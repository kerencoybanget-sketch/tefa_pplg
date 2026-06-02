<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peralatan</title>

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
        <h3 class="mb-0">Edit Peralatan</h3>
    </div>

    <div class="card-custom">

        <form action="{{ route('peralatan.update', $peralatan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Peralatan</label>
                <input type="text"
                       name="nama_peralatan"
                       class="form-control @error('nama_peralatan') is-invalid @enderror"
                       value="{{ old('nama_peralatan', $peralatan->nama_peralatan) }}">
                @error('nama_peralatan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text"
                       name="kategori"
                       class="form-control @error('kategori') is-invalid @enderror"
                       value="{{ old('kategori', $peralatan->kategori) }}">
                @error('kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Stok</label>
                <input type="number"
                       name="jumlah_stok"
                       class="form-control @error('jumlah_stok') is-invalid @enderror"
                       value="{{ old('jumlah_stok', $peralatan->jumlah_stok) }}">
                @error('jumlah_stok')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Kondisi</label>
                <input type="text"
                       name="kondisi"
                       class="form-control @error('kondisi') is-invalid @enderror"
                       value="{{ old('kondisi', $peralatan->kondisi) }}">
                @error('kondisi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('peralatan.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>

    </div>

</div>

</body>
</html>