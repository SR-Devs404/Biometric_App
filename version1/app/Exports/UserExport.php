<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;  
use Illuminate\Support\Facades\DB;

class UserExport implements FromCollection, WithHeadings, WithColumnWidths
{
    protected $role;
    protected $statusId;
    protected $filterDateRange;
    protected $search;

    // Accept the whole filters array
    public function __construct(array $filters = [])
    {
        $this->role            = $filters['user_role']       ?? 0;
        $this->statusId        = $filters['status_id']       ?? 0;
        $this->filterDateRange = $filters['filter_date_range'] ?? null;
        $this->search          = $filters['search']          ?? null;
    }

    public function collection()
    {
        $query = User::where('type', 2)
            ->with([
                'statusInfo',
                'roleInfo:id,role',
                'createdByInfo:id,name',
                'updatedByInfo:id,name'
            ])
            ->orderBy('id', 'desc');

        if ($this->role != 0) {
            $query->where('role_id', $this->role);
        }

        if ($this->statusId != 0) {
            $query->where('status', $this->statusId);
        }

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
                      ->orWhere('mobile_no', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%")
                      ->orWhereHas('roleInfo', function ($q) use ($search) {
                          $q->where('role', 'LIKE', "%{$search}%");
                      });
            });
        }

        return $query->get()->map(function ($user, $index) {
            return [
                'Sno'        => $index + 1,
                'Name'       => $user->name,
                'Email'      => $user->email,
                'Mobile'     => $user->mobile_no,
                'Role'       => optional($user->roleInfo)->role,
                'Status'     => optional($user->statusInfo)->name,
                'Created By' => optional($user->createdByInfo)->name,
                'Updated By' => optional($user->updatedByInfo)->name,
                'Created At' => optional($user->created_at)->format('d-m-Y'),
'Updated At' => optional($user->updated_at)->format('d-m-Y'),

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
            'F' => 20,  // Status
            'G' => 20,  // Created By
            'H' => 20,  // Updated By
            'I' => 15,  // Created At
            'J' => 15,  // Updated At
        ];
    }
}
