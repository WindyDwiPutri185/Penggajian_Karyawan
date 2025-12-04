@extends('templates.app')

@section('content')
    <div class="container mt-3">

        {{-- Menampilkan pesan sukses setelah data diperbarui --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="m-0">Edit Data Absensi: {{ $attendance->staff->name ?? 'N/A' }} ({{ $attendance->date }})</h5>
            <a href="{{ route('admin.attendances.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>

        {{-- Form Edit, menggunakan PUT method --}}
        <form action="{{ route('admin.attendances.update', $attendance->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Staf ID (Dropdown) --}}
            <div class="mb-3">
                <label for="staff_id" class="form-label">Nama Staf</label>
                {{-- Variabel $staffs harus dikirim dari controller --}}
                <select class="form-select @error('staff_id') is-invalid @enderror" id="staff_id" name="staff_id" required>
                    <option value="">-- Pilih Staf --</option>
                    @foreach ($staffs as $staff)
                        <option value="{{ $staff->id }}"
                            {{ old('staff_id', $attendance->staff_id) == $staff->id ? 'selected' : '' }}>
                            {{ $staff->name }}
                        </option>
                    @endforeach
                </select>
                @error('staff_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tanggal Absensi --}}
            <div class="mb-3">
                <label for="date" class="form-label">Tanggal</label>
                <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date"
                    value="{{ old('date', $attendance->date) }}" required>
                @error('date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                {{-- Check In Time --}}
                <div class="col-md-6 mb-3">
                    <label for="check_in" class="form-label">Check In (HH:MM:SS)</label>
                    <input type="time" step="1" class="form-control @error('check_in') is-invalid @enderror" id="check_in" name="check_in"
                        value="{{ old('check_in', $attendance->check_in) }}">
                    @error('check_in')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Check Out Time --}}
                <div class="col-md-6 mb-3">
                    <label for="check_out" class="form-label">Check Out (HH:MM:SS)</label>
                    <input type="time" step="1" class="form-control @error('check_out') is-invalid @enderror" id="check_out" name="check_out"
                        value="{{ old('check_out', $attendance->check_out) }}">
                    @error('check_out')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Status Absensi --}}
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                    <option value="">-- Pilih Status --</option>
                    {{-- Status yang disupport oleh AttendanceController --}}
                    @php
                        $statuses = ['present' => 'Hadir', 'late' => 'Terlambat', 'absent' => 'Tanpa Keterangan', 'sick' => 'Sakit', 'leave' => 'Cuti'];
                    @endphp
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}"
                            {{ old('status', $attendance->status) == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Catatan --}}
            <div class="mb-3">
                <label for="notes" class="form-label">Catatan (Opsional)</label>
                <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes">{{ old('notes', $attendance->notes) }}</textarea>
                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.attendances.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
