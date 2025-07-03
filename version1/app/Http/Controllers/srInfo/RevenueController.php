<?php

namespace App\Http\Controllers\srInfo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobListSr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use App\Helpers\NumberFormatter;
use App\Models\BillingSr;
use App\Models\Expense;
use App\Models\PurchaseReturn;
use App\Models\PurchaseSr;
use App\Models\StockSr;
use Illuminate\Support\Str;


class RevenueController extends Controller
{
    public function revenue(Request $request){

        $user = Auth::user();

        if($user->theme == 1){
            return view('content.revenue.revenueDark');
        }
        else{
            return view('content.revenue.revenue');
        }

    }

    public function revenueData(Request $request){

        $sales = $service = $online = $cash = $companyProfit = $companyRevenue = $billingRevenue = $purchase = $billingProfit = $expense = $saleProfit = $inStock = 0;
        
        try {
            $startDate = $request->start_date ?? null;
            $endDate = $request->end_date ?? null;
            
            if ($startDate && $endDate) {
                $sales = $this->sales($startDate,$endDate);
                $service = $this->service($startDate,$endDate);
                $online = $this->online($startDate,$endDate);
                $cash = $this->cash($startDate,$endDate);
                $companyRevenue = $this->companyRevenue($startDate,$endDate);
                $billingRevenue = $this->billingRevenue($startDate,$endDate);
                $purchase = $this->purchase($startDate,$endDate);
                $billingProfit = $this->billingProfit($startDate,$endDate);
                $companyProfit = $this->companyProfit($startDate,$endDate);
                $saleProfit = $this->salesProfit($startDate,$endDate);
                $expense = $this->expense($startDate,$endDate);
                $inStock = $this->inStock($startDate,$endDate);

                //chart
                $dailySales = $this->dailySales($startDate,$endDate);
                $dailyService = $this->dailyService($startDate,$endDate);
                $monthlyRevenue = $this->monthlyRevenue($startDate,$endDate);
                $monthlyService = $this->monthlyService($startDate,$endDate);
                $yearlyRevenue = $this->yearlyRevenue($startDate,$endDate);
                $yearlyService = $this->yearlyService($startDate,$endDate);
                $yearlyExpense = $this->yearlyExpense($startDate,$endDate);
                $yearlyProfit = $this->yearlyProfit($startDate,$endDate);
            }

        return response()->json([
            'success' => true,
            'sales' => NumberFormatter::formatIndian($sales),
            'service' => NumberFormatter::formatIndian($service),
            'online' => NumberFormatter::formatIndian($online),
            'cash' => NumberFormatter::formatIndian($cash),
            'companyRevenue' => NumberFormatter::formatIndian($companyRevenue),
            'billingRevenue' => NumberFormatter::formatIndian($billingRevenue),
            'purchase' => NumberFormatter::formatIndian($purchase),
            'companyProfit' => NumberFormatter::formatIndian(number_format($companyProfit, 2, '.', '')),
            'billingProfit' => NumberFormatter::formatIndian($billingProfit),
            'saleProfit' => NumberFormatter::formatIndian(number_format($saleProfit, 2, '.', '')),
            'expense' => NumberFormatter::formatIndian($expense),
            'inStock' => NumberFormatter::formatIndian(number_format($inStock, 2, '.', '')),
            'dailySales' => $dailySales, 
            'monthlyRevenue' => $monthlyRevenue, 
            'yearlyRevenue' => $yearlyRevenue,
            'dailyService' => $dailyService, 
            'monthlyService' => $monthlyService, 
            'yearlyService' => $yearlyService,
            'yearlyExpense' => $yearlyExpense,
            'yearlyProfit' => $yearlyProfit
        ],200);

    } catch (\Exception $e) {
        // Rollback the transaction on error uiuoirewruwoerwe
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }

    }

    public function sales($startDate,$endDate){

        $paidAmount = BillingSr::where('status', 3)->whereBetween('d_paid_date', [$startDate, $endDate])->sum('total_amt');
        $partialAmount = BillingSr::where('status', 14)->whereBetween('d_paid_date', [$startDate, $endDate])->sum('paid_amt');
        $canceledAmount = BillingSr::where('status', 6)->whereBetween('d_paid_date', [$startDate, $endDate])->sum('total_amt');

        $salesAmount = $paidAmount + $partialAmount + $canceledAmount;

        return $salesAmount;

    }

