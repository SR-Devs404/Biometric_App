<?php

namespace App\Exports;

use App\Models\EstimateAkc;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EstimatesExportAkc implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */

    protected $filters;
    public function __construct($filters)
    {
        $this->filters = $filters;
    }
    public function collection()
    {
        // Fetch estimates and return the required fields
        return EstimateAkc::select('est_no', 'user_id', 'grand_total', 'status', 'created_at', 'updated_at')->get();
    }

    public function headings(): array
    {
        // Define the headings for the Excel sheet
        return [
            'Estimation No',
            'Client',
            'Total Amount',
            'Status',
            'Created At',
            'Updated At'
        ];
    }

}
