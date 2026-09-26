<?php

namespace App\Http\Controllers\biometric;

use App\Models\SalarySetting;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SalarySettingController extends Controller
{
    /**
     * Display Salary Setup page.
     */
    public function index(Request $request)    
    {
         $menuID = $request->id;
        $salarySetting = SalarySetting::first();

        
        return view('content.crm.salarySetup', compact(
        'salarySetting',
        'menuID',
        
    ));
    }

    /**
     * Save / update Salary Setup.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'basic_salary_percentage' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],

            'da_percentage' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],

            'pf_wageceiling' => [
                'required',
                'numeric',
                'min:0',
            ],
             'esi_wageceiling' => [
                'required',
                'numeric',
                'min:0',
            ],
            'pf_caps' => [
                'required',
                'numeric',
                'min:0',
            ],


            'epf_percentage' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],

            'esi_percentage' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
        ]);

        $salarySetting = SalarySetting::first();

        if ($salarySetting) {

            $salarySetting->update($validated);

        } else {

            SalarySetting::create($validated);
        }

            /*
            |--------------------------------------------------------------------------
            | 2. Update PF & ESI Percentage for All Active Employees
            |--------------------------------------------------------------------------
            */

            Employee::query()
                ->where('status', 1)
                ->update([
                    'pf'  => $salarySetting->epf_percentage,
                    'esi' => $salarySetting->esi_percentage,
                ]);
   DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Salary settings updated successfully.',
        ]);
    }
}