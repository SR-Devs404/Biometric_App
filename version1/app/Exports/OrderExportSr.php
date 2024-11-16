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

                        if($this->filters['search'] == 0){
                            return $query->get()->map(function ($order) {
                                return [
                                    'Status' => optional($order->statusInfo)->name,
                                    'Product' => $order->job_id,
                                    'Serial No' => optional($order->productInfo)->name,
                                    'Quantity' => $order->qty,
                                    'Dealer' => optional($order->dealerInfo)->name,
                                    'Client' => optional($order->clientInfo)->name,
                                    'Sale Amount' => $order->sale_amount,
                                    'Purchase Amount' => $order->purchase_amount,
                                    'Paid Amount' => $order->paid_amount,
                                    'Paid Date' => $order->paid_date,
                                    'Sold Date' => $order->sold_date,
                                    'Job ID' => optional($order->jobInfo)->job_di,
                                    'Remark' => $order->remark,
                                    'Created By' => optional($order->createdByInfo)->name,
                                    'Updated By' => optional($order->updatedByInfo)->name,
                                    'Created At' => $order->created_at->format('d-m-Y'),
                                    'Updated At' => $order->updated_at->format('d-m-Y'),
                                ];
                            });
                        }
                        else{
                            return $query->get()->map(function ($order) {
                                return [
                                    'Status' => optional($order->statusInfo)->name,
                                    'Product' => $order->job_id,
                                    'Serial No' => optional($order->productInfo)->name,
                                    'Quantity' => $order->qty,
                                    'Dealer' => optional($order->dealerInfo)->name,
                                    'Purchase Amount' => $order->purchase_amount,
                                    'Paid Amount' => $order->paid_amount,
                                    'Paid Date' => $order->paid_date,
                                    'Remark' => $order->remark,
                                    ];
                            });
                        }            
    }
}
