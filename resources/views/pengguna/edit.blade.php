@extends('layouts.app')

@section('title', 'Edit Pengguna')
@section('page_title', 'Edit Pengguna')

@section('content')
<div class="content-card">
    <div class="p-4">
        <form action="{{ route('pengguna.update', $pengguna->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text"
                       name="nama"
                       class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama', $pengguna->nama) }}"
                       placeholder="Masukkan nama pengguna">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kelas</label>
                <input type="text"
                       name="kelas"
                       class="form-control @error('kelas') is-invalid @enderror"
                       value="{{ old('kelas', $pengguna->kelas) }}"
                       placeholder="Masukkan kelas">
                @error('kelas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Jurusan</label>
                <input type="text"
                       name="jurusan"
                       class="form-control @error('jurusan') is-invalid @enderror"
                       value="{{ old('jurusan', $pengguna->jurusan) }}"
                       placeholder="Masukkan jurusan">
                @error('jurusan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">No HP</label>
                <input type="text"
                       name="no_hp"
                       class="form-control @error('no_hp') is-invalid @enderror"
                       value="{{ old('no_hp', $pengguna->no_hp) }}"
                       placeholder="Masukkan nomor HP">
                @error('no_hp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('pengguna.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@endsection