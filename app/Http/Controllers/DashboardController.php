<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payslip;
use App\Models\Staff;
use App\Models\Attendance;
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

        $todayAttendance = Attendance::where('staff_id', $staff->id)
            ->where('date', now()->toDateString())
            ->first();

        return view('staff.dashboard', compact('staff', 'latestPayslip', 'totalSlip', 'todayAttendance'));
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

    /**
     * Check in staff
     */
    public function checkIn(Request $request)
    {
        $staff = Staff::find(Auth::guard('staff')->id());

        if (!$staff) {
            return redirect()->route('staff.dashboard')->with('error', 'Staff tidak ditemukan.');
        }

        $existingAttendance = Attendance::where('staff_id', $staff->id)
            ->where('date', now()->toDateString())
            ->first();

        if ($existingAttendance) {
            return redirect()->route('staff.dashboard')->with('error', 'Anda sudah check in hari ini.');
        }

        Attendance::create([
            'staff_id' => $staff->id,
            'date' => now()->toDateString(),
            'check_in' => now()->format('H:i:s'),
            'status' => 'present',
            'hours_worked' => 0,
        ]);

        return redirect()->route('staff.dashboard')->with('success', 'Check in berhasil!');
    }

    /**
     * Check out staff
     */
    public function checkOut(Request $request)
    {
        $staff = Staff::find(Auth::guard('staff')->id());

        if (!$staff) {
            return redirect()->route('staff.dashboard')->with('error', 'Staff tidak ditemukan.');
        }

        $attendance = Attendance::where('staff_id', $staff->id)
            ->where('date', now()->toDateString())
            ->first();

        if (!$attendance) {
            return redirect()->route('staff.dashboard')->with('error', 'Anda belum check in hari ini.');
        }

        if ($attendance->check_out) {
            return redirect()->route('staff.dashboard')->with('error', 'Anda sudah check out hari ini.');
        }

        $checkInTime = \Carbon\Carbon::parse($attendance->check_in);
        $checkOutTime = now();
        $hoursWorked = $checkOutTime->diffInHours($checkInTime, true);

        $attendance->update([
            'check_out' => $checkOutTime->format('H:i:s'),
            'hours_worked' => $hoursWorked,
        ]);

        return redirect()->route('staff.dashboard')->with('success', 'Check out berhasil!');
    }
}
