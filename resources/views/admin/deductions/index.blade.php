@extends('templates.app')

@section('content')
    <div class="container mt-3">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <h3 class="mt-5">Data Deduksi</h3>
        <div class="d-flex justify-content-end">
            <div>
                <a href="{{ route('admin.deductions.create') }}" class="btn btn-success">Tambah Data</a>
                <a href="{{ route('admin.deductions.trash') }}" class="btn btn-warning ms-2">Data Sampah</a>
                <a href="{{ route('admin.deductions.export') }}" class="btn btn-secondary ms-2">Export (.xlsx)</a>
            </div>
        </div>
        <br>
        <table class="table table-bordered table-striped" id="deductionsTable">
            <tr>
                <th>#</th>
                <th>Nama Potongan</th>
                <th>Jumlah</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </table>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            // console.log("DataTables script loaded")
            $('#deductionsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.deductions.datatables') }}',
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
                        data: 'amount',
                        name: 'amount'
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
