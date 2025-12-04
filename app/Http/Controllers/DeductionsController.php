<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Deduction;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DeductionsExport;
use Yajra\DataTables\Facades\DataTables;


class DeductionsController extends Controller
{
    // Menampilkan daftar Deductions
    public function index()
    {
        return view('admin.deductions.index');
    }

    // DataTables AJAX
    public function datatables()
    {
        $deductions = Deduction::query();

        return DataTables::of($deductions)
            ->addIndexColumn() // DT_RowIndex
            ->addColumn('action', function($deduction){
                $btnEdit = '<a href="'.route('admin.deductions.edit', $deduction->id).'" class="btn btn-info btn-sm">Edit</a>';
                $btnDelete = '<form action="'.route('admin.deductions.delete', $deduction->id).'" method="POST" style="display:inline-block;margin-left:5px;">
                    '.csrf_field().method_field('DELETE').'
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin hapus?\')">Hapus</button>
                </form>';
                return $btnEdit . $btnDelete;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    // Form tambah baru
    public function create()
    {
        return view('admin.deductions.create');
    }

    // Simpan baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Deduction::create($request->all());

        return redirect()->route('admin.deductions.index')->with('success','Deduction berhasil ditambahkan.');
    }

    // Form edit
    public function edit($id)
    {
        $deduction = Deduction::findOrFail($id);
        return view('admin.deductions.edit', compact('deduction'));
    }

    // Update
    public function update(Request $request, $id)
    {
        $deduction = Deduction::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $deduction->update($request->all());

        return redirect()->route('admin.deductions.index')->with('success','Deduction berhasil diperbarui.');
    }

    // Soft delete
    public function destroy($id)
    {
        Deduction::destroy($id);
        return redirect()->route('admin.deductions.index')->with('success','Deduction berhasil dipindahkan ke Sampah.');
    }

    // Trash
    public function trash()
    {
        $deductions = Deduction::onlyTrashed()->get();
        return view('admin.deductions.trash', compact('deductions'));
    }

    // Restore dari trash
    public function restore($id)
    {
        Deduction::withTrashed()->findOrFail($id)->restore();
        return redirect()->route('admin.deductions.trash')->with('success','Deduction berhasil dikembalikan.');
    }

    // Hapus permanen
    public function forceDelete($id)
    {
        Deduction::withTrashed()->findOrFail($id)->forceDelete();
        return redirect()->route('admin.deductions.trash')->with('success','Deduction berhasil dihapus permanen.');
    }

    public function export()
    {
        return Excel::download(new DeductionsExport, 'deduction.xlsx');
    }
}
