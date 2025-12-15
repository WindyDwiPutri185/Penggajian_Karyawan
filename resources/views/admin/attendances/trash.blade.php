@extends('templates.app')

@section('content')
    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="m-0">Sampah Data Absensi (Soft Deleted)</h5>
            <a href="{{ route('admin.attendances.index') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Nama Staf</th>
                    <th>Tanggal</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Status</th>
                    <th>Tanggal Hapus</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Variabel $attendances harus dikirim dari controller (AttendanceController::trash) --}}
                @forelse ($attendances as $attendance)
                    <tr>
                        <td>{{ $attendance->staff->name ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}</td>
                        <td>{{ $attendance->check_in ?? '-' }}</td>
                        <td>{{ $attendance->check_out ?? '-' }}</td>
                        <td><span class="badge bg-{{
                            $attendance->status == 'present' ? 'success' :
                            ($attendance->status == 'late' ? 'warning' :
                            ($attendance->status == 'absent' ? 'danger' :
                            ($attendance->status == 'half_day' ? 'secondary' :
                            ($attendance->status == 'sick' ? 'info' :
                            ($attendance->status == 'leave' ? 'primary' : 'light')))))
                        }}">{{
                            $attendance->status == 'present' ? 'Hadir' :
                            ($attendance->status == 'late' ? 'Terlambat' :
                            ($attendance->status == 'absent' ? 'Tanpa Keterangan' :
                            ($attendance->status == 'half_day' ? 'Setengah Hari' :
                            ($attendance->status == 'sick' ? 'Sakit' :
                            ($attendance->status == 'leave' ? 'Cuti' : ucfirst($attendance->status))))))
                        }}</span></td>
                        <td>{{ $attendance->deleted_at->diffForHumans() }}</td>
                        <td>
                            {{-- RESTORE (Kembalikan) --}}
                            <form action="{{ route('admin.attendances.restore', $attendance->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm">Kembalikan</button>
                            </form>

                            {{-- HAPUS PERMANEN --}}
                            <form action="{{ route('admin.attendances.delete_permanent', $attendance->id) }}" method="POST" style="display:inline-block; margin-left:5px;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus permanen? Data tidak dapat dikembalikan!')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data absensi di Sampah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
