<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Staff;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AttendancesExport;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Menampilkan daftar Absensi.
     */
    public function index()
    {
        return view('admin.attendances.index');
    }

    /**
     * DataTables.
     */
    public function datatables()
    {
        $attendances = Attendance::with('staff')->select(['id','staff_id','date','check_in','check_out','status']);

        return DataTables::of($attendances)
            ->addIndexColumn()
            ->addColumn('staff_name', function($row){
                return $row->staff->name ?? 'N/A';
            })
            ->addColumn('date_formatted', function($row){
                return Carbon::parse($row->date)->format('d M Y');
            })
            ->addColumn('status_formatted', function($row){
                $statuses = [
                    'present' => 'Hadir',
                    'late' => 'Terlambat',
                    'absent' => 'Tanpa Keterangan',
                    'sick' => 'Sakit',
                    'leave' => 'Cuti'
                ];
                return $statuses[$row->status] ?? $row->status;
            })
            ->addColumn('action', function($row){
                $btn = '<a href="'.route('admin.attendances.edit', $row->id).'" class="btn btn-info btn-sm mx-2">Edit</a>';

                $btn .= '<form action="'.route('admin.attendances.delete', $row->id).'" method="POST" style="display:inline-block;">';
                $btn .= csrf_field();
                $btn .= method_field('DELETE');
                $btn .= '<button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin memindahkan data ini ke Sampah?\')">Hapus</button></form>';

                return '<div class="d-flex justify-content-center">'.$btn.'</div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Form tambah Absensi.
     */
    public function create()
    {
        $staffs = Staff::all();
        return view('admin.attendances.create', compact('staffs'));
    }

    /**
     * Simpan Absensi.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'date' => 'required|date',
            'check_in' => 'nullable|date_format:H:i:s',
            'check_out' => 'nullable|date_format:H:i:s',
            'status' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        Attendance::create($validated);

        return redirect()->route('admin.attendances.index')
            ->with('success', 'Data absensi berhasil ditambahkan.');
    }

    /**
     * Form edit Absensi.
     */
    public function edit($id)
    {
        $attendance = Attendance::findOrFail($id);
        $staffs = Staff::all();

        return view('admin.attendances.edit', compact('attendance', 'staffs'));
    }

    /**
     * Update Absensi.
     */
    public function update(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);

        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'date' => 'required|date',
            'check_in' => 'nullable|date_format:H:i:s',
            'check_out' => 'nullable|date_format:H:i:s',
            'status' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $attendance->update($validated);

        return redirect()->route('admin.attendances.index')
            ->with('success', 'Data absensi berhasil diperbarui.');
    }

    /**
     * Soft delete.
     */
    public function destroy($id)
    {
        Attendance::destroy($id);

        return redirect()->route('admin.attendances.index')
            ->with('success', 'Data absensi berhasil dipindahkan ke Sampah.');
    }

    /**
     * Halaman Sampah.
     */
    public function trash()
    {
        $attendances = Attendance::onlyTrashed()->with('staff')->get();
        return view('admin.attendances.trash', compact('attendances'));
    }

    /**
     * Restore dari Sampah.
     */
    public function restore($id)
    {
        Attendance::withTrashed()->findOrFail($id)->restore();

        return redirect()->route('admin.attendances.trash')
            ->with('success', 'Data absensi berhasil dikembalikan.');
    }

    /**
     * Hapus permanen.
     */
    public function forceDelete($id)
    {
        Attendance::withTrashed()->findOrFail($id)->forceDelete();

        return redirect()->route('admin.attendances.trash')
            ->with('success', 'Data absensi berhasil dihapus permanen.');
    }

    /**
     * Export Excel.
     */
    public function export()
    {
        return Excel::download(new AttendancesExport, 'attendances.xlsx');
    }
}
