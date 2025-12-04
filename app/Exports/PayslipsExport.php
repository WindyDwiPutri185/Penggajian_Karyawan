<?php

namespace App\Exports;

use App\Models\Payslip;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PayslipsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Payslip::with(['staff', 'payPeriod'])->get()->map(function ($payslip) {
            return [
                'ID' => $payslip->id,
                'Staff Name' => $payslip->staff->name,
                'Pay Period' => $payslip->payPeriod->name ?? 'N/A',
                'Basic Salary' => $payslip->basic_salary,
                'Total Deductions' => $payslip->total_deductions,
                'Total Taxes' => $payslip->total_taxes,
                'Net Salary' => $payslip->net_salary,
                'Payment Date' => $payslip->payment_date->format('d/m/Y'),
                'Status' => ucfirst($payslip->status),
                'Notes' => $payslip->notes ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Staff Name',
            'Pay Period',
            'Basic Salary',
            'Total Deductions',
            'Total Taxes',
            'Net Salary',
            'Payment Date',
            'Status',
            'Notes',
        ];
    }
}
