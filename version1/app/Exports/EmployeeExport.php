<?php

namespace App\Exports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;  
use Illuminate\Support\Facades\DB;

class EmployeeExport implements FromCollection, WithHeadings, WithColumnWidths
{
    protected $role;
    protected $statusId;
    protected $group;
     protected $device;
     protected $shift;
    protected $department;
    protected $filterDateRange;
    protected $search;

    // Accept the whole filters array
    public function __construct(array $filters = [])
    {
        $this->role            = $filters['user_role']   ?? 0;
         $this->group            = $filters['group_id']    ?? 0;
          $this->device            = $filters['device_id']       ?? 0;
           $this->shift            = $filters['shift_id']       ?? 0;
        $this->statusId        = $filters['status_id']       ?? 0;
         $this->department        = $filters['department_id']       ?? 0;
        $this->filterDateRange = $filters['filter_date_range'] ?? null;
        $this->search          = $filters['search']          ?? null;
    }

    public function collection()
    {
         $query = Employee::with([
        'statusInfo',
        'deviceInfo',
        'shiftInfo',
        'roleInfo',
        'groupInfo',
        'bankInfo',
        'departmentInfo'
    ])->orderBy('id', 'desc');
               
        if ($this->role != 0) {
            $query->where('role_id', $this->role);
        }

        if ($this->department != 0) {
            $query->where('department', $this->department);
        }
         if ( $this->device != 0) {
            $query->where('device_id',  $this->device);
        }

        if ($this->statusId != 0) {
            $query->where('status', $this->statusId);
        }
         if ($this->shift  != 0) {

        $query->where('shift_id', $this->shift ); }

        if (!empty($this->filterDateRange)) {
            $dates = explode(' to ', $this->filterDateRange);
            if (count($dates) == 2) {
                $query->whereBetween(DB::raw('DATE(created_at)'), [$dates[0], $dates[1]]);
            }
        }

         if (!empty($this->search)) {
             $search = $this->search;

        $query->where(function ($query) use ($search) {

            $query->where('name', 'LIKE', "%{$search}%")

                ->orWhere('employee_code', 'LIKE', "%{$search}%")

                ->orWhere('mobile_no', 'LIKE', "%{$search}%")

                ->orWhere('email', 'LIKE', "%{$search}%")

                ->orWhereHas('statusInfo', function ($q) use ($search) {

                    $q->where(
                        'name',
                        'LIKE',
                        "%{$search}%"
                    );

                })

                ->orWhereHas('shiftInfo', function ($q) use ($search) {

                    $q->where(
                        'shift',
                        'LIKE',
                        "%{$search}%"
                    );

                })

                ->orWhereHas('groupInfo', function ($q) use ($search) {

                    $q->where(
                        'name',
                        'LIKE',
                        "%{$search}%"
                    );

                })

                ->orWhereHas('departmentInfo', function ($q) use ($search) {

                    $q->where(
                        'name',
                        'LIKE',
                        "%{$search}%"
                    );

                })

                ->orWhereHas('roleInfo', function ($q) use ($search) {

                    $q->where(
                        'role',
                        'LIKE',
                        "%{$search}%"
                    );

                })

                ->orWhereHas('deviceInfo', function ($q) use ($search) {

                    $q->where('device_ip', 'LIKE', "%{$search}%")

                        ->orWhere(
                            'device_id',
                            'LIKE',
                            "%{$search}%"
                        )

                        ->orWhere(
                            'branch',
                            'LIKE',
                            "%{$search}%"
                        )

                        ->orWhere(
                            'location',
                            'LIKE',
                            "%{$search}%"
                        );

                });
        });
    }


        return $query->get()->map(function ($user, $index) {
    return [
        'Sno'          => $index + 1,
        'Name'         => $user->name,
        'Email'        => $user->email,
        'Mobile'       => $user->mobile_no,
        'Role'         => optional($user->roleInfo)->role,
        'Department'   => optional($user->departmentInfo)->name,
        'Basic Salary' => $user->base_salary,   // fixed ✅
        'Status'       => optional($user->statusInfo)->name,
        'Created By'   => optional($user->createdByInfo)->name,
        'Updated By'   => optional($user->updatedByInfo)->name,
        'Created At'   => optional($user->created_at)->format('d-m-Y'),
        'Updated At'   => optional($user->updated_at)->format('d-m-Y'),
    ];
});

    }

    public function headings(): array
{
    return [
        'Sno',
        'Name',
        'Email',
        'Mobile',
        'Role',
        'Department',
        'Basic Salary',
        'Status',
        'Created By',
        'Updated By',
        'Created At',
        'Updated At',
    ];
}


   public function columnWidths(): array
{
    return [
        'A' => 5,   // Sno
        'B' => 25,  // Name
        'C' => 30,  // Email
        'D' => 20,  // Mobile
        'E' => 20,  // Role
        'F' => 25,  // Department
        'G' => 20,  // Basic Salary
        'H' => 20,  // Status
        'I' => 20,  // Created By
        'J' => 20,  // Updated By
        'K' => 15,  // Created At
        'L' => 15,  // Updated At
    ];
}

}
