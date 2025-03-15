<?php

namespace App\Exports;

use App\Models\PurchaseSr;
use App\Models\User;
use App\Models\PurchaseItemSr;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;  
use Illuminate\Support\Facades\DB;

class PurchaseExport implements FromCollection, WithHeadings, WithColumnWidths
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
        $query = PurchaseSr::query();

        $query = PurchaseSr::with(['statusInfo', 'dealerInfo:id,name,gst_no','updatedByInfo:id,name','createdByInfo:id,name','orderInfo' => function($query) {
            $query->with(['productInfo:id,name', 'dealerInfo:id,name']);
            },
            'purchaseItemInfo'=> function($query) {
                $query->with(['productInfo:id,name']);
                },
            ]);

        if (!empty($this->filters['order_dealer']) && $this->filters['order_dealer'] != 0) {
            $query->where('supplier_id', $this->filters['order_dealer']); 
            
        }
     
        if (!empty($this->filters['purchase_invoice']) && $this->filters['purchase_invoice'] != 0) {
            $query->where('invoice_no', $this->filters['purchase_invoice']);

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
                $query->whereBetween('invoice_date', [$startDate, $endDate]);

            }
        }
        
    
        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function ($query) use ($search) {
                $query->where('purchase_no', 'LIKE', "%{$search}%")
                      ->orWhere('invoice_no', 'LIKE', "%{$search}%") // Changed to 'orWhere'
                      ->orWhereHas('dealerInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      })
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            });
        }

            return $query->get()->map(function ($purchase, $index) {
                return [
                    'Sno' => $index + 1, // Auto-incrementing serial number
                    'Invoice NO' => $purchase->invoice_no,
                    'Invoice Date' => $purchase->invoice_date,
                    'Dealer' => $purchase->dealerInfo->name,
                    'GST NO' => optional($purchase->dealerInfo)->gst_no,
                    'SGST' => $purchase->purchaseItemInfo->pluck('sgst_tax')->unique()->implode(','),
                    'CGST' => $purchase->purchaseItemInfo->pluck('cgst_tax')->unique()->implode(','),
                    'GST' => $purchase->purchaseItemInfo->pluck('tax')->unique()->implode(','),
                    'SGST Amount' => $purchase->sgst_amt + ($purchase->courier_amount * $purchase->courier_gst / 200),
                    'CGST Amount' => $purchase->cgst_amt + ($purchase->courier_amount * $purchase->courier_gst / 200),
                    'GST Amount' => $purchase->total_tax + ($purchase->courier_amount * $purchase->courier_gst / 100),                    
                    'Net Amount' => $purchase->net_amt,
                    'Courier Amount' => round($purchase->courier_amount + ($purchase->courier_amount * $purchase->courier_gst / 100)),
                    'Total Amount' => $purchase->total_amt,
                ];
            });
    }

    public function headings(): array
{
        return [
            'Sno',
            'Invoice NO',
            'Invoice Date',
            'Customer',
            'GST NO',
            'SGST',
            'CGST',
            'GST',
            'SGST Amount',
            'CGST Amount',
            'GST Amount',
            'Net Amount',
            'Courier Amount',
            'Total Amount',
        ]; 
}


public function columnWidths(): array
{
    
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
        ];
    
}


}
