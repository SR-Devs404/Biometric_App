<?php

namespace App\Exports;

use App\Models\PayRollItems;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithStyles;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PayRollItemsExport implements FromCollection, WithHeadings, WithColumnWidths, WithStyles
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
        $query = PayRollItems::with(['userInfo','payrollInfo','createdByInfo:id,name'])
                    ->where('pr_id', $this->filters['pr_id'])
                    ->orderBy('id', 'desc');

        if (!empty($this->filters['device_id']) && $this->filters['device_id'] != 0) {
            $query->whereHas('userInfo', function ($q) {
                $q->where('device_id', $this->filters['device_id']);
            });
        }

        if (!empty($this->filters['shift_id']) && $this->filters['shift_id'] != 0) {
            $query->whereHas('userInfo', function ($q) {
                $q->where('shift_id', $this->filters['shift_id']);
            });
        }

        if (!empty($this->filters['group_id']) && $this->filters['group_id'] != 0) {
            $query->whereHas('userInfo', function ($q) {
                $q->where('group_id', $this->filters['group_id']);
            });
        }

        if (!empty($this->filters['role_id']) && $this->filters['role_id'] != 0) {
            $query->whereHas('userInfo', function ($q) {
                $q->where('role_id', $this->filters['role_id']);
            });
        }

        if (!empty($this->filters['department_id']) && $this->filters['department_id'] != 0) {
            $query->whereHas('userInfo', function ($q) {
                $q->where('department', $this->filters['department_id']);
            });
        }

        if (!empty($this->filters['status_id']) && $this->filters['status_id'] != 0) {
            $query->whereHas('userInfo', function ($q) {
                $q->where('status', $this->filters['status_id']);
            });
        }

        if (!empty($this->filters['user_id']) && $this->filters['user_id'] != 0) {
            $query->where('user_id', $this->filters['user_id']);
        }

        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('note', 'LIKE', "%{$search}%")
                    ->orWhereHas('userInfo', function ($u) use ($search) {
                        $u->where('name', 'LIKE', "%{$search}%")
                            ->orWhere('employee_code', 'LIKE', "%{$search}%")
                            ->orWhere('mobile_no', 'LIKE', "%{$search}%")
                            ->orWhere('email', 'LIKE', "%{$search}%");
                    });
            });
        }

        $this->exportData = $query->get()->map(function ($item, $index) {
            return [
                'Sno'               => $index + 1,
                'PR From - To'      => optional($item->payrollInfo)
                                            ? Carbon::parse($item->payrollInfo->pr_from)->format('d-M-y') . ' / ' . Carbon::parse($item->payrollInfo->pr_to)->format('d-M-y')
                                            : '',
                'Name'              => optional($item->userInfo)->name,
                'Employee Code'     => optional($item->userInfo)->employee_code,
                'Present / Total Days' => $item->p_total_days . ' / ' . $item->total_days,
                'Leave Days'        => $item->leave_days,
                'Base Amount'       => $item->base_amount,
                'Basic Amount'      => $item->basic_amount,
                'DA Amount'         => $item->da_amount,
                'Conveyance'        => $item->conveyance_amount,
                'Medical'           => $item->medical_amount,
                'HRA'               => $item->hra_amount,
                'OverTime Amount'   => $item->ot_amount,
                'ExtraDay Amount'   => $item->ed_amount,
                'Gross Salary'      => $item->total_amount,
                'PF Amount'         => $item->pf_amount,
                'ESI Amount'        => $item->esi_amount,
                'TDS Amount'        => $item->tds_amount,
                'PT Amount'         => $item->pt_amount,
                'Advance'           => $item->advance_amount,
                'Deduction'         => $item->deduction_amount,
                'Net Salary'        => $item->net_amount,
                'Note'              => $item->note,
            ];
        });

        return $this->exportData;
    }

    public function styles(Worksheet $sheet)
    {
        // Bold header row
        $sheet->getStyle('A1:W1')->getFont()->setBold(true);

        // Highlight Net Salary column for readability
        $lastRow = $this->exportData->count() + 1;
        $sheet->getStyle('V2:V' . $lastRow)->getFont()->setBold(true);
    }

    public function headings(): array
    {
        return [
            'Sno',
            'PR From - To',
            'Name',
            'Employee Code',
            'Present / Total Days',
            'Leave Days',
            'Base Amount',
            'Basic Amount',
            'DA Amount',
            'Conveyance',
            'Medical',
            'HRA',
            'OverTime Amount',
            'ExtraDay Amount',
            'Gross Salary',
            'PF Amount',
            'ESI Amount',
            'TDS Amount',
            'PT Amount',
            'Advance',
            'Deduction',
            'Net Salary',
            'Note',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,   // Sno
            'B' => 22,  // PR From - To
            'C' => 25,  // Name
            'D' => 18,  // Employee Code
            'E' => 18,  // Present / Total Days
            'F' => 12,  // Leave Days
            'G' => 15,  // Base Amount
            'H' => 15,  // Basic Amount
            'I' => 15,  // DA Amount
            'J' => 14,  // Conveyance
            'K' => 14,  // Medical
            'L' => 14,  // HRA
            'M' => 16,  // OverTime Amount
            'N' => 16,  // ExtraDay Amount
            'O' => 16,  // Gross Salary
            'P' => 14,  // PF Amount
            'Q' => 14,  // ESI Amount
            'R' => 14,  // TDS Amount
            'S' => 14,  // PT Amount
            'T' => 14,  // Advance
            'U' => 16,  // Deduction
            'V' => 16,  // Net Salary
            'W' => 30,  // Note
        ];
    }
}
