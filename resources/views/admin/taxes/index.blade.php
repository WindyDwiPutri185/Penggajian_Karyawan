@extends('templates.app')

@section('content')
    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="d-flex justify-content-between mb-3">
            <h5 class="mt-3">Data Pajak</h5>
            <div>
                <a href="{{ route('admin.taxes.create') }}" class="btn btn-success">Tambah Data</a>
                <a href="{{ route('admin.taxes.trash') }}" class="btn btn-warning ms-2">Data Sampah</a>
                <a href="{{ route('admin.taxes.export') }}" class="btn btn-secondary ms-2">Export (.xlsx)</a>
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

@push('scripts')
    <script>
        $(function() {
            $('#taxesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.taxes.datatables') }}',
                columns: [
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'rate_formatted',
                        name: 'rate_formatted'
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


