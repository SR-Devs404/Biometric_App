<?php

namespace App\Exports;

use App\Models\BillingSr;
use App\Models\User;
use App\Models\BillingItemSr;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;  
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;


class SalesExport implements FromCollection, WithHeadings, WithColumnWidths, WithStyles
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
        $query = BillingSr::query();

        $query->with(['statusInfo','updatedByInfo:id,name','createdByInfo:id,name','clientInfo:id,name,mobile_no,gst_no','billingItemInfo','jobInfo']);

        if (!empty($this->filters['invoice_client']) && $this->filters['invoice_client'] != 0) {
            $query->where('client_id', $this->filters['invoice_client']); 
            
        }
     
        if ($this->filters['invoice_no'] != 0) {
            $query->where('invoice_no', $this->filters['invoice_no']);

        }

        if ($this->filters['gst_type'] != 0) {
            $query->where('type', $this->filters['gst_type']);

        }
    
        if ($this->filters['status_id'] != 0) {
            $query->where('status', $this->filters['status_id']);
        }

        if (!empty($this->filters['filter_date_range'])) {
            // Split the date range into start and end date
            $dates = explode(' to ', $this->filters['filter_date_range']);
            if (count($dates) == 2) {
                $startDate = $dates[0];
                $endDate = $dates[1];
    
                // Filter the query based on the date range
                $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            }
        }
        
    
        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function ($query) use ($search) {
                $query->where('invoice_no', 'LIKE', "%{$search}%")
                      ->orWhereHas('clientInfo', function ($q) use ($search) {
                          $q->where('mobile_no', 'LIKE', "%{$search}%")
                            ->orWhere('name', 'LIKE', "%{$search}%"); // Combined these into one 'orWhere'
                      })
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            });
        }


        if($this->filters['type'] == 1){
            return $query->get()->map(function ($sales, $index) {
                if ($sales->status == 6) {
                    return [
                        'Sno' => $index + 1,
                        'Invoice NO' => $sales->invoice_no,
                        'Invoice Date' => $sales->created_at->format('d-m-Y'),
                        'Customer' => 'Canceld',
                        'GST NO' => '',
                        'SGST' => '',
                        'CGST' => '',
                        'GST' => '',
                        'IGST' => '',
                        'SGST Amount' => '',
                        'CGST Amount' => '',
                        'GST Amount' => '',
                        'IGST Amount' => '',
                        'Net Amount' => '',
                        'Round Off' => '',
                        'Discount' => '',
                        'Total Amount' => '',
                    ];
                }
    
                return [
                    'Sno' => $index + 1,
                    'Invoice NO' => $sales->invoice_no,
                    'Invoice Date' => $sales->created_at->format('d-m-Y'),
                    'Customer' => $sales->clientInfo->name,
                    'GST NO' => optional($sales->clientInfo)->gst_no,
                    'SGST' => $sales->type == 3 ? 0 : $sales->billingItemInfo->pluck('sgst')->unique()->implode(','),
                    'CGST' => $sales->type == 3 ? 0 : $sales->billingItemInfo->pluck('cgst')->unique()->implode(','),
                    'GST' => $sales->type == 3 ? 0 : $sales->billingItemInfo->pluck('tax')->unique()->implode(','),
                    'IGST' => $sales->type != 3 ? 0 : $sales->billingItemInfo->pluck('tax')->unique()->implode(','),
                    'SGST Amount' => $sales->type == 3 ? 0 : $sales->bill_sgst_amt,
                    'CGST Amount' => $sales->type == 3 ? 0 : $sales->bill_cgst_amt,
                    'GST Amount' => $sales->type == 3 ? 0 : $sales->bill_toatal_tax,
                    'IGST Amount' => $sales->type != 3 ? 0 : $sales->bill_toatal_tax,
                    'Net Amount' => $sales->bill_net_amt,
                    'Round Off' => $sales->bill_round_off,
                    'Discount' => $sales->discount,
                    'Total Amount' => $sales->bill_total_amt,
                ];
            });
        }
        else{
            return $query->get()->map(function ($sales, $index) {
                return [
                    'Sno' => $index + 1, // Auto-incrementing serial number
                    'Invoice NO' => $sales->invoice_no,
                    'Invoice Date' => $sales->created_at->format('d-m-Y'),
                    'Customer' => $sales->clientInfo->name,
                    'Mobile No' => $sales->clientInfo->mobile_no,
                    'GST NO' => optional($sales->clientInfo)->gst_no,
                    'SGST' => $sales->billingItemInfo->pluck('sgst')->unique()->implode(','),
                    'CGST' => $sales->billingItemInfo->pluck('cgst')->unique()->implode(','),
                    'GST' => $sales->billingItemInfo->pluck('tax')->unique()->implode(','),
                    'SGST Amount' => $sales->sgst_amt,
                    'CGST Amount' => $sales->cgst_amt,
                    'GST Amount' => $sales->toatal_tax,
                    'Net Amount' => $sales->net_amt,
                    'Round Off' => $sales->round_off,
                    'Total Amount' => $sales->total_amt,
                    'Discount' => $sales->discount,
                    'Status' => optional($sales->statusInfo)->name,
                    'Paid Date' => $sales->paid_date,
                    'Paid Amount' => $sales->paid_amt,
                    'Balance Amount' => $sales->balance_amt,
                    'Mode Of Payment' => $sales->mfp,
                    'GPAY' => $sales->g_pay,
                    'Cash' => $sales->cash,
                    'Received Amount' => $sales->received,
                    'Given Amount' => $sales->given,
                    'Created By' => optional($sales->createdByInfo)->name,
                    'Updated By' => optional($sales->updatedByInfo)->name,
                    'Created At' => $sales->created_at->format('d-m-Y'),
                    'Updated At' => $sales->updated_at->format('d-m-Y'),
                ];
            });
        }
        
            
    }

    public function styles(Worksheet $sheet)
    {
        foreach ($this->collection() as $index => $sales) {
            if ($sales['Customer'] === 'Canceld') {
                $row = $index + 2; // +2 because headings are in row 1
                $sheet->getStyle("A{$row}:N{$row}")->applyFromArray([
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FFFF00'], // Yellow background
                    ]
                ]);
            }
        }
    }

    public function headings(): array
{
    if ($this->filters['type'] == 1) {
        return [
            'Sno',
            'Invoice NO',
            'Invoice Date',
            'Customer',
            'GST NO',
            'SGST',
            'CGST',
            'GST',
            'IGST',
            'SGST Amount',
            'CGST Amount',
            'GST Amount',
            'IGST Amount',
            'Net Amount',
            'Round Off',
            'Discount',
            'Total Amount',
        ];
    } else {
        return [
            'Sno',
            'Invoice NO',
            'Invoice Date',
            'Customer',
            'Mobile No',
            'GST NO',
            'SGST',
            'CGST',
            'GST',
            'SGST Amount',
            'CGST Amount',
            'GST Amount',
            'Net Amount',
            'Round Off',
            'Total Amount',
            'Discount',
            'Status',
            'Paid Date',
            'Paid Amount',
            'Balance Amount',
            'Mode Of Payment',
            'GPAY',
            'Cash',
            'Received Amount',
            'Given Amount',
            'Created By',
            'Updated By',
            'Created At',
            'Updated At',
        ];
    }
}


public function columnWidths(): array
{
    if ($this->filters['type'] == 1) {
        return [
            'A' => 10, 
            'B' => 20, 
            'C' => 20, 
            'D' => 25, 
            'E' => 20, 
            'F' => 20,  
            'G' => 20,
            'H' => 20,
            'I' => 20,
            'J' => 20,
            'K' => 20,
            'L' => 20,
            'M' => 20,
            'N' => 20,
            'O' => 20,
            'p' => 20,
            'Q' => 20,
        ];
    } else {
        return [
            'A' => 10, 
            'B' => 20, 
            'C' => 20, 
            'D' => 25, 
            'E' => 20, 
            'F' => 20,  
            'G' => 20,
            'H' => 20,
            'I' => 20,
            'J' => 20,
            'K' => 20,
            'L' => 20,
            'M' => 20,
            'N' => 20,
            'O' => 20,
            'P' => 20,
            'Q' => 20,
            'R' => 20,
            'S' => 20,
            'T' => 20,
            'U' => 20,
            'V' => 20,
            'W' => 20,
            'X' => 20,
            'Y' => 20,
            'Z' => 20,
            'AA' => 20,
            'AB' => 20,
        ];
    }
}


}
