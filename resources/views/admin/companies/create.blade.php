@extends('templates.app')

@section('content')
<div class="container mt-3">
    <h3>Tambah Company</h3>
    <form action="{{ route('admin.companies.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Perusahaan</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <input name="address" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Telepon</label>
            <input name="phone" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Aksi</label>
            <input name="action" class="form-control" required>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.companies.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
