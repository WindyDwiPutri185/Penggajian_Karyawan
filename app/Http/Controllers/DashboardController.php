<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payslip;
use App\Models\Staff;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf; // <- fix PDF

class DashboardController extends Controller
{
    /**
     * Dashboard staff
     */
    public function index()
    {
        $staff = Staff::find(Auth::guard('staff')->id());

        $latestPayslip = Payslip::where('staff_id', $staff->id)
            ->latest()
            ->first();

        $totalSlip = Payslip::where('staff_id', $staff->id)->count();

        return view('staff.dashboard', compact('staff', 'latestPayslip', 'totalSlip'));
    }

    /**
     * Halaman profile staff
     */
    public function profile()
    {
        $staff = Staff::find(Auth::guard('staff')->id());
        return view('staff.profile', compact('staff'));
    }

    /**
     * Update profile staff
     */
    public function updateProfile(Request $request)
    {
        $staff = Staff::find(Auth::guard('staff')->id());

        if (!$staff) {
            return redirect()->route('staff.dashboard')->with('error', 'Staff tidak ditemukan.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        $staff->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('staff.dashboard')->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Update password staff
     */
    public function updatePassword(Request $request)
    {
        $staff = Staff::find(Auth::guard('staff')->id());

        if (!$staff) {
            return redirect()->route('staff.dashboard')->with('error', 'Staff tidak ditemukan.');
        }

        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $staff->password = Hash::make($request->password);
        $staff->save();

        return back()->with('success', 'Password berhasil diubah!');
    }

    /**
     * Daftar payslips staff
     */
    public function payslips()
    {
        $staff = Staff::find(Auth::guard('staff')->id());

        $payslips = Payslip::where('staff_id', $staff->id)
            ->latest()
            ->get();

        return view('staff.payslips.index', compact('payslips'));
    }

    /**
     * Detail payslip staff
     */
    public function showPayslip($id)
    {
        $payslip = Payslip::findOrFail($id);
        return view('staff.payslips.show', compact('payslip'));
    }

    /**
     * Download payslip PDF
     */
    public function downloadPayslip($id)
    {
        $payslip = Payslip::findOrFail($id);

        $pdf = Pdf::loadView('staff.payslips.pdf', compact('payslip'));
        return $pdf->download('slip-gaji-'.$payslip->id.'.pdf');
    }
}
