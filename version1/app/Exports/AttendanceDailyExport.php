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


class AttendanceDailyExport implements FromCollection, WithHeadings, WithColumnWidths, WithStyles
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

        if (!empty($this->filters['user_id']) && $this->filters['user_id'] != 0) {
            $query->where('user_id', $this->filters['user_id']);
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

            $this->exportData = $query->get()->map(function ($attendance, $index) {
        return [
            'Sno' => $index + 1,
            'Status' => optional($attendance->statusInfo)->name,
            'Status Color' => optional($attendance->statusInfo)->color, // store the color too
            'Date' => Carbon::parse($attendance->att_date)->format('d-m-Y'),
            'Name' => optional($attendance->userInfo)->name,
            'Employee Code' => optional($attendance->userInfo)->employee_code,
            'Punch In' => $attendance->in_time ? Carbon::parse($attendance->in_time)->format('H:i') : '',
            'Punch Out' => $attendance->out_time ? Carbon::parse($attendance->out_time)->format('H:i') : '',
            'Work Hours' => $attendance->work_time,
            'Break Hours' => $attendance->break_time,
            'Over Time' => $attendance->over_tie,
            'Out Side Work' => $attendance->out_side_work,
            'Shift' => optional($attendance->shiftInfo)->shift,
            'Branch' => optional($attendance->deviceInfo)->branch,
            'Department' => optional($attendance->departmentInfo)->name,
            'Group' => optional($attendance->groupInfo)->name,
            'Role' => optional($attendance->roleInfo)->role,
            'Note' => $attendance->note,
        ];
    });

    return $this->exportData->map(function ($row) {
        // remove the color column from export output
        unset($row['Status Color']);
        return $row;
    });
}

public function styles(Worksheet $sheet)
{
    foreach ($this->exportData as $rowIndex => $attendance) {
        if (!empty($attendance['Status Color'])) {
            $cell = 'B' . ($rowIndex + 2);

            // Background color
            $sheet->getStyle($cell)
                ->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()
                ->setRGB(ltrim($attendance['Status Color'], '#'));

            // Make text white and bold
            $sheet->getStyle($cell)->getFont()
                ->setBold(true)
                ->getColor()
                ->setRGB('FFFFFF');
        }
    }
}

    public function headings(): array
{
    return [
        'Sno',
        'Status',
        'Date',
        'Name',
        'Employee Code',
        'Punch In',
        'Punch Out',
        'Work Hours',
        'Break Hours',
        'Over Time',
        'Out Side Work',
        'Shift',
        'Branch',
        'Department',
        'Group',
        'Role',
        'Note',
    ];
}


public function columnWidths(): array
{
    return [
        'A' => 6,   // Sno
        'B' => 20,  // Status
        'C' => 15,  // Date
        'D' => 25,  // Name
        'E' => 18,  // Employee Code
        'F' => 12,  // Punch In
        'G' => 12,  // Punch Out
        'H' => 15,  // Work Hours
        'I' => 15,  // Break Hours
        'J' => 15,  // Over Time
        'K' => 18,  // Out Side Work
        'L' => 18,  // Shift
        'M' => 20,  // Branch
        'N' => 20,  // Department
        'O' => 20,  // Group
        'P' => 18,  // Role
        'Q' => 30,  // Note
    ];
}

}
