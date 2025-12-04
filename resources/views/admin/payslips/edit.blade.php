@extends('templates.app')

@section('content')
    <div class="container mt-3">
        <h5>Edit Slip Gaji</h5>
        <a href="{{ route('admin.payslips.index') }}" class="btn btn-secondary mb-3">Kembali ke Daftar</a>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.payslips.update', $payslip) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Staff</label>
                <select name="staff_id" class="form-control" required>
                    <option value="">-- Pilih Staff --</option>
                    @foreach ($staffs as $staff)
                        <option value="{{ $staff->id }}" {{ $payslip->staff_id == $staff->id ? 'selected' : '' }}>
                            {{ $staff->name }} ({{ $staff->position->name ?? 'N/A' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Periode Gaji</label>
                <select name="pay_period_id" class="form-control" required>
                    <option value="">-- Pilih Periode --</option>
                    @foreach ($pay_periods as $period)
                        <option value="{{ $period->id }}" {{ $payslip->pay_period_id == $period->id ? 'selected' : '' }}>
                            {{ $period->name }} ({{ $period->start_date->format('d/m/Y') }} -
                            {{ $period->end_date->format('d/m/Y') }})
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Gaji Pokok</label>
                <input type="number" name="basic_salary" class="form-control" value="{{ $payslip->basic_salary }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tunjangan</label>
                <input type="number" name="total_taxes" class="form-control" value="{{ $payslip->total_taxes }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Potongan</label>
                <input type="number" name="total_deductions" class="form-control"
                    value="{{ $payslip->total_deductions }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Gaji Bersih</label>
                <input type="number" name="net_salary" class="form-control" value="{{ $payslip->net_salary }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Terbit</label>
                <input type="date" name="payment_date" class="form-control"
                    value="{{ $payslip->payment_date->format('Y-m-d') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="pending" {{ $payslip->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ $payslip->status == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="failed" {{ $payslip->status == 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Catatan</label>
                <textarea name="notes" class="form-control">{{ $payslip->notes }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
@endsection
