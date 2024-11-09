<?php

namespace App\Exports;

use App\Models\JobListSr;
use Maatwebsite\Excel\Concerns\FromCollection;

class JobExportSr implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return JobListSr::all();
    }
}
