<?php
namespace App\Exports;

use App\Models\Payslip;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PayslipsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Payslip::with(['staff', 'payPeriod'])->get()->map(function($p){
            return [
                'Staff' => $p->staff->name,
                'Periode' => $p->payPeriod->name ?? 'N/A',
                'Gaji Pokok' => $p->base_salary,
                'Tunjangan' => $p->allowance,
                'Potongan' => $p->deductions_amount,
                'Gaji Bersih' => $p->net_salary,
                'Tanggal Terbit' => $p->issue_date->format('d/m/Y'),
                'Status' => $p->status,
            ];
        });
    }

    public function headings(): array
    {
        return ['Staff','Periode','Gaji Pokok','Tunjangan','Potongan','Gaji Bersih','Tanggal Terbit','Status'];
    }
}
