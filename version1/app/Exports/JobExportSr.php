<?php

namespace App\Exports;

use App\Models\JobListSr;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;  
use Illuminate\Support\Facades\DB;


class JobExportSr implements FromCollection, WithHeadings, WithColumnWidths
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
        return JobListSr::all();
    }
}
