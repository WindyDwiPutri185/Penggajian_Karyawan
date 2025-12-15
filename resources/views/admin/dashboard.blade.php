@extends('templates.app')

@section('title','Admin Dashboard')
@php
    use App\Models\Staff;
    use App\Models\Company;
    use App\Models\Attendance;
    use App\Models\Payslip;
@endphp

@section('content')
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 bg-primary text-white p-3" style="min-height: 100vh;">
                <h4 class="mb-4"><i class="fas fa-building"></i> Admin Panel</h4>
                <nav class="nav flex-column">
                    <a class="nav-link active text-white" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <hr class="bg-light">
                    <h6 class="text-uppercase text-light mb-2">Master Data</h6>

                    <a class="nav-link text-white" href="{{ route('admin.companies.index') }}">
                        <i class="fas fa-building"></i> Companies
                    </a>
                    <a class="nav-link text-white" href="{{ route('admin.staff.index') }}">
                        <i class="fas fa-building"></i> Add Staff
                    </a>
                    <a class="nav-link text-white" href="{{ route('admin.positions.index') }}">
                        <i class="fas fa-user-tie"></i> Positions
                    </a>
                    <a class="nav-link text-white" href="{{ route('admin.pay_periods.index') }}">
                        <i class="fas fa-calendar-alt"></i> Pay Periods
                    </a>
                    <a class="nav-link text-white" href="{{ route('admin.deductions.index') }}">
                        <i class="fas fa-minus-circle"></i> Deductions
                    </a>
                    <a class="nav-link text-white" href="{{ route('admin.taxes.index') }}">
                        <i class="fas fa-percentage"></i> Taxes
                    </a>
                    <hr class="bg-light">
                    <h6 class="text-uppercase text-light mb-2">Operations</h6>
                    <a class="nav-link text-white" href="{{ route('admin.attendances.index') }}">
                        <i class="fas fa-clock"></i> Attendances
                    </a>
                    <a class="nav-link text-white" href="{{ route('admin.payslips.index') }}">
                        <i class="fas fa-file-invoice-dollar"></i> Payslips
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
                    <div>
                        <span class="text-muted">Welcome, {{ session('staff_name') }}!</span>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-2x mb-2"></i>
                                {{-- Staff sudah benar (Staff) --}}
                                <h4>{{ Staff::count() }}</h4>
                                <p class="mb-0">Total Staff</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-building fa-2x mb-2"></i>
                                {{-- PERBAIKAN: companies -> Company --}}
                                <h4>{{ Company::count() }}</h4>
                                <p class="mb-0">Companies</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-clock fa-2x mb-2"></i>
                                {{-- PERBAIKAN: attendances -> Attendance --}}
                                <h4>{{ Attendance::where('status', 'present')->where('date', now()->toDateString())->count() }}</h4>
                                <p class="mb-0">Present Today</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-file-invoice-dollar fa-2x mb-2"></i>
                                {{-- PERBAIKAN: Payslips -> Payslip (Asumsi Model tunggal) --}}
                                <h4>{{ Payslip::where('status', 'paid')->count() }}</h4>
                                <p class="mb-0">Paid Payslips</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-plus-circle"></i> Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6 mb-3">
                                        <a href="{{ route('admin.companies.create') }}"
                                            class="btn btn-outline-primary w-100">
                                            <i class="fas fa-building"></i> Add Company
                                        </a>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <a href="{{ route('admin.positions.create') }}"
                                            class="btn btn-outline-success w-100">
                                            <i class="fas fa-user-tie"></i> Add Position
                                        </a>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <a href="{{ route('admin.attendances.create') }}"
                                            class="btn btn-outline-warning w-100">
                                            <i class="fas fa-clock"></i> Add Attendance
                                        </a>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <a href="{{ route('admin.payslips.create') }}" class="btn btn-outline-info w-100">
                                            <i class="fas fa-file-invoice-dollar"></i> Create Payslip
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-download"></i> Export Data</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6 mb-3">
                                        <a href="{{ route('admin.attendances.export') }}"
                                            class="btn btn-outline-secondary w-100">
                                            <i class="fas fa-file-excel"></i> Attendances
                                        </a>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <a href="{{ route('admin.payslips.export') }}"
                                            class="btn btn-outline-secondary w-100">
                                            <i class="fas fa-file-excel"></i> Payslips
                                        </a>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <a href="{{ route('admin.companies.export') }}"
                                            class="btn btn-outline-secondary w-100">
                                            <i class="fas fa-file-excel"></i> Companies
                                        </a>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <a href="{{ route('admin.positions.export') }}"
                                            class="btn btn-outline-secondary w-100">
                                            <i class="fas fa-file-excel"></i> Positions
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-history"></i> Recent Activity</h5>
                            </div>
                            <div class="card-body">
                                <div class="list-group list-group-flush">
                                    {{-- PERBAIKAN: attendances -> Attendance --}}
                                    @foreach (Attendance::with('staff')->latest()->take(5)->get() as $attendance)
                                        <div class="list-group-item">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1">{{ $attendance->staff ? $attendance->staff->name : 'Unknown Staff' }}</h6>
                                                {{-- PERHATIAN: Pastikan kolom 'date' di tabel attendances di-cast sebagai date/datetime di Attendance Model. --}}
                                                <small>{{ $attendance->date->format('d M Y') }}</small>
                                            </div>
                                            <p class="mb-1">Attendance: {{ ucfirst($attendance->status) }}</p>
                                            <small class="text-muted">Hours worked:
                                                {{ $attendance->hours_worked }}</small>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
