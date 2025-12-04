@extends('templates.app')

@section('content')
    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="d-flex justify-content-between mb-3">
            <h5 class="mt-3">Data Periode Gaji</h5>
            <div>
                <a href="{{ route('admin.pay_periods.create') }}" class="btn btn-success">Tambah Data</a>
                <a href="{{ route('admin.pay_periods.trash') }}" class="btn btn-warning ms-2">Data Sampah</a>
                <a href="{{ route('admin.pay_periods.export') }}" class="btn btn-secondary ms-2">Export (.xlsx)</a>
            </div>
        </div>
        <table class="table table-bordered table-striped" id="taxesTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Pajak</th>
                    <th>Tingkat (Rate)</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Data akan dimuat oleh DataTables --}}
            </tbody>
        </table>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            // Inisialisasi DataTables
            $('#taxesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.taxes.datatables') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'rate_formatted', name: 'rate', searchable: false },
                    { data: 'description', name: 'description' },
                    { data: 'action', name: 'action', orderable: false, searchable: false },
                ]
            });
        });
    </script>
@endpush
