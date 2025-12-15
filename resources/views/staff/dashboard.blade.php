@extends('templates.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <!-- SIDEBAR -->
            <div class="col-md-2 bg-primary text-white p-3" style="min-height: 100vh;">
                <h4 class="mb-4">Staff Panel</h4>
                <nav class="nav flex-column">
                    <a class="nav-link active text-white" href="{{ route('staff.dashboard') }}">Dashboard</a>
                    <a class="nav-link active text-white" href="{{ route('staff.profile') }}">Profil Saya</a>
                    <a class="nav-link active text-white" href="{{ route('staff.payslips') }}">Slip Gaji Saya</a>
                </nav>
            </div>

            <!-- CONTENT -->
            <div class="col-md-9">
                <h4>Selamat Datang, {{ $staff->name }}</h4>

                <div class="row mt-3">

                    <!-- Kartu Profil -->
                    <div class="col-md-6 mb-3">
                        <div class="card shadow-sm">
                            <div class="card-header bg-success text-white">
                                Informasi Staff
                            </div>
                            <div class="card-body">
                                <p><strong>Nama:</strong> {{ $staff->name }}</p>
                                @if($staff->phone)
                                    <p><strong>No. HP:</strong> {{ $staff->phone }}</p>
                                @endif
                                @if($staff->address)
                                    <p><strong>Alamat:</strong> {{ $staff->address }}</p>
                                @endif
                                @if(!$staff->phone && !$staff->address)
                                    <p class="text-muted">Informasi kontak belum diisi. Silakan update di halaman profil.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Slip Gaji Terbaru -->
                    <div class="col-md-6 mb-3">
                        <div class="card shadow-sm">
                            <div class="card-header bg-info text-white">
                                Slip Gaji Terbaru
                            </div>
                            <div class="card-body">
                                @if ($latestPayslip)
                                    <p><strong>Periode:</strong> {{ $latestPayslip->payPeriod->name ?? '-' }}</p>
                                    <p><strong>Gaji Bersih:</strong> Rp
                                        {{ number_format($latestPayslip->net_salary, 0, ',', '.') }}</p>
                                    <p><strong>Tanggal Pembayaran:</strong>
                                        {{ $latestPayslip->payment_date->format('d/m/Y') }}</p>
                                    <a href="{{ route('staff.payslip.show', $latestPayslip->id) }}"
                                        class="btn btn-primary btn-sm">Lihat Detail</a>
                                    <a href="{{ route('staff.payslip.download', $latestPayslip->id) }}"
                                        class="btn btn-secondary btn-sm">Download PDF</a>
                                @else
                                    <p class="text-muted">Belum ada slip gaji.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Jumlah Slip Gaji -->
                    <div class="col-md-12 mt-3">
                        <div class="card shadow-sm">
                            <div class="card-header bg-secondary text-white">
                                Statistik Slip Gaji
                            </div>
                            <div class="card-body">
                                <p>Total Slip Gaji: {{ $totalSlip }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Absensi Hari Ini -->
                    <div class="col-md-12 mt-3">
                        <div class="card shadow-sm">
                            <div class="card-header bg-warning text-white">
                                Absensi Hari Ini
                            </div>
                            <div class="card-body">
                                @if($todayAttendance)
                                    <p><strong>Status:</strong> {{ ucfirst($todayAttendance->status) }}</p>
                                    @if($todayAttendance->check_in)
                                        <p><strong>Check In:</strong> {{ $todayAttendance->check_in }}</p>
                                    @endif
                                    @if($todayAttendance->check_out)
                                        <p><strong>Check Out:</strong> {{ $todayAttendance->check_out }}</p>
                                        <p><strong>Jam Kerja:</strong> {{ $todayAttendance->hours_worked }} jam</p>
                                    @else
                                        <form action="{{ route('staff.checkout') }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm">Check Out</button>
                                        </form>
                                    @endif
                                @else
                                    <p>Anda belum check in hari ini.</p>
                                    <form action="{{ route('staff.checkin') }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">Check In</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection
