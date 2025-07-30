<?php

namespace App\Http\Controllers\biometric;

use App\Http\Controllers\Controller;
use App\Models\Punch;
use App\Models\Attendance;
use App\Models\BankDetails;
use App\Models\Department;
use App\Models\Leave;
use App\Models\Device;
use App\Models\Employee;
use App\Models\Group;
use App\Models\Role;
use App\Models\Settings;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class BioMetricWebController extends Controller
{
    public function punchList(Request $request)
{
    $menuID = $request->id;

    $device = $request->input('device_id', 0);
    $shift = $request->input('shift_id', 0);
    $group = $request->input('group_id', 0);
    $user = $request->input('user_id', 0);
    $statusId = $request->input('status_id', 2);
    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');

    // ✅ Ensure default values for start and end date to prevent "undefined variable"
    $startDate = Carbon::today()->toDateString();
    $endDate = Carbon::today()->toDateString();

    $deviceQuery = Device::query();
    $userQuery = Employee::query();
    $shiftQuery = Shift::query();
    $groupQuery = Group::query();
    $todayPunchQuery = Punch::query();

    $query = Punch::with(['deviceInfo', 'userInfo:id,name', 'shiftInfo'])->orderBy('id', 'desc');

    if ($device != 0) {
        $query->where('device_id', $device);
        $userQuery->where('device_id', $device);
        $todayPunchQuery->where('device_id', $device);
    }

    if ($shift != 0) {
        $query->where('shift_id', $shift);
        $userQuery->where('shift_id', $shift);
        $todayPunchQuery->where('shift_id', $shift);
    }

    if ($group != 0) {
        $userIDs = Employee::where('group_id', $group)->pluck('id')->toArray();
        $query->whereIn('user_id', $userIDs);
        $userQuery->whereIn('id', $userIDs);
        $todayPunchQuery->whereIn('user_id', $userIDs);
    }

    if ($user != 0) {
        $query->where('user_id', $user);
        $userQuery->where('id', $user);
        $todayPunchQuery->where('user_id', $user);
    }

    if ($statusId != 2) {
        $query->where('c1', $statusId);
        $todayPunchQuery->where('c1', $statusId);
    }

    if (!empty($filterDateRange)) {
        $dates = explode(' to ', $filterDateRange);
        if (count($dates) == 2) {
            $startDate = $dates[0];
            $endDate = $dates[1];

            $query->whereBetween(DB::raw('DATE(punch_date)'), [$startDate, $endDate]);
            $todayPunchQuery->whereBetween(DB::raw('DATE(punch_date)'), [$startDate, $endDate]);
        }
    } else {
        $todayPunchQuery->whereDate('punch_date', $startDate);
    }

    if (!empty($search)) {
        $query->where(function ($query) use ($search) {
            $query->where('c2', 'LIKE', "%{$search}%")
                ->orWhereHas('userInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('shiftInfo', function ($q) use ($search) {
                    $q->where('shift', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('deviceInfo', function ($q) use ($search) {
                    $q->where('device_ip', 'LIKE', "%{$search}%")
                        ->orWhere('branch', 'LIKE', "%{$search}%")
                        ->orWhere('location', 'LIKE', "%{$search}%");
                });
        });
    }

    $punchList = $query->paginate(10)->appends($request->query());

    $totalPunch = Punch::count();
    $todayPunch = $todayPunchQuery->count();

    $devices = $deviceQuery->where('status', 1)->get();
    $users = $userQuery->where('status', 1)->get();
    $shifts = $shiftQuery->where('status', 1)->get();
    $groups = $groupQuery->where('status', 1)->get();

    // ✅ Count IN/OUT users based on their last punch
    $inCount = 0;
    $outCount = 0;

    foreach ($users as $emp) {
        $lastPunch = Punch::where('user_id', $emp->id)
            ->when(!empty($filterDateRange), function ($q) use ($startDate, $endDate) {
                $q->whereBetween(DB::raw('DATE(punch_date)'), [$startDate, $endDate]);
            }, function ($q) use ($startDate) {
                $q->whereDate('punch_date', $startDate);
            })
            ->orderBy('punch_date', 'desc')
            ->first();

        if ($lastPunch) {
            if ($lastPunch->c1 == 1) {
                $inCount++;
            } elseif ($lastPunch->c1 == 0) {
                $outCount++;
            }
        }
    }

    return view('content.biometric.punch', compact(
        'punchList',
        'totalPunch',
        'todayPunch',
        'devices',
        'users',
        'shifts',
        'groups',
        'inCount',
        'outCount'
    ));
}

public function employeeList(Request $request){
$menuID = $request->id;

    $device = $request->input('device_id', 0);
    $shift = $request->input('shift_id', 0);
    $group = $request->input('group_id', 0);
    $role = $request->input('role_id', 0);
    $statusId = $request->input('status_id', 0);
    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');


    $deviceQuery = Device::query();
    $shiftQuery = Shift::query();
    $groupQuery = Group::query();
    $roleQuery = Role::query();
    $departmentQuery = Department::query();

    $totalCountQuery = Employee::query();
    $activeCountQuery = Employee::query();
    $inActiveCountQuery = Employee::query();
    $loginQuery = Employee::query();

    $query = Employee::with(['statusInfo','deviceInfo','shiftInfo','roleInfo','groupInfo','bankInfo','departmentInfo'])->orderBy('id', 'desc');

    if ($device != 0) {
        $query->where('device_id', $device);

        $totalCountQuery->where('device_id', $device);
        $activeCountQuery->where('device_id', $device);
        $inActiveCountQuery->where('device_id', $device);
        $loginQuery->where('device_id', $device);

    }

    if ($shift != 0) {
        $query->where('shift_id', $shift);

        $totalCountQuery->where('shift_id', $shift);
        $activeCountQuery->where('shift_id', $shift);
        $inActiveCountQuery->where('shift_id', $shift);
        $loginQuery->where('shift_id', $shift);

        
    }

    if($role != 0){
        $query->where('role_id', $role);

        $totalCountQuery->where('role_id', $role);
        $activeCountQuery->where('role_id', $role);
        $inActiveCountQuery->where('role_id', $role);
        $loginQuery->where('role_id', $role);

    }

    if ($group != 0) {
        $query->where('group_id', $group);

        $totalCountQuery->where('group_id', $group);
        $activeCountQuery->where('group_id', $group);
        $inActiveCountQuery->where('group_id', $group);
        $loginQuery->where('group_id', $group);

    }

    
    if ($statusId != 0) {
        $query->where('status', $statusId);
    }

    if (!empty($filterDateRange)) {
        $dates = explode(' to ', $filterDateRange);
        if (count($dates) == 2) {
            $startDate = $dates[0];
            $endDate = $dates[1];

            $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }
    } 

    if (!empty($search)) {
        $query->where(function ($query) use ($search) {
            $query->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('employee_code', 'LIKE', "%{$search}%")
                  ->orWhere('mobile_no', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                ->orWhereHas('statusInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('shiftInfo', function ($q) use ($search) {
                    $q->where('shift', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('groupInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('departmentInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('roleInfo', function ($q) use ($search) {
                    $q->where('role', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('deviceInfo', function ($q) use ($search) {
                    $q->where('device_ip', 'LIKE', "%{$search}%")
                        ->orWhere('device_id', 'LIKE', "%{$search}%")
                        ->orWhere('branch', 'LIKE', "%{$search}%")
                        ->orWhere('location', 'LIKE', "%{$search}%");
                });
        });
    }

    $userList = $query->paginate(10)->appends($request->query());


    $devices = $deviceQuery->where('status', 1)->get();
    $shifts = $shiftQuery->where('status', 1)->get();
    $groups = $groupQuery->where('status', 1)->get();
    $roles = $roleQuery->where('status', 1)->get();
    $departments = $departmentQuery->where('status', 1)->get();

    $statusList = $this->status($menuID,[1]);

    $totalCount = $totalCountQuery->count();
    $activeCount = $activeCountQuery->where('status', 1)->count();
    $inActiveCount = $inActiveCountQuery->where('status', 2)->count();
    $loginCount = $loginQuery->where('login', 1)->count();


    return view('content.biometric.employee', compact(
        'userList',
        'totalCount',
        'activeCount',
        'inActiveCount',
        'loginCount',
        'statusList',
        'devices',
        'shifts',
        'groups',
        'roles',
        'departments'
    ));
}

public function employeeStatusUpdate(Request $request){
try {
            DB::beginTransaction();
    
            $id = $request->user_id;
        
            $user = Employee::find($id);
         
        
            if ($user) {
             
                $user->status = $request->status;
                $user->save();
    
                DB::commit();
        
                return response()->json(['success' => true, 'message' => 'Status Updated Successfully!'], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Employee Not Found'], 404);
            }
    
         } catch (\Exception $e) {
        //     // Rollback the transaction on error
             if (DB::transactionLevel() > 0) {
                 DB::rollBack();
             }
    
             return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
         }     

}

public function employeeDetailsUpdate(Request $request)
{
    $request->validate([
        'id' => 'required|integer',
        'name' => 'required|string',
        'mobile' => 'required|string',
        'shift' => 'required|integer',
        'role' => 'required|integer',
        'group' => 'required|integer'
    ]);

    try {
        DB::beginTransaction();

        $id = $request->id;
        $employee = Employee::find($id);

        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Employee not found.'], 404);
        }

        $existMobile = Employee::where('mobile_no', $request->mobile)
            ->where('id', '!=', $id)
            ->exists();

        if ($existMobile) {
            return response()->json(['success' => false, 'message' => 'Mobile No already exists.'], 409);
        }

        if (!empty($request->email)) {
            $existEmail = Employee::where('email', $request->email)
                ->where('id', '!=', $id)
                ->exists();

            if ($existEmail) {
                return response()->json(['success' => false, 'message' => 'Email already exists.'], 409);
            }
        }

        if (!empty($request->emp_code)) {
            $existEmpCode = Employee::where('employee_code', $request->emp_code)
                ->where('id', '!=', $id)
                ->exists();

            if ($existEmpCode) {
                return response()->json(['success' => false, 'message' => 'Employee Code already exists.'], 409);
            }
        }

        // Update fields
        $employee->name = $request->name;
        $employee->mobile_no = $request->mobile;
        $employee->email = $request->email ?? '';
        $employee->employee_code = $request->emp_code ?? '';
        $employee->pan_no = $request->pan ?? '';
        $employee->address = $request->address ?? '';
        $employee->role_id = $request->role;
        $employee->shift_id = $request->shift;
        $employee->group_id = $request->group;
        $employee->department = $request->department ?? 0;
        $employee->save();

        $leaveExists = Leave::where('device_id', $employee->device_id)
            ->where('shift_id', $employee->shift_id)
            ->where('group_id', $employee->group_id)
            ->exists();

        if (!$leaveExists) {
            Leave::create([
                'device_id' => $employee->device_id,
                'shift_id' => $employee->shift_id,
                'group_id' => $employee->group_id,
            ]);
        }


        DB::commit();

        return response()->json(['success' => true, 'message' => 'Employee updated successfully!'], 200);

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
    }
}

public function employeePayUpdate(Request $request){
$request->validate([
        'id' => 'required|integer',
        'base_salary' => 'required|numeric',
        'pf' => 'required|numeric',
        'esi' => 'required|numeric',
        'pt' => 'required|numeric',
        'tds' => 'required|numeric',
        'lwp' => 'required|numeric',
        'ml' => 'required|numeric',
    ]);

    try {
        DB::beginTransaction();

        $id = $request->id;
        $employee = Employee::find($id);

        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Employee not found.'], 404);
        }

        
        // Update fields
        $employee->base_salary = $request->base_salary ?? 0;
        $employee->pf = $request->pf ?? 0;
        $employee->esi = $request->esi ?? 0;
        $employee->pt = $request->pt ?? 0;
        $employee->tds = $request->tds ?? 0;
        $employee->lwp = $request->lwp ?? 0;
        $employee->ml = $request->ml ?? 0;
        $employee->save();

        DB::commit();

        return response()->json(['success' => true, 'message' => 'Salary Info updated successfully!'], 200);

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
    }
}

public function employeeBankUpdate(Request $request){

        $request->validate([
            'name' => 'required|string',
            'ac_no' => 'required|string',
            'ifsc' => 'required|string',
            'branch' => 'nullable|string',
            'address' => 'nullable|string',
            'id' => 'required|integer',
            'bank_id' => 'required|integer'
        ]);

        try {
            DB::beginTransaction();
    
            $id = $request->id;
    
            $bankID = $request->bank_id;

    
            
            if($bankID == 0){
                if (!empty($request->name) && !empty($request->ac_no) && !empty($request->ifsc)) {
            
                    // Create bank details if all fields are filled
                    $bankDetails = BankDetails::create([
                        'user_id' => $id, // Assuming you link bank details to the client
                        'name' => $request->name,
                        'ac_no' => $request->ac_no,
                        'ifsc' => $request->ifsc,
                        'address' => $request->address,
                        'branch' => $request->branch,

                    ]);
                }
            }
            else{

                $bankDetails = BankDetails::find($bankID);
                if($bankDetails){

                       $bankDetails->user_id = $id; // Assuming you link bank details to the client
                       $bankDetails->name = $request->name;
                       $bankDetails->ac_no = $request->ac_no;
                       $bankDetails->ifsc = $request->ifsc;
                       $bankDetails->address = $request->address;
                       $bankDetails->branch = $request->branch;
                       $bankDetails->save();

                }
            }
            
                DB::commit();
                return response()->json(['success' => true, 'message' => 'Bank Info Update Successfully'], 200);
            
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
}

public function attendanceList(Request $request){
$menuID = $request->id;

    $device = $request->input('device_id', 0);
    $shift = $request->input('shift_id', 0);
    $group = $request->input('group_id', 0);
    $role = $request->input('role_id', 0);
    $department = $request->input('department_id', 0);
    $statusId = $request->input('status_id', 0);
    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');


    $deviceQuery = Device::query();
    $shiftQuery = Shift::query();
    $groupQuery = Group::query();
    $roleQuery = Role::query();
    $departmentQuery = Department::query();

    $totalCountQuery = Attendance::query();
    $activeCountQuery = Attendance::query();
    $inActiveCountQuery = Attendance::query();
    $loginQuery = Attendance::query();

    $query = Attendance::with(['statusInfo','deviceInfo','shiftInfo','roleInfo','groupInfo','departmentInfo'])->orderBy('id', 'desc');

    if ($device != 0) {
        $query->where('device_id', $device);

        
    }

    if ($shift != 0) {
        $query->where('shift_id', $shift);

        
        
    }

    if($role != 0){
        $query->where('role_id', $role);

        
    }

    if ($group != 0) {
        $query->where('group_id', $group);

        
    }

    
    if ($statusId != 0) {
        $query->where('status', $statusId);
    }

    if (!empty($filterDateRange)) {
        $dates = explode(' to ', $filterDateRange);
        if (count($dates) == 2) {
            $startDate = $dates[0];
            $endDate = $dates[1];

            $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }
    } 

    if (!empty($search)) {
        $query->where(function ($query) use ($search) {
            $query->where('note', 'LIKE', "%{$search}%")                  
                ->orWhereHas('userInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('employee_code', 'LIKE', "%{$search}%")
                  ->orWhere('mobile_no', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
                })  
                ->orWhereHas('statusInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('roleInfo', function ($q) use ($search) {
                    $q->where('role', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('shiftInfo', function ($q) use ($search) {
                    $q->where('shift', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('groupInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('departmentInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('deviceInfo', function ($q) use ($search) {
                    $q->where('device_ip', 'LIKE', "%{$search}%")
                        ->orWhere('device_id', 'LIKE', "%{$search}%")
                        ->orWhere('branch', 'LIKE', "%{$search}%")
                        ->orWhere('location', 'LIKE', "%{$search}%");
                });
        });
    }

    $userList = $query->paginate(10)->appends($request->query());


    $devices = $deviceQuery->where('status', 1)->get();
    $shifts = $shiftQuery->where('status', 1)->get();
    $groups = $groupQuery->where('status', 1)->get();
    $roles = $roleQuery->where('status', 1)->get();
    $departments = $departmentQuery->where('status', 1)->get();

    $statusList = $this->status($menuID,[0]);

    $totalCount = $totalCountQuery->count();
    $activeCount = $activeCountQuery->where('status', 1)->count();
    $inActiveCount = $inActiveCountQuery->where('status', 2)->count();
    $loginCount = $loginQuery->where('login', 1)->count();


    return view('content.biometric.employee', compact(
        'userList',
        'totalCount',
        'activeCount',
        'inActiveCount',
        'loginCount',
        'statusList',
        'devices',
        'shifts',
        'groups',
        'roles',
        'departments'
    ));
}

}
