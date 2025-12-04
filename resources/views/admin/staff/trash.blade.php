@extends('templates.app')

@section('content')
    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-between mb-3">
            <h5 class="mt-3">Sampah Staff (Soft Deleted)</h5>
            <a href="{{ route('admin.staff.index') }}" class="btn btn-primary mt-3">Kembali ke Daftar Staff</a>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Tanggal Hapus</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($staffTrash as $staff)
                    <tr>
                        <td>{{ $staff->name }}</td>
                        <td>{{ $staff->email }}</td>
                        <td>{{ $staff->deleted_at->diffForHumans() }}</td>
                        <td>
                            <form action="{{ route('admin.staff.restore', $staff->id) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm">Kembalikan</button>
                            </form>

                            <form action="{{ route('admin.staff.delete_permanent', $staff->id) }}" method="POST"
                                style="display:inline-block; margin-left:5px;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus permanen? Data tidak dapat dikembalikan!')">Hapus</button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada staff di Sampah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
