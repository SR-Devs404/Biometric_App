<?php

namespace App\Http\Controllers\srInfo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobListSr;
use App\Models\StatusCategory;
use App\Models\CommonData;
use App\Models\Menu;
use App\Models\Role;
use App\Models\Status;
use App\Models\User;
use App\Models\Technology;
use App\Models\TechnologyRole;
use App\Models\Tenant;
use App\Models\Groupname;
use App\Models\BankDetails;
use App\Models\EstimateAkc;
use App\Models\EstimateServiceAkc;
use App\Models\InvoiceAkc;
use App\Models\InvoiceServiceAkc;
use App\Models\Productcategory;
use App\Models\Template;
use App\Models\SelectSr;
use App\Models\OrderSr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use NumberToWords\NumberToWords;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\App;
use App\Helpers\IndianNumberTransformer;
use App\Helpers\NumberFormatter;
use App\Models\BillingItemSr;
use App\Models\BillingSr;
use App\Models\EstimationItemSr;
use App\Models\EstimationSr;
use App\Models\Productmaster;
use App\Models\PurchaseItemSr;
use App\Models\PurchaseSr;
use App\Models\StockSr;
use App\Models\TicketManager;
use Illuminate\Support\Str;


class TicketController extends Controller
{
    public function ticketManagerList(Request $request){

        $menuID = $request->id;

        $client = $request->input('ticket_client', 0);  
        $employee = $request->input('ticket_employee', 0);  
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');  
        
        $totalTicketQuery = TicketManager::query();
        $completedQuery = TicketManager::query();
        $pendingQuery = TicketManager::query();
        $totalAmountQuery = TicketManager::query();

        $query = TicketManager::with(['assignedToInfo','assignedByInfo','createdByInfo','updatedByInfo','statusInfo','clientInfo','taskInfo' => function($query) {
            $query->with(['employeeInfo:id,name', 'statusInfo']);
        }
        ])->orderBy('id', 'desc');

        if ($client != 0) {
            $query->where('client_id', $client);
        }
    
        if ($employee != 0) {
            $query->where('assigned_to', $employee);
        }
    
        if ($statusId != 0) {
            $query->where('status', $statusId);
        }

        if (!empty($filterDateRange)) {
            // Split the date range into start and end date
            $dates = explode(' to ', $filterDateRange);
            if (count($dates) == 2) {
                $startDate = $dates[0];
                $endDate = $dates[1];
    
                // Filter the query based on the date range
                $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);

                $totalTicketQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
                $completedQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
                $pendingQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
                $totalAmountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            }
        }
        else{
            $today = now()->toDateString(); // Laravel helper for today's date (YYYY-MM-DD)
            $totalTicketQuery->whereDate('created_at', $today);
            $completedQuery->whereDate('created_at', $today);
            $pendingQuery->whereDate('created_at', $today);
        }

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('job_id', 'LIKE', "%{$search}%")  
                      ->orWhereHas('clientInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('clientInfo', function ($q) use ($search) {
                        $q->where('mobile_no', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('serviceTypeInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('brandInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('modelInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                    });
            });
        }

        $jobList = $query->paginate(10)->appends($request->query());

        $menuCategory = StatusCategory::where('menu_id', $menuID)->first();
        $nonMenuCategory = StatusCategory::where('id', 4)->first();

        // Extract IDs
        $statusCategoryIds = [$menuCategory->id, $nonMenuCategory->id];

        // Query Status
        $statusList = Status::whereIn('category', $statusCategoryIds)->get();


        $totalJob = $totalTicketQuery->count();
        $delivered = $completedQuery->where('status',8)->count();
        $pending = $pendingQuery->whereIn('status',[5,9])->count();
        $totalPending = $totalAmountQuery->whereIn('status',[5,9])->count();

        $clientList = User::where('type',1)->get();

        $statusCategory = StatusCategory::where('menu_id',27)->pluck('id')->toArray();

        $selectList = SelectSr::all();

        $dealers = User::whereIn('role_id',[5,6])->where('is_active',1)->get();

        $products = Productmaster::select('id','name')->get();


        return view('content.tickets.ticket-manager', compact('totalJob','delivered','pending','totalPending','jobList','statusList','clientList','selectList','dealers','products','brands','menuID'));


    }
}
