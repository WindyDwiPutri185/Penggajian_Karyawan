<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AttendancesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Attendance::with('staff')->get()->map(function ($attendance) {
            return [
                'ID' => $attendance->id,
                'Staff Name' => $attendance->staff->name,
                'Date' => $attendance->date,
                'Check In' => $attendance->check_in,
                'Check Out' => $attendance->check_out,
                'Hours Worked' => $attendance->hours_worked,
                'Status' => $attendance->status,
                'Notes' => $attendance->notes,
                'Created At' => $attendance->created_at,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Staff Name',
            'Date',
            'Check In',
            'Check Out',
            'Hours Worked',
            'Status',
            'Notes',
            'Created At'
        ];
    }
}
