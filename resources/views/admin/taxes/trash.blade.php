@extends('templates.app')

@section('content')
    <div class="container mt-3">
        {{-- Menampilkan pesan sukses dari Controller --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="m-0">Sampah Data Pajak (Soft Deleted)</h5>
            {{-- Tombol untuk kembali ke daftar utama --}}
            <a href="{{ route('admin.taxes.index') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Nama Pajak</th>
                    <th>Tingkat (Rate)</th>
                    <th>Deskripsi</th>
                    <th>Tanggal Hapus</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($taxes as $tax)
                    <tr>
                        <td>{{ $tax->name }}</td>
                        {{-- rate diformat sebagai persentase --}}
                        <td>{{ number_format($tax->rate * 100, 2) }} %</td>
                        <td>{{ $tax->description }}</td>
                        <td>{{ $tax->deleted_at->diffForHumans() }}</td>
                        <td>
                            {{-- FORM UNTUK RESTORE DATA (Mengembalikan) --}}
                            <form action="{{ route('admin.taxes.restore', $tax->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm">Kembalikan</button>
                            </form>

                            {{-- FORM UNTUK HAPUS PERMANEN --}}
                            <form action="{{ route('admin.taxes.forceDelete', $tax->id) }}" method="POST" style="display:inline-block; margin-left:5px;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus permanen? Data tidak dapat dikembalikan!')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data pajak di Sampah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