    public function salesProfitCost($startDate,$endDate){

        $inStock = 0;
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $paidAmount = BillingSr::where('status', 3)->whereBetween('d_paid_date', [$startDate, $endDate])->sum('profit');

        $partialAmountP = BillingSr::where('status', 14)->whereBetween('d_paid_date', [$startDate, $endDate])->sum('paid_amt');
        $partialAmount = BillingSr::where('status', 14)->whereBetween('d_paid_date', [$startDate, $endDate])->sum('profit');

        $canceledAmount = BillingSr::where('status', 6)->whereBetween('d_paid_date', [$startDate, $endDate])->sum('profit');

        if ($start->diffInDays($end) >= 25) {
        $inStock = $this->inStock($startDate, $endDate);
        }

        $totalAmount = $paidAmount + $partialAmount + $canceledAmount;
        $purchaseCost = $partialAmount - $partialAmountP;

        $salesAmount = $totalAmount - $purchaseCost;

        $salesAmount -= $inStock;

        return $salesAmount;

    }

    public function inStock($startDate,$endDate){

         $start = Carbon::parse($startDate)->startOfMonth();    
         $end = Carbon::parse($endDate)->endOfMonth();           
         $nextMonthStart = $end->copy()->addDay()->startOfDay(); 

        
        $inStock = StockSr::where('status', 17)->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])->sum('purchase_cost');
        $soldStock = StockSr::where('status', 18)->whereDate('sold_at', '>=', $nextMonthStart)->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])->sum('purchase_cost');

        $stock = $inStock + $soldStock;

        return $stock;

    }


    public function service($startDate,$endDate){

        $serviceAmount = JobListSr::whereIn('status',[8, 11, 19])->where('gst',0)->whereBetween('delivered_date', [$startDate, $endDate])->sum('service_amount');
        $discount = JobListSr::whereIn('status',[8, 11, 19])->where('gst',0)->whereBetween('delivered_date', [$startDate, $endDate])->sum('discount');

        $totalAmount = $serviceAmount - $discount;

        return $totalAmount;
    }

    public function online($startDate,$endDate){

        $jobID = BillingSr::whereNot('job_id',0)->pluck('job_id')->toArray();

        $salesAmount = BillingSr::whereBetween('d_paid_date', [$startDate, $endDate])->sum('g_pay');
        $serviceAmount = JobListSr::whereNotIn('id',$jobID)->whereBetween('delivered_date', [$startDate, $endDate])->sum('g_pay');

        $onlineAmount = $salesAmount + $serviceAmount;

        return $onlineAmount;
    }

    public function cash($startDate,$endDate){

        $jobID = BillingSr::whereNot('job_id',0)->pluck('job_id')->toArray();

        $salesAmount = BillingSr::whereBetween('d_paid_date', [$startDate, $endDate])->sum('cash');
        $serviceAmount = JobListSr::whereNotIn('id',$jobID)->whereBetween('delivered_date', [$startDate, $endDate])->sum('cash');

        $cashAmount = $salesAmount + $serviceAmount;

        return $cashAmount;
    }

    public function companyRevenue($startDate,$endDate){

        $salesAmount = BillingSr::whereNot('status', 6)->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])->sum('total_amt');
        $cancelAmount = BillingSr::where('status',6)->whereNotNull('d_paid_date')->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])->sum('total_amt');

        $companyRevenue = $salesAmount + $cancelAmount;

        return $companyRevenue;
    }

    public function billingRevenue($startDate,$endDate){

        $billingRevenue = BillingSr::whereNot('status',6)->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])->sum('bill_total_amt');

        return $billingRevenue;
    }

    public function purchase($startDate,$endDate){

        $purchase = PurchaseSr::whereBetween('invoice_date', [$startDate, $endDate])->sum('total_amt');
        $purchaseReturn = PurchaseReturn::whereBetween('invoice_date', [$startDate, $endDate])->sum('total_amt');

        $purchase -= $purchaseReturn;
        return $purchase;
    }

    public function companyProfit($startDate,$endDate){

        // $salesAmount = $this->sales($startDate,$endDate);
        $salesAmount = $this->salesProfitCost($startDate,$endDate);
        $serviceAmount = $this->service($startDate,$endDate);
        $expense = $this->expense($startDate,$endDate);
        // $purchase = $this->purchase($startDate,$endDate);

        $profitAmount = $salesAmount + $serviceAmount;
        $lossAmount = $expense;
        $companyProfit = $profitAmount - $lossAmount;

        return $companyProfit;
    }

    public function billingProfit($startDate,$endDate){

        $billingAmount = $this->billingRevenue($startDate,$endDate);
        $purchase = $this->purchase($startDate,$endDate);

        $billing = $billingAmount - $purchase;

        $billingProfit = ($billing * 18) / 100;

        return $billingProfit;
    }

    public function expense($startDate,$endDate){

        //$purchase = $this->purchase($startDate,$endDate);
        $companyExpence = Expense::where('status',29)->whereBetween('in_date', [$startDate, $endDate])->sum('amount');
        $cancelBillAmount = BillingSr::where('status',6)->whereNull('d_paid_date')->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])->sum('total_amt');

        $expence = $companyExpence + $cancelBillAmount;

        return $expence;
    }

    public function salesProfit($startDate,$endDate){

        $salesAmount = $this->salesProfitCost($startDate,$endDate);
        // $purchase = $this->purchase($startDate,$endDate);

        $salesProfit = $salesAmount;

        return $salesProfit;

    }

    

    public function dailySales($startDate, $endDate)
{
    $startDate = $startDate ? Carbon::parse($startDate)->startOfDay() : null;
    $endDate = $endDate ? Carbon::parse($endDate)->endOfDay() : null;

    // Get the current week range (Monday to Sunday)
    $currentWeekStart = Carbon::now()->startOfWeek(); // Monday 00:00:00
    $currentWeekEnd = Carbon::now()->endOfWeek();     // Sunday 23:59:59

    // Validate if the given range is exactly one full week (Monday–Sunday)
    $isFullWeek = $startDate && $endDate &&
                  $startDate->copy()->startOfWeek()->eq($startDate) &&
                  $endDate->copy()->endOfWeek()->eq($endDate);

    // If not a full week, default to the current week
    if (!$isFullWeek) {
        $startDate = $currentWeekStart;
        $endDate = $currentWeekEnd;
    }


    $dailySales = [];

    // Loop through each day in the selected range
    for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
        $paidAmount = BillingSr::where('status', 3)
            ->whereDate('d_paid_date', $date)
            ->sum('total_amt');

        $partialAmount = BillingSr::where('status', 14)
            ->whereDate('d_paid_date', $date)
            ->sum('paid_amt');

        $canceledAmount = BillingSr::where('status', 6)
            ->whereDate('d_paid_date', $date)
            ->sum('total_amt');

        $salesAmount = $paidAmount + $partialAmount + $canceledAmount;
        $dailySales[] = $salesAmount;
    }

    return $dailySales;
}

    public function dailyService($startDate,$endDate){

        $startDate = $startDate ? Carbon::parse($startDate)->startOfDay() : null;
    $endDate = $endDate ? Carbon::parse($endDate)->endOfDay() : null;

    // Get the current week range (Monday to Sunday)
    $currentWeekStart = Carbon::now()->startOfWeek(); // Monday 00:00:00
    $currentWeekEnd = Carbon::now()->endOfWeek();     // Sunday 23:59:59

    // Validate if the given range is exactly one full week (Monday–Sunday)
    $isFullWeek = $startDate && $endDate &&
                  $startDate->copy()->startOfWeek()->eq($startDate) &&
                  $endDate->copy()->endOfWeek()->eq($endDate);

    // If not a full week, default to the current week
    if (!$isFullWeek) {
        $startDate = $currentWeekStart;
        $endDate = $currentWeekEnd;
    }


    $dailyService = [];

    // Loop through each day in the selected range
    for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
        $serviceAmount = JobListSr::whereIn('status',[8, 11, 19])->where('gst',0)
        ->whereDate('delivered_date', $date)
        ->sum('service_amount');
        $discount = JobListSr::whereIn('status',[8, 11, 19])->where('gst',0)
        ->whereDate('delivered_date', $date)
        ->sum('discount');

        $totalAmount = $serviceAmount - $discount;

        $dailyService[] = $totalAmount;
    }

    return $dailyService;

    }

    public function monthlyRevenue($startDate, $endDate)
{
    $startDate = $startDate ? Carbon::parse($startDate)->startOfMonth() : Carbon::now()->startOfMonth();
    $endDate = $endDate ? Carbon::parse($endDate)->endOfMonth() : Carbon::now()->endOfMonth();


    $weeklyRevenue = [];
    $totalDays = $startDate->daysInMonth; // Total days in the month
    $weekDays = ceil($totalDays / 4); // Divide the month into exactly 4 weeks

    $weekStart = $startDate->copy();

    for ($i = 0; $i < 4; $i++) {
        $weekEnd = $weekStart->copy()->addDays($weekDays - 1); // Ensure equal weeks

        // Make sure the last week doesn't exceed the month
        if ($weekEnd->gt($endDate)) {
            $weekEnd = $endDate;
        }

        $weekRevenue =  $this->sales($weekStart,$weekEnd);

        $weeklyRevenue[] = $weekRevenue;

        // Move to the next period
        $weekStart = $weekEnd->copy()->addDay();
    }

    return $weeklyRevenue;
}


    public function monthlyService($startDate,$endDate){

        $startDate = $startDate ? Carbon::parse($startDate)->startOfMonth() : Carbon::now()->startOfMonth();
    $endDate = $endDate ? Carbon::parse($endDate)->endOfMonth() : Carbon::now()->endOfMonth();


    $weeklyService = [];
    $totalDays = $startDate->daysInMonth; // Total days in the month
    $weekDays = ceil($totalDays / 4); // Divide the month into exactly 4 weeks

    $weekStart = $startDate->copy();

    for ($i = 0; $i < 4; $i++) {
        $weekEnd = $weekStart->copy()->addDays($weekDays - 1); // Ensure equal weeks

        // Make sure the last week doesn't exceed the month
        if ($weekEnd->gt($endDate)) {
            $weekEnd = $endDate;
        }

        
        $weekService = $this->service($weekStart,$weekEnd);
        $weeklyService[] = $weekService;

        // Move to the next period
        $weekStart = $weekEnd->copy()->addDay();
    }

    return $weeklyService;

    }

    public function yearlyRevenue($startDate, $endDate)
{
    $startDate = $startDate ? Carbon::parse($startDate)->startOfYear() : Carbon::now()->startOfYear();
    $endDate = $endDate ? Carbon::parse($endDate)->endOfYear() : Carbon::now()->endOfYear();

    $monthlyRevenue = [];

    for ($month = 1; $month <= 12; $month++) {
        $monthStart = Carbon::create($startDate->year, $month, 1)->startOfMonth();
        $monthEnd = Carbon::create($startDate->year, $month, 1)->endOfMonth();

        // Ensure we stay within the selected date range
        if ($monthEnd->gt($endDate)) {
            $monthEnd = $endDate;
        }
        
        $monthRevenue = $this->salesProfit($monthStart,$monthEnd);
        $monthlyRevenue[] = $monthRevenue;

    }

    return $monthlyRevenue;
}

    public function yearlyService($startDate,$endDate){
        $startDate = $startDate ? Carbon::parse($startDate)->startOfYear() : Carbon::now()->startOfYear();
        $endDate = $endDate ? Carbon::parse($endDate)->endOfYear() : Carbon::now()->endOfYear();

        $monthlyService = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthStart = Carbon::create($startDate->year, $month, 1)->startOfMonth();
            $monthEnd = Carbon::create($startDate->year, $month, 1)->endOfMonth();

            // Ensure we stay within the selected date range
            if ($monthEnd->gt($endDate)) {
                $monthEnd = $endDate;
            }

            
            $monthService = $this->service($monthStart,$monthEnd);
            $monthlyService[] = $monthService;

            
        }

        return $monthlyService;
    }

    public function yearlyExpense($startDate,$endDate){
        $startDate = $startDate ? Carbon::parse($startDate)->startOfYear() : Carbon::now()->startOfYear();
        $endDate = $endDate ? Carbon::parse($endDate)->endOfYear() : Carbon::now()->endOfYear();

        $monthlyExpense = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthStart = Carbon::create($startDate->year, $month, 1)->startOfMonth();
            $monthEnd = Carbon::create($startDate->year, $month, 1)->endOfMonth();

            // Ensure we stay within the selected date range
            if ($monthEnd->gt($endDate)) {
                $monthEnd = $endDate;
            }

            $monthExpense = $this->expense($monthStart,$monthEnd);

            $monthlyExpense[] = $monthExpense;

            
        }

        return $monthlyExpense;
    }

    public function yearlyProfit($startDate,$endDate){

        $startDate = $startDate ? Carbon::parse($startDate)->startOfYear() : Carbon::now()->startOfYear();
        $endDate = $endDate ? Carbon::parse($endDate)->endOfYear() : Carbon::now()->endOfYear();

        $monthlyProfit = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthStart = Carbon::create($startDate->year, $month, 1)->startOfMonth();
            $monthEnd = Carbon::create($startDate->year, $month, 1)->endOfMonth();

            // Ensure we stay within the selected date range
            if ($monthEnd->gt($endDate)) {
                $monthEnd = $endDate;
            }

            $salesAmount = $this->salesProfitCost($monthStart,$monthEnd);
            $serviceAmount = $this->service($monthStart,$monthEnd);
            $expense = $this->expense($monthStart,$monthEnd);
            // $purchase = $this->purchase($monthStart,$monthEnd);

            $profitAmount = $salesAmount + $serviceAmount;
            $lossAmount = $expense;
            $monthProfit = $profitAmount - $lossAmount;

            $monthlyProfit[] = $monthProfit;

            
        }

        return $monthlyProfit;

    }

    public function profit(Request $request)
{
    try {
        $startYear = $request->startYear;
        $endYear = $request->endYear;

        // Prepare an array to hold the profits for each year
        $profits = [];

        // Loop through each year in the range
        for ($year = $startYear; $year <= $endYear; $year++) {
            $startDate = "{$year}-01-01 00:00:00"; // First day of the year
            $endDate = "{$year}-12-31 23:59:59";   // Last day of the year

            // Fetch the profit for this year using the companyProfit method
            $profit = $this->companyProfit($startDate, $endDate);

            // Store the result in the profits array
            $profits[] = [
                'year' => $year,
                'profit' => $profit,
            ];
        }

        // Return the profit data as JSON
        return response()->json([
            'success' => true,
            'data' => $profits
        ], 200);

    } catch (\Exception $e) {
        // If there's an error, return an error response with status 400
        return response()->json([
            'success' => false, 
            'message' => 'Error: ' . $e->getMessage()
        ], 400);
    }
}

