<?php
namespace App\Exports;

use App\Models\Position;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PositionsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Position::all()->map(function($p){
            return [
                'Nama' => $p->name,
                'Gaji' => $p->salary,
                'Deskripsi' => $p->description,
            ];
        });
    }

    public function headings(): array
    {
        return ['Nama','Gaji','Deskripsi'];
    }
}
