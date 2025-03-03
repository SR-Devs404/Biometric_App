<?php

namespace App\Exports;

use App\Models\Expense;
use App\Models\User;
use App\Models\Headerpage;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;  
use Illuminate\Support\Facades\DB;

class ExpenseExport implements FromCollection, WithHeadings, WithColumnWidths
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
        $query = Expense::query();

        $query = Expense::with('statusInfo')->with('headerInfo')->with('userInfo:id,name')->with('updatedByInfo:id,name');

        if (!empty($this->filters['header']) && $this->filters['header'] != 0) {
            $query->where('headerid', $this->filters['header']); 
            
        }
     
        if (!empty($this->filters['employee']) && $this->filters['employee'] != 0) {
            $query->where('created_by', $this->filters['employee']);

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
                $query->whereBetween(DB::raw('DATE(created_by)'), [$startDate, $endDate]);
            }
        }
        
    
        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function ($query) use ($search) {
                $query->where('description', 'LIKE', "%{$search}%")
                ->orWhereHas('headerInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('userInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('updatedByInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                    });
            });
        }

            return $query->get()->map(function ($expense, $index) {
                return [
                    'Sno' => $index + 1, // Auto-incrementing serial number
                    'Date' => $expense->in_date,
                    'Name' =>  optional($expense->headerInfo)->name,
                    'Amount' => $expense->amount,
                    'Description' => $expense->description,
                    'Status' => optional($expense->statusInfo)->name,
                    'Created By' => optional($expense->userInfo)->name,
                    'Created At' => $expense->created_at,
                    'Updated By' => optional($expense->updatedByInfo)->name,
                    'Updated At' => $expense->updated_at,
                ];
            });
    }

    public function headings(): array
{
        return [
            'Sno',
            'Date',
            'Name',
            'Amount',
            'Description',
            'Status',
            'Created By',
            'Created At',
            'Updated By',
            'Uodated At',
        ]; 
}


public function columnWidths(): array
{
    
        return [
            'A' => 10, 
            'B' => 20, 
            'C' => 20, 
            'D' => 20, 
            'E' => 20, 
            'F' => 20,  
            'G' => 20,
            'H' => 20,
            'I' => 20,
            'J' => 20,
        ];
    
}


}
