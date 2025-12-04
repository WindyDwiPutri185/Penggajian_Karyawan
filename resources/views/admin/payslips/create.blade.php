@extends('templates.app')
@section('content')
    <div class="container mt-4">
        <h3>Buat Slip Gaji Baru</h3>
        <div class="card mt-3">
            <div class="card-body">
                <form action="{{ route('admin.payslips.store') }}" method="POST">
                    @csrf

                    {{-- Staff --}}
                    <div class="mb-3">
                        <label class="form-label">Staff</label>
                        <select name="staff_id" class="form-control" required>
                            <option value="">-- Pilih Staff --</option>
                            @foreach ($staffs as $staff)
                                <option value="{{ $staff->id }}" {{ old('staff_id') == $staff->id ? 'selected' : '' }}>
                                    {{ $staff->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('staff_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Pay Period --}}
                    <div class="mb-3">
                        <label class="form-label">Periode Gaji</label>
                        <select name="pay_period_id" class="form-control" required>
                            <option value="">-- Pilih Periode --</option>
                            @foreach ($pay_periods as $period)
                                <option value="{{ $period->id }}" {{ old('pay_period_id') == $period->id ? 'selected' : '' }}>
                                    {{ $period->name }}
                                    ({{ \Carbon\Carbon::parse($period->start_date)->format('d/m/Y') }}
                                    - {{ \Carbon\Carbon::parse($period->end_date)->format('d/m/Y') }})
                                </option>
                            @endforeach
                        </select>
                        @error('pay_period_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Gaji Pokok --}}
                    <div class="mb-3">
                        <label class="form-label">Gaji Pokok</label>
                        <input type="number" id="base_salary" name="base_salary" class="form-control"
                            value="{{ old('base_salary') }}" required>
                        @error('base_salary')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Tunjangan --}}
                    <div class="mb-3">
                        <label class="form-label">Tunjangan</label>
                        <input type="number" id="allowance" name="allowance" class="form-control"
                            value="{{ old('allowance', 0) }}">
                        @error('allowance')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Potongan --}}
                    <div class="mb-3">
                        <label class="form-label">Potongan</label>
                        <input type="number" id="deductions_amount" name="deductions_amount" class="form-control"
                            value="{{ old('deductions_amount', 0) }}">
                        @error('deductions_amount')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Gaji Bersih --}}
                    <div class="mb-3">
                        <label class="form-label">Gaji Bersih</label>
                        <input type="number" id="net_salary" name="net_salary" class="form-control"
                            value="{{ old('net_salary') }}" readonly>
                        @error('net_salary')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control" required>
                            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('status')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Notes --}}
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                        @error('notes')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Slip Gaji</button>
                    <a href="{{ route('admin.payslips.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>

    {{-- Script untuk hitung gaji bersih --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const base = document.getElementById('base_salary');
            const allowance = document.getElementById('allowance');
            const deductions = document.getElementById('deductions_amount');
            const net = document.getElementById('net_salary');

            function calculateNet() {
                const b = parseFloat(base.value) || 0;
                const a = parseFloat(allowance.value) || 0;
                const d = parseFloat(deductions.value) || 0;
                net.value = (b + a - d).toFixed(2);
            }

            [base, allowance, deductions].forEach(el => el.addEventListener('input', calculateNet));
        });
    </script>
@endsection
