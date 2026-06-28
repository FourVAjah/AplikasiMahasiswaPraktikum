@extends('layouts.app')
@section('title', 'Edit Data Nilai')
@section('content')
<div class="container mt-4 mb-5">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Edit Data Nilai</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('nilai.update', $nilai->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="mahasiswa_id" class="form-label">Mahasiswa</label>
                    <select name="mahasiswa_id" id="mahasiswa_id"
                        class="form-select @error('mahasiswa_id') is-invalid @enderror" required>
                        <option value="">--- Pilih Mahasiswa ---</option>
                        @foreach($mahasiswas as $m)
                            <option value="{{ $m->id }}"
                                {{ old('mahasiswa_id', $nilai->mahasiswa_id) == $m->id ? 'selected' : '' }}>
                                {{ $m->nim }} - {{ $m->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('mahasiswa_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="mata_kuliah" class="form-label">Mata Kuliah</label>
                    <select name="mata_kuliah" id="mata_kuliah"
                        class="form-select @error('mata_kuliah') is-invalid @enderror" required>
                        <option value="">--- Pilih Mata Kuliah ---</option>
                        @foreach(['Algoritma 1','Algoritma 2','Pemrograman Visual 1','Pemrograman Visual 2','Pemrograman Web 1','Pemrograman Web 2','Pemrograman Web 3','Sistem Basis Data','Multimedia'] as $mk)
                            <option value="{{ $mk }}"
                                {{ old('mata_kuliah', $nilai->mata_kuliah) == $mk ? 'selected' : '' }}>
                                {{ $mk }}
                            </option>
                        @endforeach
                    </select>
                    @error('mata_kuliah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="nilai" class="form-label">Nilai</label>
                    <input type="number" name="nilai" id="nilai" min="0" max="100"
                        class="form-control @error('nilai') is-invalid @enderror"
                        value="{{ old('nilai', $nilai->nilai) }}" required>
                    @error('nilai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection