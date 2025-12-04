@extends('templates.app')

@section('content')
    <a href="{{ route('staff.dashboard') }}" class="btn btn-danger ms-2 mt-4">Kembali ke Dashboard</a>

    <div class="container mt-4">
        <h4>Slip Gaji Saya</h4>

        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Periode</th>
                    <th>Gaji Bersih</th>
                    <th>Tanggal Pembayaran</th>
                    <th>Status Bayar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payslips as $payslip)
                    <tr>
                        <td>{{ $payslip->payPeriod->name ?? '-' }}</td>
                        <td>Rp {{ number_format($payslip->net_salary, 0, ',', '.') }}</td>
                        <td>{{ $payslip->payment_date ? $payslip->payment_date->format('d/m/Y') : '-' }}</td>
                        <td>
                            @if (isset($payslip->is_paid) && $payslip->is_paid)
                                <span class="badge bg-success">Sudah Dibayar</span>
                            @else
                                <span class="badge bg-danger">Belum Dibayar</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('staff.payslip.show', $payslip->id) }}"
                                class="btn btn-sm btn-primary">Detail</a>
                            <a href="{{ route('staff.payslip.download', $payslip->id) }}"
                                class="btn btn-sm btn-secondary">PDF</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada slip gaji.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
