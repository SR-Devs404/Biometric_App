<?php

namespace App\Exports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EmployeesBulkExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return Employee::where('status', 1)
            ->orderBy('employee_code')
            ->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Employee Code',
            'Employee Name',
            'Device',
            'Role',           
            'Shift ID',
            'Group ID',
            'Department ID',
            'Base Salary',
            'PF %',
            'ESI %',
            'PT %',
            'TDS %',
            'Medical Leave',
            'Leave With Pay',
            'Extra Day',
            'Extra Day Amount',
            'Over Time',
            'OT Per Hour Rate',
        ];
    }

    public function map($employee): array
    {
        return [
            $employee->id,
            $employee->employee_code,
            $employee->name,
            $employee->device_name, 
             $employee->role_id,                        
            $employee->shift_id,
            $employee->group_id, 
            $employee->department,
            $employee->base_salary,
            $employee->pf,
            $employee->esi,
            $employee->pt,
            $employee->tds,
            $employee->ml,
            $employee->lwp,
            $employee->ed,
            $employee->ed_rate,
            $employee->ot,
            $employee->ot_rate,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}