<?php

namespace App\Exports;

use App\Models\InvoiceAkc;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;  
use Illuminate\Support\Facades\DB;


class InvoiceExportAkc implements FromCollection, WithHeadings, WithColumnWidths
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
        $query = InvoiceAkc::query();

        $query->with(['statusInfo', 'createdByInfo', 'updatedByInfo', 'clientInfo', 'invServiceInfo']);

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
                    $query->where('inv_no', 'LIKE', "%{$search}%")  // Search in estimation number
                          ->orWhereHas('clientInfo', function ($q) use ($search) {
                              $q->where('name', 'LIKE', "%{$search}%");  // Search in client name
                          })
                          ->orWhereHas('statusInfo', function ($q) use ($search) {
                            $q->where('name', 'LIKE', "%{$search}%");  // Search in client name
                        });
                });
            }

        // Fetch the data and select necessary fields
        return $query->get()->map(function ($invoice) {
            return [
                'Invoice No' => $invoice->inv_no,
                'Client' => optional($invoice->clientInfo)->name,
                'Due Amount' => $invoice->due_amount,
                'Paid Amount' => $invoice->paid_amount,
                'Received Amount' => $invoice->received_amount,
                'Total Amount' => $invoice->grand_total,
                'Status' => optional($invoice->statusInfo)->name,
                'Created By' => optional($invoice->createdByInfo)->name,
                'Updated By' => optional($invoice->updatedByInfo)->name,
                'Created At' => $invoice->created_at->format('d-m-Y'),
                'Updated At' => $invoice->updated_at->format('d-m-Y'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Invoice No',
            'Client',
            'Due Amount',
            'Paid Amount',
            'Received Amount',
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
            'A' => 20, 
            'B' => 30, 
            'C' => 15, 
            'D' => 15, 
            'E' => 15, 
            'F' => 15, 
            'G' => 25, 
            'H' => 25, 
            'I' => 15,
            'K' => 15
        ];
    }
}
