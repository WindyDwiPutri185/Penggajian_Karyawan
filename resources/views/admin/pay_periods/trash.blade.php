@extends('templates.app')

@section('content')
    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-between mb-3">
            <h5 class="mt-3">Sampah Periode Gaji (Soft Deleted)</h5>
            <a href="{{ route('admin.pay_periods.index') }}" class="btn btn-primary mt-3">Kembali ke Daftar</a>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Nama Periode</th>
                    <th>Tanggal Hapus</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pay_periods as $period)
                    <tr>
                        <td>{{ $period->name }} ({{ $period->start_date->format('d/m/Y') }} -
                            {{ $period->end_date->format('d/m/Y') }})</td>
                        <td>{{ $period->deleted_at->diffForHumans() }}</td>
                        <td>
                            <form action="{{ route('admin.pay_periods.restore', $period->id) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm">Kembalikan</button>
                            </form>

                            <form action="{{ route('admin.pay_periods.forceDelete', $period->id) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus permanen? Data tidak dapat dikembalikan!')">Hapus</button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Tidak ada data di Sampah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
