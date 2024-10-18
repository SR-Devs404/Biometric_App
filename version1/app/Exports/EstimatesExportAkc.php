<?php

namespace App\Exports;

use App\Models\EstimateAkc;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;  
use Illuminate\Support\Facades\DB;

class EstimatesExportAkc implements FromCollection, WithHeadings, WithColumnWidths
{
    protected $filters;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = EstimateAkc::query();

        $query->with(['statusInfo', 'createdByInfo', 'updatedByInfo', 'clientInfo', 'estServiceInfo']);

        // Apply client filter
        if (!empty($this->filters['client_id']) && $this->filters['client_id'] != 0) {
            $query->where('user_id', $this->filters['client_id']);
        }

        // Apply bill type filter
        if (!empty($this->filters['bill_type']) && $this->filters['bill_type'] != 0) {
            $query->where('type', $this->filters['bill_type']);
        }

        // Apply status filter
        if (!empty($this->filters['status_id']) && $this->filters['status_id'] != 0) {
            $query->where('status', $this->filters['status_id']);
        }

        // Apply date range filter
        if (!empty($this->filters['filter_date_range'])) {
                $filterDateRange = $this->filters['filter_date_range'];
            $dates = explode(' to ', $filterDateRange);
            if (count($dates) == 2) {
                $startDate = $dates[0];
                $endDate = $dates[1];
    
                // Filter the query based on the date range
                $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            }        }

            if (!empty($this->filters['search'])) {
                $search = $this->filters['search'];
                $query->where(function ($query) use ($search) {
                    $query->where('est_no', 'LIKE', "%{$search}%")  // Search in estimation number
                          ->orWhereHas('clientInfo', function ($q) use ($search) {
                              $q->where('name', 'LIKE', "%{$search}%");  // Search in client name
                          })
                          ->orWhereHas('statusInfo', function ($q) use ($search) {
                            $q->where('name', 'LIKE', "%{$search}%");  // Search in client name
                        });
                });
            }

        // Fetch the data and select necessary fields
        return $query->get()->map(function ($estimate) {
            return [
                'Estimation No' => $estimate->est_no,
                'Client' => optional($estimate->clientInfo)->name,
                'Total Amount' => $estimate->grand_total,
                'Status' => optional($estimate->statusInfo)->name,
                'Created By' => optional($estimate->createdByInfo)->name,
                'Updated By' => optional($estimate->updatedByInfo)->name,
                'Created At' => $estimate->created_at->format('d-m-Y'),
                'Updated At' => $estimate->updated_at->format('d-m-Y'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Estimation No',
            'Client',
            'Total Amount',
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
            'A' => 20, // Estimation No
            'B' => 30, // Client
            'C' => 15, // Total Amount
            'D' => 20, // Status
            'E' => 25, // Created By
            'F' => 25, // Updated By
            'G' => 15, // Created At
            'H' => 15, // Updated At
        ];
    }
}
