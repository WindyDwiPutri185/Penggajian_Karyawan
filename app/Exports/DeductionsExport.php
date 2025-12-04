<?php
namespace App\Exports;

use App\Models\Deduction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DeductionsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Deduction::select('id', 'name', 'amount', 'description', 'created_at')->get();
    }

    public function headings(): array
    {
        return ['ID', 'Name', 'Amount', 'Description', 'Created At'];
    }
}
?>
