@extends('templates.app')

@section('content')
    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <a href="{{ route('admin.dashboard') }}" class="btn btn-danger me-2">Kembali ke Dashboard</a>
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.payslips.trash') }}" class="btn btn-warning me-2">Data Sampah</a>
            <a href="{{ route('admin.payslips.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('admin.payslips.create') }}" class="btn btn-primary">Buat Slip Gaji</a>
        </div>
        <h5>Daftar Slip Gaji</h5>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Staff</th>
                    <th>Periode Gaji</th>
                    <th>Gaji Pokok</th>
                    <th>Tunjangan</th>
                    <th>Potongan</th>
                    <th>Gaji Bersih</th>
                    <th>Tanggal Terbit</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payslips as $payslip)
                    <tr>
                        <td>{{ $payslip->staff->name }}</td>
                        <td>{{ $payslip->payPeriod->name ?? 'N/A' }}</td>
                        <td>Rp {{ number_format($payslip->basic_salary, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($payslip->total_taxes, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($payslip->total_deductions, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($payslip->net_salary, 0, ',', '.') }}</td>

                        {{-- Tanggal Terbit --}}
                        <td>{{ $payslip->payment_date->format('d/m/Y') }}</td>

                        {{-- Status --}}
                        <td>{{ ucfirst($payslip->status) }}</td>

                        <td class="d-flex gap-2">
                            <a href="{{ route('admin.payslips.edit', $payslip->id) }}"
                                class="btn btn-sm btn-primary">Edit</a>

                            <form action="{{ route('admin.payslips.delete', $payslip->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus slip gaji?')"
                                    class="btn btn-sm btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center">Belum ada data slip gaji.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
@endsection
