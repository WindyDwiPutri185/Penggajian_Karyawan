@extends('templates.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>Sampah Jabatan</h3>
        <a href="{{ route('admin.positions.index') }}" class="btn btn-success">Kembali</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Jabatan</th>
                <th>Gaji Pokok</th>
                <th>Deskripsi</th>
                <th width="220px">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($positions as $i => $item)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $item->name }}</td>
                    <td>Rp {{ number_format($item->salary, 0, ',', '.') }}</td>
                    <td>{{ $item->description }}</td>
                    <td>
                        <a href="{{ route('admin.positions.restore', $item->id) }}" class="btn btn-success btn-sm">Restore</a>
                        <form action="{{ route('admin.positions.forceDelete', $item->id) }}"
                              method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Hapus permanen?')" class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
