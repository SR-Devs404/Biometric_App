<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;  
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithStyles;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceMonthlyExport implements FromCollection, WithHeadings, WithColumnWidths
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $filters;
    protected $exportData;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
{
    $query = Attendance::with([
        'statusInfo',
        'deviceInfo',
        'shiftInfo',
        'roleInfo',
        'groupInfo',
        'departmentInfo',
        'userInfo',
        'updatedByInfo:id,name'
    ]);

    // Apply filters
    if (!empty($this->filters['device_id']) && $this->filters['device_id'] != 0) {
        $query->where('device_id', $this->filters['device_id']);
    }
    if (!empty($this->filters['shift_id']) && $this->filters['shift_id'] != 0) {
        $query->where('shift_id', $this->filters['shift_id']);
    }
    if (!empty($this->filters['group_id']) && $this->filters['group_id'] != 0) {
        $query->where('group_id', $this->filters['group_id']);
    }
    if (!empty($this->filters['role_id']) && $this->filters['role_id'] != 0) {
        $query->where('role_id', $this->filters['role_id']);
    }
    if (!empty($this->filters['department_id']) && $this->filters['department_id'] != 0) {
        $query->where('department_id', $this->filters['department_id']);
    }
    if (!empty($this->filters['user_id']) && $this->filters['user_id'] != 0) {
            $query->where('user_id', $this->filters['user_id']);
        }
    if (!empty($this->filters['filter_date_range'])) {
        $dates = explode(' to ', $this->filters['filter_date_range']);
        if (count($dates) == 2) {
            $startDate = $dates[0];
            $endDate = $dates[1];
            $query->whereBetween("att_date", [$startDate, $endDate]);
        }
    }

    if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function ($query) use ($search) {
                $query->where('note', 'LIKE', "%{$search}%")                  
                    ->orWhereHas('userInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('employee_code', 'LIKE', "%{$search}%")
                    ->orWhere('mobile_no', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
                    })  
                    ->orWhereHas('roleInfo', function ($q) use ($search) {
                        $q->where('role', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('shiftInfo', function ($q) use ($search) {
                        $q->where('shift', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('groupInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('departmentInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('deviceInfo', function ($q) use ($search) {
                        $q->where('device_ip', 'LIKE', "%{$search}%")
                            ->orWhere('device_id', 'LIKE', "%{$search}%")
                            ->orWhere('branch', 'LIKE', "%{$search}%")
                            ->orWhere('location', 'LIKE', "%{$search}%");
                    });
            });
        }

    // Group and aggregate
    $data = $query
    ->selectRaw("
        user_id,
        DATE_FORMAT(att_date, '%b') as month_name,
        DATE_FORMAT(att_date, '%Y-%m') as month_year,

        SUM(CASE WHEN status != 12 THEN day ELSE 0 END) as present_days,
        SUM(CASE WHEN day = 0 AND status NOT IN (6,7,8) THEN 1 ELSE 0 END) as absent_days,
        SUM(CASE WHEN status = 6 THEN 1 ELSE 0 END) as medical_leave,
        SUM(CASE WHEN status = 7 THEN 1 ELSE 0 END) as casual_leave,
        SUM(CASE WHEN status = 8 THEN 1 ELSE 0 END) as special_circumstances,
        SUM(CASE WHEN status = 12 THEN 1 ELSE 0 END) as extra_days,

        SEC_TO_TIME(SUM(TIME_TO_SEC(work_time))) as total_work_time,
        SEC_TO_TIME(SUM(TIME_TO_SEC(break_time))) as total_break_time,
        SEC_TO_TIME(SUM(TIME_TO_SEC(over_time))) as total_over_time,
        SEC_TO_TIME(SUM(TIME_TO_SEC(out_side_work))) as total_out_side_work,

        SUM(missed_punch) as total_missed_punch
    ")
    ->groupBy('user_id', DB::raw("DATE_FORMAT(att_date, '%b')"), DB::raw("DATE_FORMAT(att_date, '%Y-%m')"))
    ->get();

    // Map to final format
    return $data->map(function ($row, $index) {
        $user = $row->userInfo; // because we eager loaded

        return [
            'Sno' => $index + 1,
            'Month' => $row->month_name."-".Carbon::parse($row->month_year)->format('Y'),
            'Name' => $user->name ?? '',
            'Employee Code' => $user->employee_code ?? '',
            'Present' => $row->present_days,
            'Absent' => $row->absent_days,
            'Medical Leave' => $row->medical_leave,
            'Casual Leave' => $row->casual_leave,
            'Special Circumstances' => $row->special_circumstances,
            'Extra Day' => $row->extra_days,
            'Work Hours' => $row->total_work_time,
            'Break Hours' => $row->total_break_time,
            'Over Time' => $row->total_over_time,
            'Out Side Work' => $row->total_out_side_work,
            'Missed Punch' => $row->total_missed_punch,
        ];
    });
}



    public function headings(): array
{
    return [
        'Sno',                   // A
        'Month',                 // B
        'Name',                  // C
        'Employee Code',         // D
        'Present',               // E
        'Absent',                // F
        'Medical Leave',         // G
        'Casual Leave',          // H
        'Special Circumstances', // I
        'Extra Day',             // K
        'Work Hours',            // L
        'Break Hours',           // M
        'Over Time',             // N
        'Out Side Work',         // O
        'Missed Punch',          // P
    ];
}

public function columnWidths(): array
{
    return [
        'A' => 6,   // Sno
        'B' => 15,  // Month
        'C' => 25,  // Name
        'D' => 18,  // Employee Code
        'E' => 12,  // Present
        'F' => 12,  // Absent
        'G' => 15,  // Medical Leave
        'H' => 15,  // Casual Leave
        'I' => 20,  // Special Circumstances
        'J' => 18,  // Out Side Work
        'K' => 18,  // Extra Day
        'L' => 15,  // Work Hours
        'M' => 15,  // Break Hours
        'N' => 15,  // Over Time
        'O' => 18,  // Out Side Work
    ];
}

}