public function revenueCardData(Request $request){

    $type = $request->input('type');
    $startDate = $request->input('start_date');
    $endDate = $request->input('end_date');

    
    if($type == "salesAmount"){

        $cardData = $this->salesData($startDate,$endDate);

    }
    elseif($type == "serviceAmount"){
        $cardData = $this->serviceData($startDate,$endDate);
    }
    elseif($type == "onlineAmount"){
        $cardData = $this->onlineData($startDate,$endDate);
    }
    elseif($type == "cashAmount"){
        $cardData = $this->cashData($startDate,$endDate);
    }
    elseif($type == "companySales"){
        $cardData = $this->companyRevenueData($startDate,$endDate);
    }
    elseif($type == "bilingAmount"){
        $cardData = $this->billingRevenueData($startDate,$endDate);
    }
    elseif($type == "purchaseAmount"){
        $cardData = $this->purchaseData($startDate,$endDate);
    }
    elseif($type == "taxAmount"){
        $cardData = $this->taxData($startDate,$endDate);
    }
    elseif($type == "companyProfitAmount"){
        $cardData = $this->companyProfitData($startDate,$endDate);
    }
    elseif($type == "salesProfitAmount"){
        $cardData = $this->salesProfitCostData($startDate,$endDate);
    }
    elseif($type == "stockAmount"){
        $cardData = $this->inStockData($startDate,$endDate);
    }
    elseif($type == "expenseAmount"){
        $cardData = $this->expenseData($startDate,$endDate);
    }
    return response()->json($cardData);


}

