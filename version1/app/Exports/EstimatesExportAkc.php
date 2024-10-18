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
    public function collection()
    {
        // Fetch estimates and return the required fields
        return EstimateAkc::select('est_no', 'client_id', 'advance_amount', 'grand_total', 'status_id', 'created_at', 'updated_at')->get();
    }

    public function headings(): array
    {
        // Define the headings for the Excel sheet
        return [
            'Estimation No',
            'Client',
            'Advance Payment',
            'Total Amount',
            'Status',
            'Created At',
            'Updated At'
        ];
    }

}
