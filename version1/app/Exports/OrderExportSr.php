<?php

namespace App\Exports;

use App\Models\OrderSr;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;  
use Illuminate\Support\Facades\DB;


class OrderExportSr implements FromCollection, WithHeadings, WithColumnWidths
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
        $query = OrderSr::query();

        $query->with(['statusInfo','productInfo:id,name', 'dealerInfo:id,name','jobInfo','updatedByInfo','createdByInfo','clientInfo'])->orderBy('id', 'desc');

        if (!empty($this->filters['order_dealer']) && $this->filters['order_dealer'] != 0) {
            $query->where('dealer', $this->filters['order_dealer']);
        }

        if (!empty($this->filters['order_product']) && $this->filters['order_product'] != 0) {
            $query->where('product', $this->filters['order_product']);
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
                    $query->where('s_no', 'LIKE', "%{$search}%")
                    ->orWhereHas('productInfo', function ($q) use ($search) {
                              $q->where('name', 'LIKE', "%{$search}%");  
                          })
                          ->orWhereHas('clientInfo', function ($q) use ($search) {
                            $q->where('mobile_no', 'LIKE', "%{$search}%");  
                          })
                          ->orWhereHas('clientInfo', function ($q) use ($search) {
                            $q->where('name', 'LIKE', "%{$search}%");  
                          })
                          ->orWhereHas('dealerInfo', function ($q) use ($search) {
                            $q->where('name', 'LIKE', "%{$search}%");  
                          })
                          ->orWhereHas('jobInfo', function ($q) use ($search) {
                            $q->where('job_id', 'LIKE', "%{$search}%");  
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
}
