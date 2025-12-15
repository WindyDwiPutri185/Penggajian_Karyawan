@extends('templates.app')

@section('content')
    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <a href="{{ route('admin.dashboard') }}" class="btn btn-danger me-2">Kembali ke Dashboard</a>
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.pay_periods.trash') }}" class="btn btn-warning me-2">Data Sampah</a>
            <a href="{{ route('admin.pay_periods.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('admin.pay_periods.create') }}" class="btn btn-success">Tambah Data</a>
        </div>

        <h5>Daftar Periode Gaji</h5>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Periode</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Akhir</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pay_periods as $index => $period)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $period->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($period->start_date)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($period->end_date)->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('admin.pay_periods.edit', $period->id) }}"
                                class="btn btn-primary btn-sm">Edit</a>

                            <form action="{{ route('admin.pay_periods.destroy', $period->id) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini ke sampah?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data periode gaji.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
