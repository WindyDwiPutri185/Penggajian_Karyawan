@extends('templates.app')

@section('content')
    <div class="container mt-3">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <a href="{{ route('admin.dashboard') }}" class="btn btn-danger ms-2">Kembali ke Dashboard</a>
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.positions.trash') }}" class="btn btn-warning me-2">Data Sampah</a>
            <a href="{{ route('admin.positions.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('admin.positions.create') }}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mt-3">Posisi Jabatan</h5>
        <table class="table table-bordered" id="positionsTable">
            <tr>
                <th>#</th>
                <th>Nama Lengkap</th>
                <th>Gaji</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </table>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            console.log("DataTables script loaded")
            $('#positionsTable').DataTable({
                processing: true,
                serverSide: false,
                ajax: '{{ route('admin.positions.datatables') }}',
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'salary_formatted',
                        name: 'salary'
                    },
                    {
                        data: 'description',
                        name: 'description'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
        });
    </script>
@endpush
