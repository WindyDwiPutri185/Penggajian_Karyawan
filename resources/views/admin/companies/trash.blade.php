@extends('templates.app')

@section('content')
    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-between mb-3">
            <h5 class="mt-3">Sampah Data Perusahaan (Soft Deleted)</h5>
            <a href="{{ route('admin.companies.index') }}" class="btn btn-primary mt-3">Kembali ke Daftar</a>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Nama Perusahaan</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Tanggal Hapus</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Loop melalui data perusahaan yang hanya dihapus (onlyTrashed) --}}
                @forelse ($companies as $company)
                    <tr>
                        <td>{{ $company->name }}</td>
                        <td>{{ $company->email }}</td>
                        <td>{{ $company->address }}</td>
                        <td>{{ $company->deleted_at->diffForHumans() }}</td>
                        <td>
                            {{-- FORM UNTUK RESTORE DATA --}}
                            <form action="{{ route('admin.companies.restore', $company->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm">Kembalikan</button>
                            </form>

                            {{-- FORM UNTUK HAPUS PERMANEN --}}
                            <form action="{{ route('admin.companies.forceDelete', $company->id) }}" method="POST" style="display:inline-block; margin-left:5px;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data perusahaan di Sampah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
