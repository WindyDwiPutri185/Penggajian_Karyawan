<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Payslip;
use Illuminate\Http\Request;
use App\Models\Staff;
use App\Models\PayPeriod;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PayslipsExport;

class PayslipsController extends Controller
{
    public function index()
    {
        $payslips = Payslip::with(['staff', 'payPeriod',])->orderBy('payment_date', 'desc')->get();
        return view('admin.payslips.index', compact('payslips'));
    }

    public function create()
    {
        $staffs = Staff::all(); // ambil semua staff
        $pay_periods = PayPeriod::all();

        return view('admin.payslips.create', compact('staffs', 'pay_periods'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'pay_period_id' => 'required|exists:pay_periods,id',
            'base_salary' => 'required|numeric|min:0', // tetap gunakan base_salary dari form
            'allowance' => 'nullable|numeric|min:0',
            'deductions_amount' => 'nullable|numeric|min:0',
            'net_salary' => 'required|numeric|min:0',
            'status' => 'required|in:pending,paid,cancelled',
            'notes' => 'nullable|string',
        ]);

        Payslip::create([
            'staff_id' => $request->staff_id,
            'pay_period_id' => $request->pay_period_id,
            'basic_salary' => $request->base_salary,
            'total_deductions' => $request->deductions_amount ?? 0,
            'total_taxes' => $request->allowance ?? 0,
            'net_salary' => $request->net_salary,
            'status' => $request->status,
            'notes' => $request->notes,
            'payment_date' => now(),
        ]);

        return redirect()->route('admin.payslips.index')->with('success', 'Slip gaji berhasil dibuat.');
    }

    public function edit(Payslip $payslip)
    {
        $staffs = Staff::all();
        $pay_periods = PayPeriod::all();
        return view('admin.payslips.edit', compact('payslip', 'staffs', 'pay_periods'));
    }

    public function update(Request $request, Payslip $payslip)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'pay_period_id' => 'required|exists:pay_periods,id',
            'basic_salary' => 'required|numeric|min:0',
            'total_taxes' => 'nullable|numeric|min:0',
            'total_deductions' => 'nullable|numeric|min:0',
            'net_salary' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'status' => 'required|in:pending,paid,failed',
            'notes' => 'nullable|string',
        ]);

        $payslip->update($request->only([
            'staff_id', 'pay_period_id', 'basic_salary', 'total_taxes',
            'total_deductions', 'net_salary', 'payment_date', 'status', 'notes'
        ]));

        return redirect()->route('admin.payslips.index')->with('success', 'Payslip berhasil diupdate.');
    }

    public function destroy(Payslip $payslip)
    {
        $payslip->delete(); // Soft delete
        return redirect()->route('admin.payslips.index')->with('success', 'Payslip berhasil dihapus.');
    }

    public function trash()
    {
        $payslips = Payslip::onlyTrashed()->with(['staff', 'payPeriod'])->get();
        return view('admin.payslips.trash', compact('payslips'));
    }

    public function restore($id)
    {
        $payslip = Payslip::onlyTrashed()->findOrFail($id);
        $payslip->restore();
        return redirect()->route('admin.payslips.trash')->with('success', 'Payslip berhasil dikembalikan.');
    }

    public function forceDelete($id)
    {
        $payslip = Payslip::onlyTrashed()->findOrFail($id);
        $payslip->forceDelete();
        return redirect()->route('admin.payslips.trash')->with('success', 'Payslip berhasil dihapus permanen.');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'staff_id', 'staff_id')
                    ->whereBetween('date', [$this->payPeriod->start_date, $this->payPeriod->end_date]);
    }

    public function export()
    {
        return Excel::download(new PayslipsExport, 'payslips.xlsx');
    }
}
