@extends('templates.app')

@section('content')
    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-between mb-3">
            <h5 class="mt-3">Sampah Data Potongan Gaji (Soft Deleted)</h5>
            <a href="{{ route('admin.deductions.index') }}" class="btn btn-primary mt-3">Kembali</a>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Nama Potongan</th>
                    <th>Jumlah</th>
                    <th>Tanggal Hapus</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($deductions as $deduction)
                    <tr>
                        <td>{{ $deduction->name }}</td>
                        <td>Rp {{ number_format($deduction->amount, 0, ',', '.') }}</td>
                        <td>{{ $deduction->deleted_at->diffForHumans() }}</td>
                        <td>
                            {{-- FORM UNTUK RESTORE DATA --}}
                            <form action="{{ route('admin.deductions.restore', $deduction->id) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm">Kembalikan</button>
                            </form>

                            {{-- FORM UNTUK HAPUS PERMANEN --}}
                            <form action="{{ route('admin.deductions.delete_permanent', $deduction->id) }}" method="POST"
                                style="display:inline-block; margin-left:5px;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus permanen? Data tidak dapat dikembalikan!')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada data potongan di Sampah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
