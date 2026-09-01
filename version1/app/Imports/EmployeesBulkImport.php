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
    $id = trim($row['id'] ?? '');

    if ($id === '' || !is_numeric($id)) {
        return null;
    }

    $employee = Employee::find((int) $id);

    if (!$employee) {
        $this->notFound[] = $id;
        return null;
    }

    $employee->update([
         'role_id'    => $this->numOrKeep($row['role_id'] ?? null, $employee->role_id),
        'shift_id'    => $this->numOrKeep($row['shift_id'] ?? null, $employee->shift_id),
          'group_id'    => $this->numOrKeep($row['group_id'] ?? null, $employee->group_id),
        'department'  => $this->numOrKeep($row['department_id'] ?? null, $employee->department),
        'base_salary' => $this->numOrZero($row['base_salary'] ?? null),
        'pf'          => $this->numOrZero($row['pf'] ?? null),
        'esi'         => $this->numOrZero($row['esi'] ?? null),
        'pt'          => $this->numOrZero($row['pt'] ?? null),
        'tds'         => $this->numOrZero($row['tds'] ?? null),
        'ml'          => $this->numOrZero($row['medical_leave'] ?? null),
        'lwp'         => $this->numOrZero($row['leave_with_pay'] ?? null),
        'ed'          => $this->numOrZero($row['extra_day'] ?? null),
        'ed_rate'     => $this->numOrZero($row['extra_day_amount'] ?? null),
        'ot'          => $this->numOrZero($row['over_time'] ?? null),
        'ot_rate'     => $this->numOrZero($row['ot_per_hour_rate'] ?? null),
    ]);

    $this->updatedCount++;
    return null;
}

private function numOrZero($value)
{
    return ($value === null || $value === '') ? 0 : $value;
}

private function numOrKeep($value, $fallback)
{
    return ($value === null || $value === '') ? $fallback : $value;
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