<?php

namespace App\Exports;

use App\Models\Headerpage;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;  
use Illuminate\Support\Facades\DB;


class HeaderExport implements FromCollection, WithHeadings, WithColumnWidths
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
        $query = Headerpage::query();

        $query->with('statusInfo')->with('userInfo:id,name')->with('updatedByInfo:id,name');

        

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
                    $query->where('name', 'LIKE', "%{$search}%")
                  ->orWhereHas('userInfo', function ($q) use ($search) {
                      $q->where('name', 'LIKE', "%{$search}%");  
                  });
                  
             });

            }



            return $query->get()->map(function ($header) {
                return [
                    'Header Name' => $header->name,
                    'Status' => optional($header->statusInfo)->name,
                    'Created By' => optional($header->userInfo)->name,
                    'Updated By' => optional($header->updatedByInfo)->name,
                    'Created At' => $header->created_at->format('d-m-Y'),
                    'Updated At' => $header->updated_at->format('d-m-Y'),
                ];
            });
    }

    public function headings(): array
    {
        return [
                    'Header Name',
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
            'A' => 30, 
            'B' => 20,  
            'C' => 20,
            'D' => 20,
            'E' => 15,
            'F' => 15,
        ];
    }

}