public function salesData($startDate,$endDate){

        $salesData = BillingSr::with(['statusInfo','clientInfo:id,name,mobile_no'])->whereIn('status', [3,14,6])->whereBetween('d_paid_date', [$startDate, $endDate])->orderBy('d_paid_date', 'asc')->get();


        return $salesData;

    }

    public function serviceData($startDate,$endDate){

        $serviceData = JobListSr::with(['statusInfo','clientInfo:id,name,mobile_no'])->whereIn('status',[8, 11, 19])->where('gst',0)->whereBetween('delivered_date', [$startDate, $endDate])->get();

        return $serviceData;
    }

    public function onlineData($startDate,$endDate){

        $jobIDs = BillingSr::whereNot('job_id', 0)->pluck('job_id')->toArray();

    $salesData = BillingSr::whereNot('g_pay',0)->whereBetween('d_paid_date', [$startDate, $endDate])->get()->map(function ($item) {
        return [
            'refNo'   => $item->invoice_no,
            'client'  => optional($item->clientInfo)->name,
            'mobile'  => optional($item->clientInfo)->mobile_no,
            'amount'  => $item->g_pay,
            'date'    => $item->d_paid_date,
            'status'  => optional($item->statusInfo)->name ?? 'N/A',  // Optional: include status if needed
            'color'   => optional($item->statusInfo)->color ?? '#ccc', // Optional: include color if needed
            'type'    => 'Sales',
        ];
    });

    $serviceData = JobListSr::whereNot('g_pay',0)->whereNotIn('id', $jobIDs)
        ->whereBetween('delivered_date', [$startDate, $endDate])
        ->get()
        ->map(function ($item) {
            return [
                'refNo'   => $item->job_id,
                'client'  => optional($item->clientInfo)->name,
                'mobile'  => optional($item->clientInfo)->mobile_no,
                'amount'  => $item->g_pay,
                'date'    => $item->delivered_date,
                'status'  => optional($item->statusInfo)->name ?? 'N/A', // Optional: include status if needed
                'color'   => optional($item->statusInfo)->color ?? '#ccc', // Optional: include color if needed
                'type'    => 'Service',
            ];
        });

    $onlineData = $salesData->merge($serviceData)->sortByDesc('date')->values();

        return $onlineData;
    }

     public function cashData($startDate,$endDate){

        $jobID = BillingSr::whereNot('job_id',0)->pluck('job_id')->toArray();

        $salesData = BillingSr::whereNot('cash',0)->whereBetween('d_paid_date', [$startDate, $endDate])->get()->map(function ($item) {
        return [
            'refNo'   => $item->invoice_no,
            'client'  => optional($item->clientInfo)->name,
            'mobile'  => optional($item->clientInfo)->mobile_no,
            'amount'  => $item->cash,
            'date'    => $item->d_paid_date,
            'status'  => optional($item->statusInfo)->name ?? 'N/A',  // Optional: include status if needed
            'color'   => optional($item->statusInfo)->color ?? '#ccc', // Optional: include color if needed
            'type'    => 'Sales',
        ];
    });
        $serviceData = JobListSr::whereNotIn('id',$jobID)->whereNot('cash',0)->whereBetween('delivered_date', [$startDate, $endDate])->get()->map(function ($item) {
            return [
                'refNo'   => $item->job_id,
                'client'  => optional($item->clientInfo)->name,
                'mobile'  => optional($item->clientInfo)->mobile_no,
                'amount'  => $item->cash,
                'date'    => $item->delivered_date,
                'status'  => optional($item->statusInfo)->name ?? 'N/A', // Optional: include status if needed
                'color'   => optional($item->statusInfo)->color ?? '#ccc', // Optional: include color if needed
                'type'    => 'Service',
            ];
        });

        $cashData = $salesData->merge($serviceData)->sortByDesc('date')->values();

        return $cashData;
    }

    public function companyRevenueData($startDate,$endDate){

        $salesData = BillingSr::with(['statusInfo','clientInfo:id,name,mobile_no'])->whereNot('status', 6)
        ->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])
        ->get();

        $cancelData = BillingSr::with(['statusInfo','clientInfo:id,name,mobile_no'])->where('status', 6)
            ->whereNotNull('d_paid_date')
            ->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])
            ->get();

        $companySales = $salesData->merge($cancelData);

        return $companySales;
    }

    public function billingRevenueData($startDate,$endDate){

        $billingRevenue = BillingSr::with(['statusInfo','clientInfo:id,name,mobile_no'])->whereNot('status',6)->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])->get();

        return $billingRevenue;
    }

    public function purchaseData($startDate,$endDate){

        $purchaseData = PurchaseSr::with(['statusInfo','dealerInfo:id,name,mobile_no'])->whereBetween('invoice_date', [$startDate, $endDate])->get();

        return $purchaseData;
    }

    public function taxData($startDate, $endDate)
{
    $billingAmount = $this->billingRevenue($startDate, $endDate);  
    $purchase = $this->purchase($startDate, $endDate);              

    $billing = $billingAmount - $purchase;                          
    $billingProfit = ($billing * 18) / 100;     

    $taxData = [
        [
            'billing'  => round($billingAmount, 2),
            'purchase' => $purchase,
            'profit'   => $billing,
            'tax'      => round($billingProfit, 2),
        ]
    ];

    return $taxData;
}

