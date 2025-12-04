@extends('templates.app')

@section('content')
<div class="container mt-3">
    <h3>Edit Company</h3>
    <form action="{{ route('admin.companies.update', $company->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Perusahaan</label>
            <input type="text" name="name" class="form-control" value="{{ $company->name }}" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="address" class="form-control" value="{{ $company->address }}" required>
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ $company->phone }}" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <input type="email" name="email" class="form-control" value="{{ $company->email }}" required>
        </div>
        <div class="mb-3">
            <label>Aksi</label>
            <input type="text"name="action" class="form-control">{{ $company->action }}</input>
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('admin.companies.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
