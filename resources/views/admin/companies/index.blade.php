@extends('templates.app')

@section('content')
    <div class="container mt-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <a href="{{ route('admin.dashboard') }}" class="btn btn-danger ms-2">Kembali ke Dashboard</a>
        <div class="d-flex justify-content-between mb-3">
            <h5 class="mt-3">Daftar Perusahaan</h5>
            <div>
                <a href="{{ route('admin.companies.create') }}" class="btn btn-success ms-2">Tambah Data</a>
                <a href="{{ route('admin.companies.trash') }}" class="btn btn-warning ms-2">Data Sampah</a>
                <a href="{{ route('admin.companies.export') }}" class="btn btn-secondary ms-2">Export (.xlsx)</a>
            </div>
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($companies as $company)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $company->name }}</td>
                        <td>{{ $company->email }}</td>
                        <td>{{ $company->address }}</td>
                        <td>{{ $company->phone }}</td>
                        <td>
                            <a href="{{ route('admin.companies.edit', $company->id) }}" class="btn btn-info btn-sm">Edit</a>

                            <form action="{{ route('admin.companies.destroy', $company->id) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
