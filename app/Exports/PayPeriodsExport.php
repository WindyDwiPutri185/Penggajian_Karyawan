<?php

namespace App\Exports;

use App\Models\pay_periods;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PayPeriodsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return pay_periods::select('id', 'name', 'start_date', 'end_date', 'created_at')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Start Date',
            'End Date',
            'Created At'
        ];
    }
}
