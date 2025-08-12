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
        $query = Attendance::query();

    $query = Attendance::with(['statusInfo','deviceInfo','shiftInfo','roleInfo','groupInfo','departmentInfo','userInfo','updatedByInfo:id,name'])->orderBy('id', 'desc');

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
    
        if (!empty($this->filters['status_id']) && $this->filters['status_id'] != 0) {
            $query->where('status', $this->filters['status_id']);
        }

        if (!empty($this->filters['filter_date_range'])) {
            // Split the date range into start and end date
            $dates = explode(' to ', $this->filters['filter_date_range']);
            if (count($dates) == 2) {
                $startDate = $dates[0];
                $endDate = $dates[1];
    
                // Filter the query based on the date range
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
                    ->orWhereHas('statusInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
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

    return $query->get()->map(function ($attendance, $index) {
        return [
            'Sno' => $index + 1,
            'Month' => ,
            'Name' => ,
            'Employee Code' => ,
            'Present' => ,
            'Absent' => ,
            'Medical Leave' => ,
            'Casual Leave' => ,
            'Special Circumstances' => ,
            'Extra Day' => ,
            'Work Hours' => ,
            'Break Hours' => ,
            'Over Time' => ,
            'Out Side Work' => ,
            'Missed Punch' => ,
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
        'Out Side Work',         // J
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
        'K' => 12,  // Extra Day
        'L' => 15,  // Work Hours
        'M' => 15,  // Break Hours
        'N' => 15,  // Over Time
        'O' => 18,  // Out Side Work
        'P' => 18,  // Missed Punch
    ];
}

}