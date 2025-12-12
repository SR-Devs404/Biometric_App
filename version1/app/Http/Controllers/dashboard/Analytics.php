<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Dompdf\Dompdf;
use Dompdf\Options;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Helpers\NumberFormatter;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Support\Facades\App;

class Analytics extends Controller
{
  public function index()
  {
    
    $user = Auth::user();

            return view('content.dashboard.dashboard');
  }

  
  

private function cleaneName($name){

        $cleanedName = preg_replace('/[^a-zA-Z0-9_]/', '_', $name);

        $cleanedName = preg_replace('/_+/', '_', $cleanedName);

        $cleanedName = trim($cleanedName, '_');

        return $cleanedName;

    }

    
    public function dashboardData(Request $request){

        $totalEmployee = $totalPresent = $totalAbsent = $medicalLeave = $casualLeave = $special = $missed = $over = 0;

        try {
            $startDate = $request->start_date ?? null;
            $endDate = $request->end_date ?? null;
            
            if ($startDate && $endDate) {
                $totalEmployee = $this->totalEmployee($startDate,$endDate);
                $totalPresent = $this->totalPresent($startDate,$endDate);
                $totalAbsent = $this->totalAbsent($startDate,$endDate);
                $medicalLeave = $this->medicalLeave($startDate,$endDate);
                $casualLeave = $this->casualLeave($startDate,$endDate);
                $special = $this->special($startDate,$endDate);
                $missed = $this->missed($startDate,$endDate);
                $over = $this->over($startDate,$endDate);
        
            }

        return response()->json([
            'success' => true,
            'todayJob' => $totalEmployee,
            'openJob' => $totalPresent,
            'completedJob' => $totalAbsent,
            'deliveredJob' => $medicalLeave,
            'approvalWaiting' => $casualLeave,
            'approvedJob' => $special,
            'returnJob' => $missed,
            'warning' => $over,
            
        ],200);

    } catch (\Exception $e) {
        // Rollback the transaction on error uiuoirewruwoerwe
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
    }

  public function totalEmployee($startDate,$endDate){

        $totalEmployees = Employee::where('status',1)->count();

        return $totalEmployees;

  }
  
  public function totalPresent($startDate,$endDate){

        $present = Attendance::whereBetween("att_date", [$startDate, $endDate])->whereIn('status',[4,5])->count();

        return $present;
  }

  public function totalAbsent($startDate,$endDate){

       $absent = Attendance::whereBetween("att_date", [$startDate, $endDate])->where('status', 3)->count();

       return $absent;
  }

  public function medicalLeave($startDate,$endDate){

    $medicalLeave = Attendance::whereBetween("att_date", [$startDate, $endDate])->where('status', 6)->count();

    return $medicalLeave;

  }

  public function casualLeave($startDate,$endDate){

    $casualLeave = Attendance::whereBetween("att_date", [$startDate, $endDate])->where('status', 7)->count();

    return $casualLeave;
  }

  public function special($startDate,$endDate){

    $special = Attendance::whereBetween("att_date", [$startDate, $endDate])->where('status', 8)->count();

    return $special;
  }

  public function missed($startDate,$endDate){

    $missed = Attendance::whereBetween("att_date", [$startDate, $endDate])->sum('missed_punch');

    return $missed;
  }

  public function over($startDate,$endDate){

    $over = Attendance::whereBetween("att_date", [$startDate, $endDate])->where('status', 13)->count();

    return $over;
  }



    
}
