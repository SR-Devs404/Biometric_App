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
use App\Models\TicketTask;
use Illuminate\Console\View\Components\Task;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Ticket;

class TicketController extends Controller
{
    public function ticketManagerList(Request $request){

        $menuID = $request->id;

        $user = Auth::user();
        if($user->type == 1){
            $client = $user->id;  
        }
        else{
            $client = 0;  
        }
        $ticketClient = $request->input('ticket_client', 0);    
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

        if ($ticketClient != 0) {
            $query->where('contact_no', $ticketClient);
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
                $completedQuery->whereBetween(DB::raw('DATE(ticket_date)'), [$startDate, $endDate]);
                $pendingQuery->whereBetween(DB::raw('DATE(ticket_date)'), [$startDate, $endDate]);
                $totalAmountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            }
        }
        else{
            $today = now()->toDateString(); // Laravel helper for today's date (YYYY-MM-DD)
            $completedQuery->whereDate('ticket_date', $today);
            $pendingQuery->whereDate('ticket_date', $today);
        }

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('id', 'LIKE', "%{$search}%")
                      ->orWhere('contact_no', 'LIKE', "%{$search}%") 
                      ->orWhere('client_name', 'LIKE', "%{$search}%")
                      ->orWhere('address', 'LIKE', "%{$search}%") 
                      ->orWhereHas('clientInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('clientInfo', function ($q) use ($search) {
                        $q->where('mobile_no', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('assignedToInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                    })
                    
                      ->orWhereHas('assignedByInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                      })
                      
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                    });
            });
        }

        $ticketManagerList = $query->paginate(10)->appends($request->query());

        $menuCategory = StatusCategory::where('menu_id', $menuID)->first();

        $nonMenuCategory = StatusCategory::whereIn('id', [15,10,7])->pluck('id')->toArray();

        // Ensure menu category ID exists before merging
        $statusCategoryIds = array_merge($menuCategory ? [$menuCategory->id] : [], $nonMenuCategory ? $nonMenuCategory : []);

        // Query Status
        $statusList = Status::whereIn('category', $statusCategoryIds)->get();


        $totalTicket = $totalTicketQuery->count();
        $completed = $completedQuery->where('status',8)->count();
        $pending = $pendingQuery->whereIn('status',[5,9])->count();
        $totalAmount = $totalAmountQuery->sum('total_amount');

        if($user->type == 1){
            $clientID = $user->id;
            $dataList = TicketManager::select('id','client_name','contact_no')->where('client_id',$user->id)->distinct('contact_no')->get();
        }
        else{
            $dataList = TicketManager::select('id','client_name','contact_no')->distinct('contact_no')->get();
            $clientID = 0;
        }
        $clientList = User::where('type',1)->get();
        $employeeList = User::where('type',2)->get();


        return view('content.tickets.ticket-manager', compact('totalTicket','completed','pending','totalAmount','ticketManagerList','statusList','clientList','employeeList','menuID','clientID','dataList'));


    }

    public function ticketCreation(Request $request){

        $request->validate([
            'client' => 'required|string',
            'client_id' => 'required|integer',
            'mobile' => 'required|string',
            'service_date' => 'required|date',
            'complaint' => 'required|string',
            'address' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

        $user = Auth::user();

        $clientID = $request->client_id;

        $settings = $this->settings;

        if($clientID == 0){

            $existingClient = User::where('mobile_no', $request->mobile)->first();
            
                if ($existingClient) {
                    
                    $clientId = $existingClient->id;
                }
                else{
                    $client = User::create([
                        'name' => $request->client,
                        'mobile_no' => $request->mobile,
                        'address' => $request->address,
                        'billing_name' => $request->client,
                        'billing_mobile' => $request->mobile,
                        'billing_address' => $request->address,
                        'created_by' => $user->id,
                        'password' => Hash::make("Welcome@123"),
                        'role_id' => 4,
                        'status' => 1,
                        'type' => 1,
                    ]);
                    $clientId = $client->id;
        
                }

            
        }

        $ticket = TicketManager::create([
            'client_id' => $clientId,
            'client_name' => $request->client,
            'contact_no' => $request->mobile,
            'address' => $request->address,
            'complaint' => $request->complaint,
            'ticket_date' => $request->service_date,
            'status' => 5,
            'created_by' => $user->id,
        ]);


        // if($settings->live == 1){
            
        //     $whatsAppResponse = $this->whatsAppMessage($id,$templateName,0);

        //     if ($whatsAppResponse['status'] === 'error') {
        //         throw new \Exception($whatsAppResponse['message']);
        //     }
        // }
        

        DB::commit();
        return response()->json(['success' => true, 'message' => 'Ticket Raised successfully!'], 200);

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }

    }

    public function ticketUpdation(Request $request){

        $request->validate([
            'id' => 'required|integer',
            'service_date' => 'required|date',
            'address' => 'required|string',
        ]);
        try {
            DB::beginTransaction();

            $user = Auth::user();

        $id = $request->id;
        $serviceDate = $request->service_date;
        $address = $request->address;

        $ticket = TicketManager::find($id);

        if($ticket){
            $ticket->ticket_date = $serviceDate;
            $ticket->address = $address;
            $ticket->updated_by = $user->id;
            $ticket->save();

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Ticket Updated successfully!'], 200);


        }
        else{
            return response()->json(['success' => false, 'message' => 'Ticket Not Found!'], 400);

        }   

        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }

    }

    public function ticketAssign(Request $request){
        $request->validate([
            'ticket_id' => 'required|integer',
            'assign' => 'required|integer',
            'status' => 'required|integer',
        ]);

        try {
            DB::beginTransaction();

        $user = Auth::user();

        $id = $request->ticket_id;
        $assign = $request->assign;
        $status = $request->status;

        $ticket = TicketManager::find($id);

        if($ticket){
            $ticket->assigned_to = $assign;
            $ticket->status = $status;
            $ticket->assigned_by = $user->id;
            $ticket->updated_by = $user->id;
            $ticket->save();

            if($status == 30){

                $task = TicketTask::where('ticket_id', $ticket->id)->where('status',5)->latest('id')->first();

                if($task){
                    $task->status = $status;
                    $task->emp_id = $assign;
                    $task->updated_by = $user->id;
                    $task->save();

                }
                else{
                    TicketTask::create([
                        'ticket_id' => $ticket->id,
                        'client_id' => $ticket->client_id,
                        'emp_id' => $assign,
                        'assigned_by' => $user->id,
                        'status' => $status,
                        'created_by' => $user->id,
                    ]);
                }
                 
            }
            else{
                $oldTask = TicketTask::where('ticket_id', $ticket->id)->latest('id')->first();

                $oldTask->status = $status;
                $oldTask->updated_by = $user->id;
                $oldTask->save();

                $newTask = TicketTask::create([
                    'ticket_id' => $ticket->id,
                    'client_id' => $ticket->client_id,
                    'emp_id' => $assign,
                    'assigned_by' => $user->id,
                    'status' => 30,
                    'created_by' => $user->id,
                ]);
            }
            
    
            DB::commit();
            if($status == 30){
                return response()->json(['success' => true, 'message' => 'Ticket Assigned successfully!'], 200);

            }
            else{
                return response()->json(['success' => true, 'message' => 'Ticket Re-Assigned successfully!'], 200);

            }
    
        }
        else{
            return response()->json(['success' => false, 'message' => 'Something went wrong!'], 400);

        }

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
    }

    public function ticketCancel(Request $request){
        $request->validate([
            'ticket_id' => 'required|integer',
            'reason' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

        $user = Auth::user();

        $id = $request->ticket_id;
        $reason = $request->reason;

        $ticket = TicketManager::find($id);

        if($ticket){
            $ticket->status = 6;
            $ticket->updated_by = $user->id;
            $ticket->reason = $reason;
            $ticket->save();

            $task = TicketTask::where('ticket_id',$ticket->id)->first();

            if($task){
                $task->status = 6;
                $task->updated_by = $user->id;
                $task->save();
            }
            
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Ticket Canceled successfully!'], 200);
    
        }
        else{
            return response()->json(['success' => false, 'message' => 'Something went wrong!'], 400);

        }

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
    }

    public function ticketTaskList(Request $request){

        $menuID = $request->id;

        $user = Auth::user();

        $assigned = 0;

        if($user->id != 1){
            $assigned = $user->id;
        }
        
        
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');  
        
        $totalTicketQuery = TicketTask::query();
        $completedQuery = TicketTask::query();
        $pendingQuery = TicketTask::query();
        $totalAmountQuery = TicketTask::query();

        $query = TicketTask::with(['assignedByInfo','createdByInfo','updatedByInfo','statusInfo','clientInfo','employeeInfo','ticketInfo'])->orderBy('id', 'desc');


        if($assigned != 0){
            $query->where('emp_id',$assigned);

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
            }
        }
        

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('id', 'LIKE', "%{$search}%")
                      ->orWhere('contact_no', 'LIKE', "%{$search}%") 
                      ->orWhere('client_name', 'LIKE', "%{$search}%")
                      ->orWhere('address', 'LIKE', "%{$search}%") 
                      ->orWhereHas('clientInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('clientInfo', function ($q) use ($search) {
                        $q->where('mobile_no', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('employeeInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                    })
                    
                      ->orWhereHas('assignedByInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                      })
                      
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                    });
            });
        }

        $ticketTaskList = $query->paginate(10)->appends($request->query());

        $menuCategory = StatusCategory::where('menu_id', $menuID)->first();

        $nonMenuCategory = StatusCategory::whereIn('id', [15,10])->pluck('id')->toArray();

        // Ensure menu category ID exists before merging
        $statusCategoryIds = array_merge($menuCategory ? [$menuCategory->id] : [], $nonMenuCategory ? $nonMenuCategory : []);

        // Query Status
        $statusList = Status::whereIn('category', $statusCategoryIds)->get();


        $totalTicket = $totalTicketQuery->count();
        $completed = $completedQuery->where('status',8)->count();
        $pending = $pendingQuery->whereIn('status',[5,9])->count();
        $totalAmount = 0;

        $clientList = User::where('type',1)->get();
        $employeeList = User::where('type',2)->get();


        $clientID = 0;
        $dataList = [];
        return view('content.tickets.ticket-taskList', compact('totalTicket','completed','pending','totalAmount','ticketTaskList','statusList','clientList','employeeList','menuID','clientID','dataList'));


    }


    public function otp($id, $clientID, $type)
{
    try {
        DB::beginTransaction();

        $task = TicketTask::find($id);
        $user = Auth::user();

        if ($task) {
            $otp = random_int(10000, 99999);
            $task->updated_by = $user->id;
            if ($type == 1) {
                if (is_null($task->start_verification)) {
                    $task->start_verification = $otp;
                    $task->save();
                }
            } else {
                if (is_null($task->end_verification)) {
                    $task->end_verification = $otp;
                    $task->save();
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'OTP is ready!',
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Task not found.'
            ], 400);
        }

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 400);
    }
}

public function otpVerify(Request $request)
{
    $request->validate([
        'task_id' => 'required|integer',
        'client_id' => 'required|integer',
        'type' => 'required|integer',
        'otp' => 'required|array|size:5',
        'otp.*' => 'required|digits:1',
    ]);

    // Combine the array into a single 5-digit string
    $user = Auth::user();
    $enteredOtp = implode('', $request->otp);

    $task = TicketTask::find($request->task_id);

    if (!$task) {
        return response()->json([
            'success' => false,
            'message' => 'Task not found.'
        ], 404);
    }

    $isValid = false;

    if ($request->type == 1) {
        $isValid = $task->start_verification == $enteredOtp;
        if($isValid){
            $task->start = Carbon::now();
            $task->status = 9; 
            
            $ticketManager = TicketManager::find($task->ticket_id);
            $ticketManager->status = 9;
            $ticketManager->updated_by = $user->id;
            $ticketManager->save();
        }
    } elseif ($request->type == 2) {
        $isValid = $task->end_verification == $enteredOtp;
        if($isValid){
            $end = Carbon::now();
            $start = $task->start;
            $task->end = $end;
            $totalSeconds = $end->diffInSeconds($start);

            $hours = floor($totalSeconds / 3600);
            $minutes = floor(($totalSeconds % 3600) / 60);
            $seconds = $totalSeconds % 60;

            $task->total_time = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
            $task->status = 31;

            $ticketManager = TicketManager::find($task->ticket_id);
            $ticketManager->status = 31;
            $ticketManager->total_hours = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
            $ticketManager->updated_by = $user->id;
            $ticketManager->save();


        }
    }
    $task->updated_by = $user->id;
    $task->save();

    if ($isValid) {
        return response()->json([
            'success' => true,
            'message' => 'OTP verified successfully.'
        ]);
    } else {
        return response()->json([
            'success' => false,
            'message' => 'Invalid OTP. Please try again.'
        ], 400);
    }
}

public function taskAmount(Request $request){
    $request->validate([
        'task_id' => 'required|integer',
        'service_amount' => "required|numeric",
        'product_amount' => "required|numeric"
    ]);
try{
    // Combine the array into a single 5-digit string
    $user = Auth::user();

    $task = TicketTask::find($request->task_id);

    if ($task) {
        $otp = random_int(10000, 99999);
        $task->updated_by = $user->id;
        if (is_null($task->end_verification)) {
            $task->end_verification = $otp;
            $task->save();
        }
        $ticket = TicketManager::find($task->ticket_id);   
        
        if($ticket){
            $serviceAmount = $request->service_amount;
            $prductAmount = $request->product_amount;
            $totalAmount = $serviceAmount + $prductAmount;
            $ticket->total_amount = $totalAmount;
            $ticket->service_amount = $serviceAmount;
            $ticket->product_amount = $prductAmount;
            $ticket->reason = $request->note;
            $ticket->updated_by = $user->id;
            $ticket->save();
        }
        

        DB::commit();

        return response()->json([
            'success' => true,
            'id' => $task->id,
            'client_id' => $task->client_id,
            'message' => 'Task Updated Successfully',
        ], 200);
    } else {
        return response()->json([
            'success' => false,
            'message' => 'Task not found.'
        ], 400);
    }

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 400);
    }

   
}

public function ticketSatausUpdate(Request $request){
    $request->validate([
        'task_id' => 'required|integer',
        'service_amount' => "required|numeric",
        'product_amount' => "required|numeric"
    ]);        
}
}
