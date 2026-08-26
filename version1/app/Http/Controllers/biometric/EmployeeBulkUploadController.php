<?php

namespace App\Http\Controllers\biometric;

use App\Http\Controllers\Controller;

use App\Exports\EmployeesBulkExport;
use App\Imports\EmployeesBulkImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class EmployeeBulkUploadController extends Controller
{
    public function downloadSample()
    {
        return Excel::download(new EmployeesBulkExport, 'employees_bulk_upload_sample.xlsx');
    }

    public function upload(Request $request)
    {
        
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls|max:5120',
        ]);

        try {
            $import = new EmployeesBulkImport();
            Excel::import($import, $request->file('excel_file'));

            if ($import->failures()->isNotEmpty()) {
                $errors = $import->failures()->map(function ($failure) {
                    return "Row {$failure->row()}: " . implode(', ', $failure->errors());
                })->implode(' | ');

                return response()->json([
                    'success' => false,
                    'message' => "Some rows failed validation: {$errors}",
                ], 422);
            }

            $message = "Updated {$import->updatedCount} employee(s) successfully.";
            if (!empty($import->notFound)) {
                $message .= ' Not found (skipped): ' . implode(', ', $import->notFound);
            }

            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage(),
            ], 422);
        }
    }
}