<?php

namespace App\Exports;

use App\Models\StockSr;
use App\Models\Productmaster;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;  
use Illuminate\Support\Facades\DB;


class StockExportSr implements FromCollection, WithHeadings, WithColumnWidths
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
        $query = StockSr::query();

        $query->with(['statusInfo','updatedByInfo:id,name','createdByInfo:id,name','soldInfo:id,name,mobile_no','orderInfo','productInfo']);

        if (!empty($this->filters['category']) && $this->filters['category'] != 0) {

            $productIds = Productmaster::where('categoryid',$this->filters['category'])->pluck('id')->toArray();
            $query->where('product_id', $productIds);
        }

        if (!empty($this->filters['stock_product']) && $this->filters['stock_product'] != 0) {
            $query->where('product_id', $this->filters['stock_product']);
        }

        if (!empty($this->filters['status_id']) && $this->filters['status_id'] != 0) {
            $query->where('status', $this->filters['status_id']);
        }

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
                    $query->where('sno', 'LIKE', "%{$search}%")
                    ->orWhereHas('productInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%")
                            ->orWhere('hsncode', 'LIKE', "%{$search}%")
                            ->orWhereHas('categoryInfo', function ($subQuery) use ($search) {
                                $subQuery->where('name', 'LIKE', "%{$search}%"); // Replace 'category_name' with the actual column name
                            });
                    })

                      ->orWhereHas('soldInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%")
                          ->orWhere('mobile_no', 'LIKE', "%{$search}%");
                      })
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
                });

            }



            return $query->get()->map(function ($job) {
                return [
                    'Job ID' => $job->job_id,
                    'Client' => optional($job->clientInfo)->name,
                    'Mobile No' => optional($job->clientInfo)->mobile_no,
                    'Complaint' => $job->complaints,
                    'Service Type' => optional($job->serviceTypeInfo)->name,
                    'Barnd' => optional($job->brandInfo)->name,
                    'Model' => optional($job->modelInfo)->name,
                    'Serial No'=> $job->serial_no,
                    'Service Amount' => $job->service_amount,
                    'Order Amount' => $job->order_amount,
                    'Advance Amount' => $job->advance_amount,
                    'Status' => optional($job->statusInfo)->name,
                    'Created By' => optional($job->createdByInfo)->name,
                    'Updated By' => optional($job->updatedByInfo)->name,
                    'Created At' => $job->created_at->format('d-m-Y'),
                    'Updated At' => $job->updated_at->format('d-m-Y'),
                ];
            });
    }

    public function headings(): array
    {
        return [
                    'Job ID',
                    'Client',
                    'Mobile No',
                    'Complaint',
                    'Service Type',
                    'Barnd',
                    'Model',
                    'Serial No',
                    'Service Amount',
                    'Order Amount',
                    'Advance Amount',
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
            'C' => 30, 
            'D' => 50, 
            'E' => 25, 
            'F' => 25, 
            'G' => 25, 
            'H' => 30, 
            'I' => 20,
            'J' => 20,
            'K' => 20,
            'L' => 20,
            'M' => 20,
            'N' => 15,
            'O' => 15,
        ];
    }

}
