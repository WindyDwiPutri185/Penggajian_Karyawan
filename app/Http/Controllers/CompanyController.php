<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CompaniesExport;

class CompanyController extends Controller
{
    // Tampilkan semua perusahaan
    public function index()
    {
        $companies = Company::all();
        return view('admin.companies.index', compact('companies'));
    }

    // Form tambah company
    public function create()
    {
        return view('admin.companies.create');
    }

    // Simpan company baru
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required',
            'address' => 'required',
            'phone'   => 'required',
            'email'   => 'required|email',
            'action'  => 'nullable'
        ]);

        Company::create($request->all());

        return redirect()->route('admin.companies.index')->with('success', 'Berhasil tambah data!');
    }

    // Form edit company
    public function edit(Company $company)
    {
        return view('admin.companies.edit', compact('company'));
    }

    // Update company
    public function update(Request $request, Company $company)
    {
        $request->validate([
            'name'    => 'required',
            'address' => 'required',
            'phone'   => 'required',
            'email'   => 'required|email',
            'action'  => 'nullable'
        ]);

        $company->update($request->all());

        return redirect()->route('admin.companies.index')->with('success', 'Berhasil update data!');
    }

    // Hapus company
    public function destroy(Company $company)
    {
        $company->delete();
        return redirect()->route('admin.companies.index')->with('success', 'Berhasil hapus data!');
    }

    // Export Excel
    public function export()
    {
        return Excel::download(new CompaniesExport, 'companies.xlsx');
    }

    // Data Sampah (soft deletes)
    public function trash()
    {
        $companies = Company::onlyTrashed()->get();
        return view('admin.companies.trash', compact('companies'));
    }

    // Restore data soft deleted
    public function restore($id)
    {
        $company = Company::onlyTrashed()->findOrFail($id);
        $company->restore();
        return redirect()->route('admin.companies.index')->with('success', 'Berhasil restore data!');
    }

    // Hapus permanen
    public function forceDelete($id)
    {
        $company = Company::onlyTrashed()->findOrFail($id);
        $company->forceDelete();
        return redirect()->route('admin.companies.index')->with('success', 'Berhasil hapus permanen!');
    }
}
