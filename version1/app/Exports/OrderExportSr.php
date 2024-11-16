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

        $query->with(['statusInfo','productInfo:id,name', 'dealerInfo:id,name','jobInfo','updatedByInfo','createdByInfo'])->orderBy('id', 'desc');
    }
}
