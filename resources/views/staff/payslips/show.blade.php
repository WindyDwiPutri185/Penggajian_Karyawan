@extends('templates.app')

@section('content')
<div class="container mt-4">
    <h4>Detail Slip Gaji</h4>

    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <p><strong>Staff:</strong> {{ $payslip->staff->name ?? '-' }}</p>
            <p><strong>Periode Gaji:</strong> {{ $payslip->payPeriod->name ?? '-' }}</p>
            <p><strong>Gaji Pokok:</strong> Rp {{ number_format($payslip->basic_salary, 0, ',', '.') }}</p>
            <p><strong>Total Tunjangan:</strong> Rp {{ number_format($payslip->total_taxes, 0, ',', '.') }}</p>
            <p><strong>Total Potongan:</strong> Rp {{ number_format($payslip->total_deductions, 0, ',', '.') }}</p>
            <p><strong>Gaji Bersih:</strong> Rp {{ number_format($payslip->net_salary, 0, ',', '.') }}</p>
            <p><strong>Status:</strong> {{ ucfirst($payslip->status ?? '-') }}</p>
            <p><strong>Tanggal Pembayaran:</strong> {{ $payslip->payment_date ? $payslip->payment_date->format('d/m/Y') : '-' }}</p>
            <p><strong>Catatan:</strong> {{ $payslip->notes ?? '-' }}</p>
        </div>
        <div class="card-footer">
            <a href="{{ route('staff.payslip.download', $payslip->id) }}" class="btn btn-secondary">Download PDF</a>
            <a href="{{ route('staff.payslips') }}" class="btn btn-primary">Kembali</a>
        </div>
    </div>
</div>
@endsection
