@extends('templates.app')

@section('content')
    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-between mb-3">
            <h5>Sampah Slip Gaji</h5>
            <a href="{{ route('admin.payslips.index') }}" class="btn btn-primary">Kembali ke Daftar</a>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Staff</th>
                    <th>Periode Gaji</th>
                    <th>Gaji Bersih</th>
                    <th>Tanggal Terhapus</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payslips as $payslip)
                    <tr>
                        <td>{{ $payslip->staff->name }}</td>
                        <td>{{ $payslip->payPeriod->name ?? 'N/A' }}</td>
                        <td>Rp {{ number_format($payslip->net_salary, 0, ',', '.') }}</td>
                        <td>{{ $payslip->deleted_at->diffForHumans() }}</td>
                        <td>
                            <form action="{{ route('admin.payslips.restore', $payslip->id) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm">Kembalikan</button>
                            </form>
                            <form action="{{ route('admin.payslips.delete_permanent', $payslip->id) }}" method="POST"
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
                        <td colspan="5" class="text-center">Tidak ada data di Sampah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
