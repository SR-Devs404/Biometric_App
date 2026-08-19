<?php

namespace App\Imports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;

class EmployeesBulkImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public $updatedCount = 0;
    public $notFound = [];

    public function model(array $row)
    {
        $empCode = trim($row['employee_code'] ?? '');

        if ($empCode === '') {
            return null;
        }

        $employee = Employee::where('employee_code', $empCode)->first();

        if (!$employee) {
            $this->notFound[] = $empCode;
            return null;
        }

        $employee->update([
            'shift_id'    => $row['shift_id'] !== null && $row['shift_id'] !== '' ? $row['shift_id'] : $employee->shift_id,
            'department'  => $row['department_id'] !== null && $row['department_id'] !== '' ? $row['department_id'] : $employee->department,
            'base_salary' => $row['base_salary'] ?? 0,
            'pf'          => $row['pf_%'] ?? 0,
            'esi'         => $row['esi_%'] ?? 0,
            'pt'          => $row['pt_%'] ?? 0,
            'tds'         => $row['tds_%'] ?? 0,
            'ml'          => $row['medical_leave'] ?? 0,
            'lwp'         => $row['leave_with_pay'] ?? 0,
            'ed'          => $row['extra_day'] ?? 0,
            'ed_rate'     => $row['extra_day_amount'] ?? 0,
            'ot'          => $row['over_time'] ?? 0,
            'ot_rate'     => $row['ot_per_hour_rate'] ?? 0,
        ]);

        $this->updatedCount++;

        return null; // no new model insert — update handled manually above
    }

    public function rules(): array
    {
        return [
            'employee_code'  => 'required|string',
            'base_salary'    => 'nullable|numeric',
            'pf_%'           => 'nullable|numeric',
            'esi_%'          => 'nullable|numeric',
            'pt_%'           => 'nullable|numeric',
            'tds_%'          => 'nullable|numeric',
            'over_time'      => 'nullable|numeric',
            'ot_per_hour_rate' => 'nullable|numeric',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'employee_code.required' => 'Employee Code is required on every row.',
        ];
    }
}