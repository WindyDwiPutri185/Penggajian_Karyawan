<?php

namespace App\Http\Controllers;

use App\Models\PayPeriod;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PayPeriodsExport;
use Yajra\DataTables\Facades\DataTables;

class PayPeriodsController extends Controller
{
    /**
     * Menampilkan daftar Pay Periods (menggunakan DataTables).
     */
    public function index()
    {
        $pay_periods = PayPeriod::all(); // ambil semua data periode gaji
        return view('admin.pay_periods.index', compact('pay_periods'));
    }

    /**
     * Menampilkan form untuk membuat Pay Period baru.
     */
    public function create()
    {
        return view('admin.pay_periods.create');
    }

    /**
     * Menyimpan Pay Period baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        PayPeriod::create($request->all());

        return redirect()->route('admin.pay_periods.index')->with('success', 'Periode Gaji berhasil ditambahkan.');
    }

    public function show(PayPeriod $payPeriod)
    {
        return view('admin.pay_periods.show', compact('payPeriod'));
    }

    /**
     * Menampilkan form untuk mengedit Pay Period.
     */
    public function edit($id)
    {
        $payPeriod = PayPeriod::findOrFail($id);
        return view('admin.pay_periods.edit', compact('payPeriod'));
    }

    /**
     * Memperbarui Pay Period.
     */
    public function update(Request $request, $id)
    {
        $payPeriod = PayPeriod::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $payPeriod->update($request->all());

        return redirect()->route('admin.pay_periods.index')->with('success', 'Periode Gaji berhasil diperbarui.');
    }

    /**
     * Menghapus Pay Period (Soft Delete).
     */
    public function destroy($id)
    {
        PayPeriod::destroy($id);
        return redirect()->route('admin.pay_periods.index')->with('success', 'Periode Gaji berhasil dihapus.');
    }

    /**
     * Menampilkan daftar Pay Period yang dihapus (Trash).
     */
    public function trash()
    {
        $pay_periods = PayPeriod::onlyTrashed()->get();
        return view('admin.pay_periods.trash', compact('pay_periods'));
    }

    /**
     * Mengembalikan Pay Period dari Sampah.
     */
    public function restore($id)
    {
        PayPeriod::withTrashed()->findOrFail($id)->restore();
        return redirect()->route('admin.pay_periods.trash')->with('success', 'Periode Gaji berhasil dikembalikan.');
    }

    /**
     * Menghapus Pay Period secara permanen.
     */
    public function forceDelete($id)
    {
        PayPeriod::withTrashed()->findOrFail($id)->forceDelete();
        return redirect()->route('admin.pay_periods.trash')->with('success', 'Periode Gaji berhasil dihapus permanen.');
    }

    // Export method (assuming you have one, based on your routes)
    public function export()
    {
        return Excel::download(new PayPeriodsExport, 'payPeriod.xlsx');
    }

}
