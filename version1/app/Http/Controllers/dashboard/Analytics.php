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

        $todayJob = $openJob = $completedJob = $deliveredJob = $approvalWaiting = $approvedJob = $returnJob = $warning = $totalService = $completedService = $notCompletedService = 0;

        try {
            $startDate = $request->start_date ?? null;
            $endDate = $request->end_date ?? null;
            
            if ($startDate && $endDate) {
                $todayJob = $this->todayJob($startDate,$endDate);
                $openJob = $this->openJob($startDate,$endDate);
                $completedJob = $this->completedJob($startDate,$endDate);
                $deliveredJob = $this->deliveredJob($startDate,$endDate);
                $approvalWaiting = $this->approvalWaiting($startDate,$endDate);
                $approvedJob = $this->approvedJob($startDate,$endDate);
                $returnJob = $this->returnJob($startDate,$endDate);
                $warning = $this->warning($startDate,$endDate);
                $totalService = $this->totalService($startDate,$endDate);
                $completedService = $this->completedService($startDate,$endDate);
                $notCompletedService = $this->notCompletedService($startDate,$endDate);

                //chart
                $dailyService = $this->dailyService($startDate,$endDate);
                $monthlyService = $this->monthlyService($startDate,$endDate);
                $yearlyService = $this->yearlyService($startDate,$endDate);
                $yearlyOpen = $this->yearlyOpen($startDate,$endDate);
                $yearlyCompleted = $this->yearlyCompleted($startDate,$endDate);
                $yearlyDeliver = $this->yearlyDeliver($startDate,$endDate);
                $yearlyReturn = $this->yearlyReturn($startDate,$endDate);
            }

        return response()->json([
            'success' => true,
            'todayJob' => $todayJob,
            'openJob' => $openJob,
            'completedJob' => $completedJob,
            'deliveredJob' => $deliveredJob,
            'approvalWaiting' => $approvalWaiting,
            'approvedJob' => $approvedJob,
            'returnJob' => $returnJob,
            'warning' => $warning,
            'totalService' => $totalService,
            'completedService' => $completedService,
            'notCompletedService' => $notCompletedService,
            'dailyService' => $dailyService, 
            'monthlyService' => $monthlyService, 
            'yearlyService' => $yearlyService,
            'yearlyOpen' => $yearlyOpen,
            'yearlyCompleted' => $yearlyCompleted,
            'yearlyDeliver' => $yearlyDeliver,
            'yearlyReturn' => $yearlyReturn,
        ],200);

    } catch (\Exception $e) {
        // Rollback the transaction on error uiuoirewruwoerwe
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
    }

    
}
