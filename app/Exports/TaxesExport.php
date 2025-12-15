<?php

namespace App\Exports;

use App\Models\tax;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TaxesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return tax::select('id', 'name', 'rate', 'description', 'created_at')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Rate (%)',
            'Description',
            'Created At'
        ];
    }
}
