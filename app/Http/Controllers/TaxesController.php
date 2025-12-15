<?php

namespace App\Http\Controllers;

use App\Models\Tax;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Exports\TaxesExport;
use Maatwebsite\Excel\Facades\Excel;

class TaxesController extends Controller
{
    public function index()
    {
        $taxes = Tax::all();
        return view('admin.taxes.index', compact('taxes'));
    }

    public function datatables()
    {
        $taxes = Tax::select(['id', 'name', 'rate', 'description']);

        return DataTables::of($taxes)
            ->addIndexColumn()
            ->addColumn('rate_formatted', function($row) {
                return number_format($row->rate * 100, 2) . ' %';
            })
            ->addColumn('action', function($row){
                $btn = '<a href="'.route('admin.taxes.edit', $row->id).'" class="btn btn-info btn-sm">Edit</a>';
                $btn .= ' <form action="'.route('admin.taxes.delete', $row->id).'" method="POST" style="display:inline-block; margin-left:5px;">';
                $btn .= csrf_field();
                $btn .= method_field('DELETE');
                $btn .= '<button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Apakah yakin ingin memindahkan data ini ke Sampah?\')">Hapus</button></form>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        return view('admin.taxes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'rate' => 'required|numeric|min:0|max:1',
            'description' => 'nullable|string',
        ]);

        Tax::create($request->all());

        return redirect()->route('admin.taxes.index')->with('success', 'Pajak berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $tax = Tax::findOrFail($id);
        return view('admin.taxes.edit', compact('tax'));
    }

    public function update(Request $request, $id)
    {
        $tax = Tax::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'rate' => 'required|numeric|min:0|max:1',
            'description' => 'nullable|string',
        ]);

        $tax->update($request->all());

        return redirect()->route('admin.taxes.index')->with('success', 'Pajak berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Tax::destroy($id);
        return redirect()->route('admin.taxes.index')->with('success', 'Pajak berhasil dipindahkan ke Sampah.');
    }

    public function trash()
    {
        $taxes = Tax::onlyTrashed()->get();
        return view('admin.taxes.trash', compact('taxes'));
    }

    public function restore($id)
    {
        Tax::withTrashed()->findOrFail($id)->restore();
        return redirect()->route('admin.taxes.trash')->with('success', 'Pajak berhasil dikembalikan.');
    }

    public function forceDelete($id)
    {
        Tax::withTrashed()->findOrFail($id)->forceDelete();
        return redirect()->route('admin.taxes.trash')->with('success', 'Pajak berhasil dihapus permanen.');
    }

    // Export method
    public function export()
    {
        return Excel::download(new TaxesExport, 'taxes.xlsx');
    }
}
