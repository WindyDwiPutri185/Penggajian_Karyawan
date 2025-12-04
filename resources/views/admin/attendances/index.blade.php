@extends('templates.app')

@section('content')
    <div class="container mt-3">
        {{-- Menampilkan pesan sukses --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Tombol Aksi --}}
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.attendances.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('admin.attendances.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('admin.attendances.create') }}" class="btn btn-success">Tambah Data</a>
        </div>

        <h5 class="mt-3">Data Absensi (Attendance)</h5>

        {{-- Tabel DataTables dengan server-side processing --}}
        <table class="table table-bordered table-striped" id="attendancesTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Staf</th>
                    <th>Tanggal</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Data dimuat oleh DataTables --}}
            </tbody>
        </table>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            // Inisialisasi DataTables
            $('#attendancesTable').DataTable({
                processing: true,
                serverSide: true,
                // Mengambil data dari method datatables di AttendanceController
                ajax: "{{ route('admin.attendances.datatables') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'staff_name', name: 'staff.name' }, // Kolom relasi
                    { data: 'date_formatted', name: 'date' },
                    { data: 'check_in', name: 'check_in' },
                    { data: 'check_out', name: 'check_out' },
                    { data: 'status_formatted', name: 'status' },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ]
            });
        });
    </script>
@endpush
