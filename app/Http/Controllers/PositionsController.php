<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PositionsExport;
use Yajra\DataTables\Facades\DataTables; // Ditambahkan untuk DataTables

class PositionsController extends Controller
{
    /**
     * Menampilkan daftar posisi (menggunakan DataTables).
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('admin.positions.index');
    }

    /**
     * Menampilkan form untuk membuat Position baru.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('admin.positions.create');
    }

    /**
     * Menyimpan Position baru.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Position::create($request->all());

        return redirect()->route('admin.positions.index')->with('success', 'Posisi berhasil dibuat.');
    }

    /**
     * Menampilkan detail Position tertentu.
     *
     * @param \App\Models\Position $position
     * @return \Illuminate\View\View
     */
    public function show(Position $position)
    {
        return view('admin.positions.show', compact('position'));
    }

    /**
     * Menampilkan form untuk mengedit Position.
     *
     * @param \App\Models\Position $position
     * @return \Illuminate\View\View
     */
    public function edit(Position $position)
    {
        return view('admin.positions.edit', compact('position'));
    }

    /**
     * Memperbarui Position.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Position $position
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Position $position)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $position->update($request->all());

        return redirect()->route('admin.positions.index')->with('success', 'Posisi berhasil diperbarui.');
    }

    /**
     * Menghapus Position (Soft Delete).
     *
     * @param \App\Models\Position $position
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Position $position)
    {
        $position->delete();
        return redirect()->route('admin.positions.index')->with('success', 'Posisi berhasil dipindahkan ke Sampah.');
    }

    /**
     * Mengembalikan Position dari Sampah.
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function restore($id)
    {
        $position = Position::withTrashed()->findOrFail($id);
        $position->restore();
        return redirect()->route('admin.positions.trash')->with('success', 'Posisi berhasil dikembalikan.');
    }

    /**
     * Menghapus Position secara permanen.
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function forceDelete($id)
    {
        $position = Position::withTrashed()->findOrFail($id);
        $position->forceDelete();
        return redirect()->route('admin.positions.trash')->with('success', 'Posisi berhasil dihapus permanen.');
    }

    /**
     * Mengekspor data posisi ke file Excel.
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function export()
    {
        return Excel::download(new PositionsExport, 'positions.xlsx');
    }

    /**
     * Menampilkan daftar posisi yang dihapus (Trash).
     *
     * @return \Illuminate\View\View
     */
    public function trash()
    {
        $positions = Position::onlyTrashed()->get();
        return view('admin.positions.trash', compact('positions'));
    }

    /**
     * Menangani permintaan DataTables AJAX.
     *
     * @return mixed
     */
    public function datatables()
    {
        $positions = Position::select(['id', 'name', 'salary', 'description'])->get();
        // Ubah data supaya cocok untuk DataTables
        $data = $positions->map(function($item, $key) {
            return [
                'DT_RowIndex' => $key + 1,
                'name' => $item->name,
                'salary_formatted' => 'Rp ' . number_format($item->salary, 0, ',', '.'),
                'description' => $item->description,
                'action' => '
                    <a href="'.route('admin.positions.edit', $item->id).'" class="btn btn-info btn-sm">Edit</a>
                    <form action="'.route('admin.positions.destroy', $item->id).'" method="POST" style="display:inline-block; margin-left:5px;">
                        '.csrf_field().'
                        '.method_field('DELETE').'
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Apakah Anda yakin ingin memindahkan data posisi ini ke Sampah?\')">Hapus</button>
                    </form>'
            ];
        });
        return response()->json(['data' => $data]);
    }
}
