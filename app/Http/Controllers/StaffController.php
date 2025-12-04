<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StaffExport;
use Yajra\DataTables\Facades\DataTables;

class StaffController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    // REGISTER (Sign Up)
    public function register(Request $request)
{
    $request->validate([
        'first_name' => 'required|min:3',
        'last_name' => 'required|min:3',
        'email' => 'required|email:dns',
        'password' => 'required'
    ],[
        'first_name.required' => 'Nama depan wajib diisi',
        'first_name.min' => 'Nama depan diisi minimal 3 karakter',
        'last_name.required' => 'Nama belakang wajib diisi',
        'last_name.min' => 'Nama belakang diisi minimal 3 karakter',
        'email.required' => 'Email wajib diisi',
        'email.email' => 'Email diisi dengan data valid',
        'password.required' => 'Password wajib diisi'
    ]);

    // GABUNGKAN NAMA DEPAN + BELAKANG
    $fullName = $request->first_name . ' ' . $request->last_name;

    $createData = Staff::create([
        'name' => $fullName,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'staff'
    ]);
    if($createData) {
        return redirect()->route('login')->with('success', 'Berhasil membuat akun. Silahkan login');
    } else {
        return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
    }
}

public function loginAuth(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // Attempt login pakai guard 'staff'
    if (Auth::guard('staff')->attempt($request->only('email', 'password'))) {
        $request->session()->regenerate(); // regenerasi session

        $role = Auth::guard('staff')->user()->role;

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Berhasil login!');
        } else {
            return redirect()->route('staff.dashboard')->with('success', 'Berhasil login!');
        }
    }

    // Kalau gagal login
    return back()->with('error', 'Email atau password salah');
}


public function logout(Request $request)
{
    Auth::guard('staff')->logout(); // jika staff
    Auth::guard('admin')->logout(); // jika admin
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('admin.login'); // atau 'home'
}

    public function index()
    {
        $staff = Staff::whereIn('role', ['admin', 'staff'])->get(); // pakai model Staff
        return view('admin.staff.index', compact('staff')); // kirim variabel $staff ke view
    }

    public function create()
    {
        return view('admin.staff.create');
    }

    public function store(Request $request)
    {
         $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email:dns',
            'password' => 'required'
         ],
         [
        'name.required' => 'Nama wajib diisi',
        'name.min' => 'Nama diisi minimal 3 karakter',
        'email.required' => 'Email wajib diisi',
        'email.email' => 'Email diisi dengan data valid',
        'password.required' => 'Password wajib diisi'
         ]);
        $createData = Staff::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'staff'
        ]);

        if($createData) {
            return redirect()->route('admin.staff.index')->with('success', 'Berhasil tambah data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }
    }

    public function edit(string $id)
    {
        $staff = Staff::findOrFail($id); // pakai variabel $staff dan findOrFail agar otomatis 404 jika tidak ada
        return view('admin.staff.edit', compact('staff'));
    }

    public function update(Request $request, string $id)
        {
            $request->validate([
            'name' => 'required',
            'email' => 'required|email:dns'
        ], [
            'name.required' => 'Nama lengkap wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Email diisi dengan data valid'
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $updateData = Staff::where('id', $id)->update($data);

        if ($updateData) {
            return redirect()->route('admin.staff.index')->with('success', 'Berhasil mengubah data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    public function destroy(string $id)
    {
        Staff::where('id', $id)->delete();
        return redirect()->route('admin.staff.index')->with('success', 'Berhasil menghapus data!');
    }

    public function export()
    {
        // nama file yang akan di unduh
        $fileName = 'data-staff.xlsx';
        // proses unduh
        return Excel::download(new StaffExport, $fileName);
    }

    public function trash()
    {
        $staffTrash = Staff::onlyTrashed()->get();
        return view('admin.staff.trash', compact('staffTrash'));
    }

    public function restore($id)
    {
        $staff = Staff::onlyTrashed()->findOrFail($id);
        $staff->restore();
        return redirect()->route('admin.staff.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $staff = Staff::onlyTrashed()->findOrFail($id);
        $staff->forceDelete();
        return redirect()->route('admin.staff.index')->with('success', 'Berhasil menghapus data secara permanen!');
    }

    public function datatables()
    {
        $staff = Staff::select(['id', 'name', 'email', 'role']); // fields yang ingin ditampilkan
        return DataTables::of($staff)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<a href="'.route('admin.staff.edit', $row->id).'" class="btn btn-info btn-sm">Edit</a>';
                $btn .= ' <form action="'.route('admin.staff.delete', $row->id).'" method="POST" style="display:inline-block;">
                            '.csrf_field().method_field('DELETE').'
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
