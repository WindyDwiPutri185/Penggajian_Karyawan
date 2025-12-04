@extends('templates.app')

@section('content')
    <div class="container mt-3">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="m-0">Tambah Pajak Baru</h5>
            <a href="{{ route('admin.taxes.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <form action="{{ route('admin.taxes.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Nama Pajak</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="rate" class="form-label">Tingkat Pajak (Desimal, misal 0.10 untuk 10%)</label>
                <input type="number" step="0.001" class="form-control @error('rate') is-invalid @enderror" id="rate" name="rate" value="{{ old('rate') }}" required min="0" max="1">
                @error('rate')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Masukkan nilai desimal antara 0.00 hingga 1.00 (misalnya, 0.10 untuk 10%).</small>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi (Opsional)</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan Pajak</button>
            <a href="{{ route('admin.taxes.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