public function companyProfitData($startDate,$endDate){

        // $salesAmount = $this->sales($startDate,$endDate);
        $salesAmount = $this->salesProfitCost($startDate,$endDate);
        $serviceAmount = $this->service($startDate,$endDate);
        $expense = $this->expense($startDate,$endDate);
        // $purchase = $this->purchase($startDate,$endDate);

        $profitAmount = $salesAmount + $serviceAmount;
        $lossAmount = $expense;
        $companyProfit = $profitAmount - $lossAmount;

        $companyProfitData = [
        [
            'sales'  => round($salesAmount, 2),
            'service' => $serviceAmount,
            'expense'   => $expense,
            'profit'      => round($companyProfit, 2),
        ]
    ];


        return $companyProfitData;
    }


public function salesProfitCostData($startDate, $endDate)
{
    $start = Carbon::parse($startDate);
    $end = Carbon::parse($endDate);

    $paidData = BillingSr::with(['statusInfo', 'clientInfo:id,name,mobile_no'])
        ->where('status', 3)
        ->whereBetween('d_paid_date', [$startDate, $endDate])
        ->get();

    $partialData = BillingSr::with(['statusInfo', 'clientInfo:id,name,mobile_no'])
        ->where('status', 14)
        ->whereBetween('d_paid_date', [$startDate, $endDate])
        ->get();

    $canceledData = BillingSr::with(['statusInfo', 'clientInfo:id,name,mobile_no'])
        ->where('status', 6)
        ->whereBetween('d_paid_date', [$startDate, $endDate])
        ->get();

    $salesProfitCostData = $paidData->merge($partialData)->merge($canceledData);

    return $salesProfitCostData;
}

public function inStockData($startDate,$endDate){

         $start = Carbon::parse($startDate)->startOfMonth();    
         $end = Carbon::parse($endDate)->endOfMonth();           
         $nextMonthStart = $end->copy()->addDay()->startOfDay(); 

        
        $inStock = StockSr::with(['statusInfo','productInfo','dealerInfo:id,name,mobile_no'])->where('status', 17)->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])->get();
        $soldStock = StockSr::with(['statusInfo','productInfo','dealerInfo:id,name,mobile_no'])->where('status', 18)->whereDate('sold_at', '>=', $nextMonthStart)->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])->get();

        $stock = $inStock->merge($soldStock);

        return $stock;

    }

public function expenseData($startDate,$endDate){

        //$purchase = $this->purchase($startDate,$endDate);
        $expence = Expense::with(['statusInfo','headerInfo'])->where('status',29)->whereBetween('in_date', [$startDate, $endDate])->sum('amount');


        return $expence;
    }


}
