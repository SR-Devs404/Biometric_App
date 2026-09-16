<?php

namespace App\Http\Controllers\biometric;

use App\Http\Controllers\Controller;
use App\Mail\SendLoginCredentials;
use App\Models\Punch;
use App\Models\Attendance;
use App\Models\BankDetails;
use App\Models\Department;
use App\Models\Leave;
use App\Models\Device;
use App\Models\Employee;
use App\Models\Group;
use App\Models\LeaveDays;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use App\Models\Role;
use App\Models\Settings;
use App\Models\Shift;
use App\Models\Status;
use App\Models\User; 
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Carbon\CarbonInterval;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Helpers\Notify;
use App\Services\HikvisionService;





class BioMetricWebController extends Controller
{
  public function punchList(Request $request)
{
    $menuID = $request->id;
    $authUser = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | FILTERS
    |--------------------------------------------------------------------------
    */

    $device = $request->input('device_id', 0);
    $shift = $request->input('shift_id', 0);
    $group = $request->input('group_id', 0);
    $user = $request->input('user_id', 0);
    $statusId = $request->input('status_id', 2);
    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');


    /*
    |--------------------------------------------------------------------------
    | DATE RANGE
    |--------------------------------------------------------------------------
    */

    $startDate = Carbon::today()->toDateString();
    $endDate = $startDate;

    if (!empty($filterDateRange)) {

        $dates = explode(' to ', $filterDateRange);

        if (count($dates) == 2) {

            $startDate = Carbon::parse($dates[0])->toDateString();
            $endDate = Carbon::parse($dates[1])->toDateString();
        }
    }


    /*
    |--------------------------------------------------------------------------
    | MAIN PUNCH QUERY
    |--------------------------------------------------------------------------
    */

    $query = Punch::with([
        'deviceInfo',
        'userInfo:id,name,employee_code,device_id',
        'shiftInfo',
        'groupInfo'
    ])
    ->orderByDesc('id');


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE QUERY
    |--------------------------------------------------------------------------
    */

    $userQuery = Employee::query();


    /*
    |--------------------------------------------------------------------------
    | DROPDOWN QUERIES
    |--------------------------------------------------------------------------
    */

    $deviceQuery = Device::query();
    $shiftQuery = Shift::query();
    $groupQuery = Group::query();


    /*
    |--------------------------------------------------------------------------
    | ROLE ACCESS
    |--------------------------------------------------------------------------
    |
    | 1 = Admin
    | 2 = Manager
    | 3 = HR
    | 4 = Employee
    |
    |--------------------------------------------------------------------------
    */

    if ($authUser->role_id == 1) {

        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        | Admin can see all branches.
        |--------------------------------------------------------------------------
        */

    } elseif ($authUser->role_id == 4) {

        /*
        |--------------------------------------------------------------------------
        | EMPLOYEE
        |--------------------------------------------------------------------------
        | Employee can see only own punches.
        |--------------------------------------------------------------------------
        */

        $employeeId = $authUser->emp_id;

        $query->where('user_id', $employeeId);

        $userQuery->where('id', $employeeId);


    } else {

        /*
        |--------------------------------------------------------------------------
        | MANAGER / HR
        |--------------------------------------------------------------------------
        | Employee table does NOT contain branch.
        |
        | Branch is stored in devices table.
        |
        | Employee:
        |     device_id
        |
        | Device:
        |     id
        |     branch
        |--------------------------------------------------------------------------
        */

        $branch = $authUser->branch;


        /*
        |--------------------------------------------------------------------------
        | PUNCH BRANCH ACCESS
        |--------------------------------------------------------------------------
        */

        $query->whereHas('deviceInfo', function ($q) use ($branch) {

            $q->where('branch', $branch);

        });


        /*
        |--------------------------------------------------------------------------
        | EMPLOYEE DROPDOWN
        |--------------------------------------------------------------------------
        */

        $userQuery->whereHas('deviceInfo', function ($q) use ($branch) {

            $q->where('branch', $branch);

        });


        /*
        |--------------------------------------------------------------------------
        | DEVICE DROPDOWN
        |--------------------------------------------------------------------------
        */

        $deviceQuery->where('branch', $branch);
    }


    /*
    |--------------------------------------------------------------------------
    | DEVICE FILTER
    |--------------------------------------------------------------------------
    */

    if ($device != 0) {

        $query->where('device_id', $device);

        $userQuery->where('device_id', $device);
    }


    /*
    |--------------------------------------------------------------------------
    | SHIFT FILTER
    |--------------------------------------------------------------------------
    */

    if ($shift != 0) {

        $query->where('shift_id', $shift);

        $userQuery->where('shift_id', $shift);
    }


    /*
    |--------------------------------------------------------------------------
    | GROUP FILTER
    |--------------------------------------------------------------------------
    */

    if ($group != 0) {

        $query->where('group_id', $group);

        $userQuery->where('group_id', $group);
    }


    /*
    |--------------------------------------------------------------------------
    | USER FILTER
    |--------------------------------------------------------------------------
    */

    if ($user != 0) {

        if ($authUser->role_id == 4) {

            /*
            |--------------------------------------------------------------------------
            | Employee cannot select another employee.
            |--------------------------------------------------------------------------
            */

            $query->where(
                'user_id',
                $authUser->emp_id
            );

        } else {

            $query->where(
                'user_id',
                $user
            );

            $userQuery->where(
                'id',
                $user
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | IN / OUT FILTER
    |--------------------------------------------------------------------------
    |
    | c1:
    | 1 = IN
    | 0 = OUT
    | 2 = ALL
    |
    |--------------------------------------------------------------------------
    */

    if ($statusId != 2) {

        $query->where(
            'c1',
            $statusId
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DATE FILTER
    |--------------------------------------------------------------------------
    */

    $query->whereBetween(
        DB::raw('DATE(punch_date)'),
        [
            $startDate,
            $endDate
        ]
    );


    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    if (!empty($search)) {

        $query->where(function ($q) use ($search) {

            /*
            |--------------------------------------------------------------------------
            | Punch fields
            |--------------------------------------------------------------------------
            */

            $q->where(
                'c2',
                'LIKE',
                "%{$search}%"
            )

            ->orWhere(
                'employee_code',
                'LIKE',
                "%{$search}%"
            )


            /*
            |--------------------------------------------------------------------------
            | Employee
            |--------------------------------------------------------------------------
            */

            ->orWhereHas('userInfo', function ($q) use ($search) {

                $q->where(
                    'name',
                    'LIKE',
                    "%{$search}%"
                )

                ->orWhere(
                    'employee_code',
                    'LIKE',
                    "%{$search}%"
                )

                ->orWhere(
                    'mobile_no',
                    'LIKE',
                    "%{$search}%"
                )

                ->orWhere(
                    'email',
                    'LIKE',
                    "%{$search}%"
                );
            })


            /*
            |--------------------------------------------------------------------------
            | Shift
            |--------------------------------------------------------------------------
            */

            ->orWhereHas('shiftInfo', function ($q) use ($search) {

                $q->where(
                    'shift',
                    'LIKE',
                    "%{$search}%"
                );
            })


            /*
            |--------------------------------------------------------------------------
            | Group
            |--------------------------------------------------------------------------
            */

            ->orWhereHas('groupInfo', function ($q) use ($search) {

                $q->where(
                    'name',
                    'LIKE',
                    "%{$search}%"
                );
            })


            /*
            |--------------------------------------------------------------------------
            | Device
            |--------------------------------------------------------------------------
            */

            ->orWhereHas('deviceInfo', function ($q) use ($search) {

                $q->where(
                    'device_ip',
                    'LIKE',
                    "%{$search}%"
                )

                ->orWhere(
                    'device_id',
                    'LIKE',
                    "%{$search}%"
                )

                ->orWhere(
                    'branch',
                    'LIKE',
                    "%{$search}%"
                )

                ->orWhere(
                    'location',
                    'LIKE',
                    "%{$search}%"
                );
            });
        });
    }


    /*
    |--------------------------------------------------------------------------
    | PAGINATION
    |--------------------------------------------------------------------------
    */

    $punchList = $query
        ->paginate(10)
        ->appends($request->query());


    /*
    |--------------------------------------------------------------------------
    | TOTAL PUNCH COUNT
    |--------------------------------------------------------------------------
    |
    | This is total punches for the allowed employees/branch.
    |--------------------------------------------------------------------------
    */

    $totalPunchQuery = Punch::query();


    if ($authUser->role_id == 4) {

        /*
        |--------------------------------------------------------------------------
        | Employee
        |--------------------------------------------------------------------------
        */

        $totalPunchQuery->where(
            'user_id',
            $authUser->emp_id
        );

    } elseif ($authUser->role_id != 1) {

        /*
        |--------------------------------------------------------------------------
        | Manager / HR
        |--------------------------------------------------------------------------
        | Branch comes from Device.
        |--------------------------------------------------------------------------
        */

        $totalPunchQuery->whereHas(
            'deviceInfo',
            function ($q) use ($authUser) {

                $q->where(
                    'branch',
                    $authUser->branch
                );
            }
        );
    }


    $totalPunch = $totalPunchQuery->count();


    /*
    |--------------------------------------------------------------------------
    | FILTERED PUNCH COUNT
    |--------------------------------------------------------------------------
    |
    | This represents punches for the selected date/filter.
    |--------------------------------------------------------------------------
    */

    $todayPunch = $query->count();


    /*
    |--------------------------------------------------------------------------
    | DROPDOWNS
    |--------------------------------------------------------------------------
    */

    $devices = $deviceQuery->get();


    /*
    |--------------------------------------------------------------------------
    | Employee Dropdown
    |--------------------------------------------------------------------------
    */

    $users = $userQuery
        ->where('status', 1)
        ->orderBy('name')
        ->get();


    /*
    |--------------------------------------------------------------------------
    | Shift Dropdown
    |--------------------------------------------------------------------------
    */

    $shifts = $shiftQuery
        ->where('status', 1)
        ->get();


    /*
    |--------------------------------------------------------------------------
    | Group Dropdown
    |--------------------------------------------------------------------------
    */

    $groups = $groupQuery
        ->where('status', 1)
        ->get();


    /*
    |--------------------------------------------------------------------------
    | LATEST PUNCH PER EMPLOYEE
    |--------------------------------------------------------------------------
    |
    | Used for IN / OUT summary.
    |
    |--------------------------------------------------------------------------
    */

    $latestPunchesQuery = Punch::with('deviceInfo')
        ->whereBetween(
            DB::raw('DATE(punch_date)'),
            [
                $startDate,
                $endDate
            ]
        );


    /*
    |--------------------------------------------------------------------------
    | ROLE RESTRICTION
    |--------------------------------------------------------------------------
    */

    if ($authUser->role_id == 4) {

        /*
        |--------------------------------------------------------------------------
        | Employee
        |--------------------------------------------------------------------------
        */

        $latestPunchesQuery->where(
            'user_id',
            $authUser->emp_id
        );

    } elseif ($authUser->role_id != 1) {

        /*
        |--------------------------------------------------------------------------
        | Manager / HR
        |--------------------------------------------------------------------------
        */

        $latestPunchesQuery->whereHas(
            'deviceInfo',
            function ($q) use ($authUser) {

                $q->where(
                    'branch',
                    $authUser->branch
                );
            }
        );
    }


    /*
    |--------------------------------------------------------------------------
    | APPLY SAME FILTERS
    |--------------------------------------------------------------------------
    */

    if ($device != 0) {

        $latestPunchesQuery->where(
            'device_id',
            $device
        );
    }


    if ($shift != 0) {

        $latestPunchesQuery->where(
            'shift_id',
            $shift
        );
    }


    if ($group != 0) {

        $latestPunchesQuery->where(
            'group_id',
            $group
        );
    }


    if ($user != 0) {

        if ($authUser->role_id == 4) {

            $latestPunchesQuery->where(
                'user_id',
                $authUser->emp_id
            );

        } else {

            $latestPunchesQuery->where(
                'user_id',
                $user
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | GET LATEST PUNCH FOR EACH EMPLOYEE
    |--------------------------------------------------------------------------
    */

    $latestPunches = $latestPunchesQuery
        ->orderBy('user_id')
        ->orderByDesc('punch_date')
        ->get()
        ->unique('user_id')
        ->values();


    /*
    |--------------------------------------------------------------------------
    | IN / OUT COUNT
    |--------------------------------------------------------------------------
    */

    $inCount = $latestPunches
        ->where('c1', 1)
        ->count();


    $outCount = $latestPunches
        ->where('c1', 0)
        ->count();


    /*
    |--------------------------------------------------------------------------
    | VIEW
    |--------------------------------------------------------------------------
    */

    return view(
        'content.biometric.punch',
        compact(
            'menuID',
            'punchList',
            'totalPunch',
            'todayPunch',
            'devices',
            'users',
            'shifts',
            'groups',
            'inCount',
            'outCount'
        )
    );
}
public function employeeList(Request $request)
{
    $menuID = $request->id;

    $user = auth()->user();

    $device = $request->input('device_id', 0);
    $department = $request->input('department_id', 0);
    $shift = $request->input('shift_id', 0);
    $group = $request->input('group_id', 0);
    $role = $request->input('role_id', 0);
    $statusId = $request->input('status_id', 0);
    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');


    /*
    |--------------------------------------------------------------------------
    | Dropdown Queries
    |--------------------------------------------------------------------------
    */

    $deviceQuery = Device::query();
    $shiftQuery = Shift::query();
    $groupQuery = Group::query();
    $roleQuery = Role::query();
    $departmentQuery = Department::query();


    /*
    |--------------------------------------------------------------------------
    | Count Queries
    |--------------------------------------------------------------------------
    */

    $totalCountQuery = Employee::query();
    $activeCountQuery = Employee::query();
    $inActiveCountQuery = Employee::query();
    $loginQuery = Employee::query();


    /*
    |--------------------------------------------------------------------------
    | Main Employee Query
    |--------------------------------------------------------------------------
    */

    $query = Employee::with([
        'statusInfo',
        'deviceInfo',
        'shiftInfo',
        'roleInfo',
        'groupInfo',
        'bankInfo',
        'departmentInfo'
    ])->orderBy('id', 'desc');


    /*
    |--------------------------------------------------------------------------
    | ACCESS CONTROL
    |--------------------------------------------------------------------------
    |
    | Role 1 = Admin
    | Role 2 = Manager
    | Role 3 = HR
    | Role 4 = Employee
    |
    */

    if ($user->role_id == 1) {

        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        | Admin can see all employees from all branches.
        |--------------------------------------------------------------------------
        */

    } elseif ($user->role_id == 4) {

        /*
        |--------------------------------------------------------------------------
        | EMPLOYEE
        |--------------------------------------------------------------------------
        | Employee can see only his/her own employee record.
        |
        | users.emp_id = employees.id
        |--------------------------------------------------------------------------
        */

        $query->where('id', $user->emp_id);

        $totalCountQuery->where('id', $user->emp_id);
        $activeCountQuery->where('id', $user->emp_id);
        $inActiveCountQuery->where('id', $user->emp_id);
        $loginQuery->where('id', $user->emp_id);


    } else {

        /*
        |--------------------------------------------------------------------------
        | MANAGER / HR
        |--------------------------------------------------------------------------
        |
        | employees table does NOT contain branch.
        |
        | Employee:
        |     device_id
        |
        | Device:
        |     branch
        |
        | Therefore branch filtering is done through deviceInfo.
        |--------------------------------------------------------------------------
        */

        $branch = $user->branch;


        /*
        |--------------------------------------------------------------------------
        | Main Employee Query - Branch Security
        |--------------------------------------------------------------------------
        */

        $query->whereHas('deviceInfo', function ($q) use ($branch) {

            $q->where('branch', $branch);

        });


        /*
        |--------------------------------------------------------------------------
        | Total Count - Branch Security
        |--------------------------------------------------------------------------
        */

        $totalCountQuery->whereHas('deviceInfo', function ($q) use ($branch) {

            $q->where('branch', $branch);

        });


        /*
        |--------------------------------------------------------------------------
        | Active Count - Branch Security
        |--------------------------------------------------------------------------
        */

        $activeCountQuery->whereHas('deviceInfo', function ($q) use ($branch) {

            $q->where('branch', $branch);

        });


        /*
        |--------------------------------------------------------------------------
        | Inactive Count - Branch Security
        |--------------------------------------------------------------------------
        */

        $inActiveCountQuery->whereHas('deviceInfo', function ($q) use ($branch) {

            $q->where('branch', $branch);

        });


        /*
        |--------------------------------------------------------------------------
        | Login Count - Branch Security
        |--------------------------------------------------------------------------
        */

        $loginQuery->whereHas('deviceInfo', function ($q) use ($branch) {

            $q->where('branch', $branch);

        });


        /*
        |--------------------------------------------------------------------------
        | Device Dropdown - Own Branch Only
        |--------------------------------------------------------------------------
        */

        $deviceQuery->where('branch', $branch);
    }


    /*
    |--------------------------------------------------------------------------
    | DEVICE FILTER
    |--------------------------------------------------------------------------
    */

    if ($device != 0) {

        $query->where('device_id', $device);

        $totalCountQuery->where('device_id', $device);
        $activeCountQuery->where('device_id', $device);
        $inActiveCountQuery->where('device_id', $device);
        $loginQuery->where('device_id', $device);
    }


    /*
    |--------------------------------------------------------------------------
    | SHIFT FILTER
    |--------------------------------------------------------------------------
    */

    if ($shift != 0) {

        $query->where('shift_id', $shift);

        $totalCountQuery->where('shift_id', $shift);
        $activeCountQuery->where('shift_id', $shift);
        $inActiveCountQuery->where('shift_id', $shift);
        $loginQuery->where('shift_id', $shift);
    }


    /*
    |--------------------------------------------------------------------------
    | ROLE FILTER
    |--------------------------------------------------------------------------
    */

    if ($role != 0) {

        $query->where('role_id', $role);

        $totalCountQuery->where('role_id', $role);
        $activeCountQuery->where('role_id', $role);
        $inActiveCountQuery->where('role_id', $role);
        $loginQuery->where('role_id', $role);
    }


    /*
    |--------------------------------------------------------------------------
    | GROUP FILTER
    |--------------------------------------------------------------------------
    */

    if ($group != 0) {

        $query->where('group_id', $group);

        $totalCountQuery->where('group_id', $group);
        $activeCountQuery->where('group_id', $group);
        $inActiveCountQuery->where('group_id', $group);
        $loginQuery->where('group_id', $group);
    }

     /*
    |--------------------------------------------------------------------------
    | GROUP FILTER
    |--------------------------------------------------------------------------
    */

    if ($department != 0) {

        $query->where('department', $group);

        $totalCountQuery->where('department', $department);
        $activeCountQuery->where('department', $department);
        $inActiveCountQuery->where('department', $department);
        $loginQuery->where('department', $department);
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS FILTER
    |--------------------------------------------------------------------------
    */

    if ($statusId != 0) {

        $query->where('status', $statusId);
    }


    /*
    |--------------------------------------------------------------------------
    | DATE FILTER
    |--------------------------------------------------------------------------
    */

    if (!empty($filterDateRange)) {

        $dates = explode(' to ', $filterDateRange);

        if (count($dates) == 2) {

            $startDate = Carbon::parse($dates[0])->startOfDay();
            $endDate = Carbon::parse($dates[1])->endOfDay();

            $query->whereBetween('created_at', [
                $startDate,
                $endDate
            ]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    if (!empty($search)) {

        $query->where(function ($query) use ($search) {

            $query->where('name', 'LIKE', "%{$search}%")

                ->orWhere('employee_code', 'LIKE', "%{$search}%")

                ->orWhere('mobile_no', 'LIKE', "%{$search}%")

                ->orWhere('email', 'LIKE', "%{$search}%")

                ->orWhereHas('statusInfo', function ($q) use ($search) {

                    $q->where(
                        'name',
                        'LIKE',
                        "%{$search}%"
                    );

                })

                ->orWhereHas('shiftInfo', function ($q) use ($search) {

                    $q->where(
                        'shift',
                        'LIKE',
                        "%{$search}%"
                    );

                })

                ->orWhereHas('groupInfo', function ($q) use ($search) {

                    $q->where(
                        'name',
                        'LIKE',
                        "%{$search}%"
                    );

                })

                ->orWhereHas('departmentInfo', function ($q) use ($search) {

                    $q->where(
                        'name',
                        'LIKE',
                        "%{$search}%"
                    );

                })

                ->orWhereHas('roleInfo', function ($q) use ($search) {

                    $q->where(
                        'role',
                        'LIKE',
                        "%{$search}%"
                    );

                })

                ->orWhereHas('deviceInfo', function ($q) use ($search) {

                    $q->where('device_ip', 'LIKE', "%{$search}%")

                        ->orWhere(
                            'device_id',
                            'LIKE',
                            "%{$search}%"
                        )

                        ->orWhere(
                            'branch',
                            'LIKE',
                            "%{$search}%"
                        )

                        ->orWhere(
                            'location',
                            'LIKE',
                            "%{$search}%"
                        );

                });
        });
    }


    /*
    |--------------------------------------------------------------------------
    | PAGINATION
    |--------------------------------------------------------------------------
    */

    $userList = $query
        ->paginate(10)
        ->appends($request->query());


    /*
    |--------------------------------------------------------------------------
    | DROPDOWNS
    |--------------------------------------------------------------------------
    */

    $devices = $deviceQuery->get();

    $shifts = $shiftQuery
        ->where('status', 1)
        ->get();

    $groups = $groupQuery
        ->where('status', 1)
        ->get();

    $roles = $roleQuery
        ->where('status', 1)
        ->get();

    $departments = $departmentQuery
        ->where('status', 1)
        ->get();


    /*
    |--------------------------------------------------------------------------
    | STATUS LIST
    |--------------------------------------------------------------------------
    */

    $statusList = $this->status($menuID, [1]);


    /*
    |--------------------------------------------------------------------------
    | COUNTS
    |--------------------------------------------------------------------------
    */

    $totalCount = $totalCountQuery
        ->count();

    $activeCount = $activeCountQuery
        ->where('status', 1)
        ->count();

    $inActiveCount = $inActiveCountQuery
        ->where('status', 2)
        ->count();

    $loginCount = $loginQuery
        ->where('login', 1)
        ->count();


    /*
    |--------------------------------------------------------------------------
    | RETURN VIEW
    |--------------------------------------------------------------------------
    */

    return view(
        'content.biometric.employee',
        compact(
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
        )
    );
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

public function employeeOtUpdate(Request $request){
$request->validate([
        'id' => 'required|integer',
        'ot' => 'required|numeric',
        'ot_rate' => 'required|numeric',
        'ed' => 'required|numeric',
        'ed_rate' => 'required|numeric',
    ]);

    try {
        DB::beginTransaction();

        $id = $request->id;
        $employee = Employee::find($id);

        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Employee not found.'], 404);
        }

        
        // Update fields
        $employee->ot = $request->ot ?? 0;
        $employee->ot_rate = $request->ot_rate ?? 0;
        $employee->ed = $request->ed ?? 0;
        $employee->ed_rate = $request->ed_rate ?? 0;
        $employee->save();

        DB::commit();

        return response()->json(['success' => true, 'message' => 'Over Time updated successfully!'], 200);

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
    }
}

public function employeeLoginUpdate(Request $request){
$request->validate([
        'id' => 'required|integer',
        'login' => 'required|numeric',
    ]);

    try {
        DB::beginTransaction();

        $id = $request->id;
        $employee = Employee::find($id);
        $plainPassword = null;
         $device = Device::find($employee->device_id);
        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Employee not found.'], 404);
        }

        if(empty($employee->email)){
            return response()->json(['success' => false, 'message' => 'Please update the email for the Employee.'], 404);
        }

        $isUser = 0;
        $appUrl = env('APP_URL');

        if($request->login == 1){
            $user = User::where('emp_id', $id)->first();
            if($user){
                $user->status = 1;
                $user->save();
                $isUser = 1;
            }
            else{

                $isUser = 0;
                $roleData = Role::find($employee->role_id);
                $profileImagePath = $this->generateProfileImage($employee->name);

                $UserCount = User::where('type',1)->withTrashed()->count();

                $userID = "U-". $UserCount + 1;

                $plainPassword = Str::random(12);

                 User::create([
                    'name' => $employee->name,
                    'user_id' => $userID,
                    'menu'=> $roleData->menu,
                    'sub_menu'=> $roleData->sub_menu,
                    'option'=> $roleData->option,
                    'status'=> 1,
                    'password' => Hash::make($plainPassword),
                    'role_id' => $employee->role_id,
                    'created_by'=> Auth::user()->id,
                    'type' => $roleData->type,
                    'email' => $employee->email,
                    'mobile_no' => $employee->mobile_no,
                    'profile_image' => $profileImagePath,
                    'address' => $employee->address,
                    'emp_id' => $employee->id,
                    'branch' =>$device->branch,
                ]);
        
    


            }
        }
        else{
            $user = User::where('emp_id', $id)->first();
            if($user){
                $user->status = 2;
                $user->updated_by = Auth::user()->id;
                $user->save();
            }
        }
        // Update fields
        $employee->login = $request->login;
        $employee->save();

        DB::commit();

        if($request->login == 1 && $isUser != 1){
                    Mail::to($employee->email)->send(new SendLoginCredentials($employee->name, $employee->email, $plainPassword, $appUrl));
        }



        return response()->json(['success' => true, 'message' => 'Updated successfully!'], 200);

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
    }
}

public function generateProfileImage($name)
{
    // Set the image size
    $width = 120;
    $height = 120;

    // Generate initials from first and last name
    $initials = strtoupper(substr($name, 0, 2));
    // Create a blank image
    $image = imagecreatetruecolor($width, $height);
    if ($image === false) {
        Log::error('Failed to create image resource.');
        return null; // Handle error
    }

    // Generate a random background color
    $backgroundColor = $this->generateRandomColorGD();
    imagefill($image, 0, 0, $backgroundColor);

    // Set the text color (white)
    $textColor = imagecolorallocate($image, 255, 255, 255);

    // Set the path to the local font file
    $fontPath = public_path('assets/static/SpaceGrotesk-Bold.ttf'); // Update this path

    // Set the font size
    $fontSize = 30; // Adjust this size for larger text

    // Calculate the bounding box for the text
    $boundingBox = imagettfbbox($fontSize, 0, $fontPath, $initials);
    $textWidth = $boundingBox[2] - $boundingBox[0]; // Width of the text
    $textHeight = $boundingBox[1] - $boundingBox[7]; // Height of the text

    // Calculate the position of the text (centered)
    $x = ($width - $textWidth) / 2;
    $y = ($height - $textHeight) / 2 + $textHeight; // Adjust y position to account for baseline

    // Add initials text to the image using the TrueType font
    imagettftext($image, $fontSize, 0, $x, $y, $textColor, $fontPath, $initials);

    // Generate a unique file name
    $profileImageName = uniqid() . '.png';

    // Define the path to save the image in the public directory
    $profileImagePath = 'profile_images/' . $profileImageName;

    // Ensure directory exists
    if (!File::exists(public_path('profile_images'))) {
        File::makeDirectory(public_path('profile_images'), 0755, true);
    }

    // Save the image directly to a file in the public directory
    if (!imagepng($image, public_path($profileImagePath))) {
        Log::error('Failed to create PNG image.');
        return null; // Return null or handle error appropriately
    }

    Log::info('Profile image saved at: ' . $profileImagePath);

    // Free memory
    imagedestroy($image);

    // Return the path of the saved image for later use
    return $profileImageName;
}

// Random color generator for GD
public function generateRandomColorGD()
{
    // Generate random RGB values
    return imagecolorallocate(imagecreatetruecolor(1, 1), rand(0, 255), rand(0, 255), rand(0, 255));
}
public function attendanceList(Request $request)
{
    $menuID = $request->id;

    $user = auth()->user();

    $device = $request->input('device_id', 0);
    $shift = $request->input('shift_id', 0);
    $group = $request->input('group_id', 0);
    $role = $request->input('role_id', 0);
    $userID = $request->input('user_id', 0);
    $department = $request->input('department', 0);
    $statusId = $request->input('status_id', 0);
    $page = $request->input('pageNo', 10);
    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');


    /*
    |--------------------------------------------------------------------------
    | Dropdown Queries
    |--------------------------------------------------------------------------
    */

    $deviceQuery = Device::query();
    $shiftQuery = Shift::query();
    $groupQuery = Group::query();
    $roleQuery = Role::query();
    $departmentQuery = Department::query();


    /*
    |--------------------------------------------------------------------------
    | Count Queries
    |--------------------------------------------------------------------------
    */

    $totalEmpQuery = Employee::query();

    $presentQuery = Attendance::query();
    $absentQuery = Attendance::query();
    $mlCountQuery = Attendance::query();
    $lwpQuery = Attendance::query();
    $speacilQuery = Attendance::query();
    $missedPunchQuery = Attendance::query();
    $overTimeQuery = Attendance::query();

    $daysInMonth = 0;

    $leaveDayQuery = LeaveDays::query();


    /*
    |--------------------------------------------------------------------------
    | Main Attendance Query
    |--------------------------------------------------------------------------
    */

    $query = Attendance::with([
        'statusInfo',
        'deviceInfo',
        'shiftInfo',
        'roleInfo',
        'groupInfo',
        'departmentInfo',
        'userInfo',
        'updatedByInfo:id,name'
    ])->orderBy('id', 'desc');


   /*
|--------------------------------------------------------------------------
| ACCESS CONTROL
|--------------------------------------------------------------------------
|
| Role 1 = Admin
| Role 2 = Manager
| Role 3 = HR
| Role 4 = Employee
|
*/

if ($user->role_id == 1) {

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    | Admin can see all branches.
    |--------------------------------------------------------------------------
    */

} elseif ($user->role_id == 4) {

    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE
    |--------------------------------------------------------------------------
    | Employee can see only his own attendance.
    |--------------------------------------------------------------------------
    */

    $employeeId = $user->emp_id;

    $query->where('user_id', $employeeId);

    $totalEmpQuery->where('id', $employeeId);

    $presentQuery->where('user_id', $employeeId);
    $absentQuery->where('user_id', $employeeId);
    $mlCountQuery->where('user_id', $employeeId);
    $lwpQuery->where('user_id', $employeeId);
    $speacilQuery->where('user_id', $employeeId);
    $missedPunchQuery->where('user_id', $employeeId);
    $overTimeQuery->where('user_id', $employeeId);

} else {

    /*
    |--------------------------------------------------------------------------
    | MANAGER / HR
    |--------------------------------------------------------------------------
    | Employee table does NOT contain branch.
    |
    | Employee -> device_id
    | Device   -> branch
    |
    | Therefore branch filtering is done through Device.
    |--------------------------------------------------------------------------
    */

    $branch = $user->branch;

    // Employees belonging to logged-in user's branch
    $branchEmployeeIds = Employee::whereHas('deviceInfo', function ($q) use ($branch) {
        $q->where('branch', $branch);
    })->select('id');


    /*
    |--------------------------------------------------------------------------
    | Attendance
    |--------------------------------------------------------------------------
    */

    $query->whereIn('user_id', $branchEmployeeIds);

    $presentQuery->whereIn('user_id', $branchEmployeeIds);
    $absentQuery->whereIn('user_id', $branchEmployeeIds);
    $mlCountQuery->whereIn('user_id', $branchEmployeeIds);
    $lwpQuery->whereIn('user_id', $branchEmployeeIds);
    $speacilQuery->whereIn('user_id', $branchEmployeeIds);
    $missedPunchQuery->whereIn('user_id', $branchEmployeeIds);
    $overTimeQuery->whereIn('user_id', $branchEmployeeIds);


    /*
    |--------------------------------------------------------------------------
    | Employee Count
    |--------------------------------------------------------------------------
    */

    $totalEmpQuery->whereHas('deviceInfo', function ($q) use ($branch) {
        $q->where('branch', $branch);
    });


    /*
    |--------------------------------------------------------------------------
    | Device Dropdown
    |--------------------------------------------------------------------------
    */

    $deviceQuery->where('branch', $branch);
}

    /*
    |--------------------------------------------------------------------------
    | DEVICE FILTER
    |--------------------------------------------------------------------------
    */

    if ($device != 0) {

        $query->where('device_id', $device);

        $totalEmpQuery->where('device_id', $device);

        $presentQuery->where('device_id', $device);
        $absentQuery->where('device_id', $device);
        $mlCountQuery->where('device_id', $device);
        $lwpQuery->where('device_id', $device);
        $speacilQuery->where('device_id', $device);
        $missedPunchQuery->where('device_id', $device);
        $overTimeQuery->where('device_id', $device);
    }


    /*
    |--------------------------------------------------------------------------
    | SHIFT FILTER
    |--------------------------------------------------------------------------
    */

    if ($shift != 0) {

        $query->where('shift_id', $shift);

        $totalEmpQuery->where('shift_id', $shift);

        $presentQuery->where('shift_id', $shift);
        $absentQuery->where('shift_id', $shift);
        $mlCountQuery->where('shift_id', $shift);
        $lwpQuery->where('shift_id', $shift);
        $speacilQuery->where('shift_id', $shift);
        $missedPunchQuery->where('shift_id', $shift);
        $overTimeQuery->where('shift_id', $shift);
    }


    /*
    |--------------------------------------------------------------------------
    | ROLE FILTER
    |--------------------------------------------------------------------------
    */

    if ($role != 0) {

        $query->where('role_id', $role);

        $totalEmpQuery->where('role_id', $role);

        $presentQuery->where('role_id', $role);
        $absentQuery->where('role_id', $role);
        $mlCountQuery->where('role_id', $role);
        $lwpQuery->where('role_id', $role);
        $speacilQuery->where('role_id', $role);
        $missedPunchQuery->where('role_id', $role);
        $overTimeQuery->where('role_id', $role);
    }


    /*
    |--------------------------------------------------------------------------
    | GROUP FILTER
    |--------------------------------------------------------------------------
    */

    if ($group != 0) {

        $query->where('group_id', $group);

        $totalEmpQuery->where('group_id', $group);

        $presentQuery->where('group_id', $group);
        $absentQuery->where('group_id', $group);
        $mlCountQuery->where('group_id', $group);
        $lwpQuery->where('group_id', $group);
        $speacilQuery->where('group_id', $group);
        $missedPunchQuery->where('group_id', $group);
        $overTimeQuery->where('group_id', $group);
    }


    /*
    |--------------------------------------------------------------------------
    | USER FILTER
    |--------------------------------------------------------------------------
    */

    if ($userID != 0) {

        $query->where('user_id', $userID);

        $presentQuery->where('user_id', $userID);
        $absentQuery->where('user_id', $userID);
        $mlCountQuery->where('user_id', $userID);
        $lwpQuery->where('user_id', $userID);
        $speacilQuery->where('user_id', $userID);
        $missedPunchQuery->where('user_id', $userID);
        $overTimeQuery->where('user_id', $userID);
    }


    /*
    |--------------------------------------------------------------------------
    | DEPARTMENT FILTER
    |--------------------------------------------------------------------------
    */

    if ($department != 0) {

        $query->where('department', $department);

        $totalEmpQuery->where('department', $department);

        $presentQuery->where('department', $department);
        $absentQuery->where('department', $department);
        $mlCountQuery->where('department', $department);
        $lwpQuery->where('department', $department);
        $speacilQuery->where('department', $department);
        $missedPunchQuery->where('department', $department);
        $overTimeQuery->where('department', $department);
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS FILTER
    |--------------------------------------------------------------------------
    */

    if ($statusId != 0) {

        $query->where('status', $statusId);
    }


    /*
    |--------------------------------------------------------------------------
    | DATE RANGE FILTER
    |--------------------------------------------------------------------------
    */

    if (!empty($filterDateRange)) {

        $months = [];
        $years = [];

        $dates = explode(' to ', $filterDateRange);

        if (count($dates) == 2) {

            $startDate = $dates[0];
            $endDate = $dates[1];

            $startDate1 = Carbon::parse($startDate)->startOfMonth();
            $endDate1 = Carbon::parse($endDate)->startOfMonth();

            $startDate2 = Carbon::parse($startDate);
            $endDate2 = Carbon::parse($endDate);


            while ($startDate1 <= $endDate1) {

                $month = (int) $startDate1->format('n');
                $year = (int) $startDate1->format('Y');

                if (!in_array($month, $months)) {
                    $months[] = $month;
                }

                if (!in_array($year, $years)) {
                    $years[] = $year;
                }

                $startDate1->addMonth();
            }


            $query->whereBetween(
                'att_date',
                [$startDate, $endDate]
            );

            $presentQuery->whereBetween(
                'att_date',
                [$startDate, $endDate]
            );

            $absentQuery->whereBetween(
                'att_date',
                [$startDate, $endDate]
            );

            $mlCountQuery->whereBetween(
                'att_date',
                [$startDate, $endDate]
            );

            $lwpQuery->whereBetween(
                'att_date',
                [$startDate, $endDate]
            );

            $speacilQuery->whereBetween(
                'att_date',
                [$startDate, $endDate]
            );

            $missedPunchQuery->whereBetween(
                'att_date',
                [$startDate, $endDate]
            );

            $overTimeQuery->whereBetween(
                'att_date',
                [$startDate, $endDate]
            );


            $daysInMonth =
                $startDate2->diffInDays($endDate2) + 1;


            $leaveCount = $leaveDayQuery
                ->whereIn('month', $months)
                ->whereIn('year', $years);
        }
    } else {

        /*
        |--------------------------------------------------------------------------
        | TODAY
        |--------------------------------------------------------------------------
        */

        $today = now()->toDateString();

        $presentQuery->whereDate('att_date', $today);
        $absentQuery->whereDate('att_date', $today);
        $mlCountQuery->whereDate('att_date', $today);
        $lwpQuery->whereDate('att_date', $today);
        $speacilQuery->whereDate('att_date', $today);
        $missedPunchQuery->whereDate('att_date', $today);
        $overTimeQuery->whereDate('att_date', $today);


        $daysInMonth = Carbon::now()->daysInMonth;

        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        $leaveDayQuery
            ->where('month', $currentMonth)
            ->where('year', $currentYear);
    }


    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    if (!empty($search)) {

        $query->where(function ($query) use ($search) {

            $query->where(
                'note',
                'LIKE',
                "%{$search}%"
            )

            ->orWhereHas('userInfo', function ($q) use ($search) {

                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere(
                        'employee_code',
                        'LIKE',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'mobile_no',
                        'LIKE',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'email',
                        'LIKE',
                        "%{$search}%"
                    );
            })

            ->orWhereHas('statusInfo', function ($q) use ($search) {

                $q->where(
                    'name',
                    'LIKE',
                    "%{$search}%"
                );
            })

            ->orWhereHas('roleInfo', function ($q) use ($search) {

                $q->where(
                    'role',
                    'LIKE',
                    "%{$search}%"
                );
            })

            ->orWhereHas('shiftInfo', function ($q) use ($search) {

                $q->where(
                    'shift',
                    'LIKE',
                    "%{$search}%"
                );
            })

            ->orWhereHas('groupInfo', function ($q) use ($search) {

                $q->where(
                    'name',
                    'LIKE',
                    "%{$search}%"
                );
            })

            ->orWhereHas('departmentInfo', function ($q) use ($search) {

                $q->where(
                    'name',
                    'LIKE',
                    "%{$search}%"
                );
            })

            ->orWhereHas('deviceInfo', function ($q) use ($search) {

                $q->where(
                    'device_ip',
                    'LIKE',
                    "%{$search}%"
                )
                ->orWhere(
                    'device_id',
                    'LIKE',
                    "%{$search}%"
                )
                ->orWhere(
                    'branch',
                    'LIKE',
                    "%{$search}%"
                )
                ->orWhere(
                    'location',
                    'LIKE',
                    "%{$search}%"
                );
            });
        });
    }


    /*
    |--------------------------------------------------------------------------
    | PAGINATION
    |--------------------------------------------------------------------------
    */

    $attendanceList = $query
        ->paginate($page)
        ->appends($request->query());


    /*
    |--------------------------------------------------------------------------
    | DROPDOWNS
    |--------------------------------------------------------------------------
    */

    $devices = $deviceQuery->get();

    $shifts = $shiftQuery
        ->where('status', 1)
        ->get();

    $groups = $groupQuery
        ->where('status', 1)
        ->get();

    $roles = $roleQuery
        ->where('status', 1)
        ->get();

    $departments = $departmentQuery
        ->where('status', 1)
        ->get();


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEES
    |--------------------------------------------------------------------------
    */

    $users = $totalEmpQuery
        ->where('status', 1)
        ->get();


    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    $statusList = $this->status($menuID, [0]);


    /*
    |--------------------------------------------------------------------------
    | COUNTS
    |--------------------------------------------------------------------------
    */

    $totalEmp = $totalEmpQuery
        ->where('status', 1)
        ->count();

    $present = $presentQuery
        ->whereIn('status', [4, 5])
        ->count();

    $absent = $absentQuery
        ->where('status', 3)
        ->count();

    $mlCount = $mlCountQuery
        ->where('status', 6)
        ->count();

    $lwp = $lwpQuery
        ->where('status', 7)
        ->count();

    $speacil = $speacilQuery
        ->where('status', 8)
        ->count();

    $missedPunch = $missedPunchQuery
        ->sum('missed_punch');

    $overTime = $overTimeQuery
        ->where('status', 13)
        ->count();


    $leaveDay = $leaveDayQuery->count();

    $workDay = $daysInMonth - $leaveDay;


    /*
    |--------------------------------------------------------------------------
    | RETURN VIEW
    |--------------------------------------------------------------------------
    */

    return view(
        'content.biometric.attendance',
        compact(
            'menuID',
            'attendanceList',
            'totalEmp',
            'present',
            'absent',
            'mlCount',
            'lwp',
            'speacil',
            'leaveDay',
            'workDay',
            'statusList',
            'devices',
            'shifts',
            'groups',
            'roles',
            'departments',
            'users',
            'missedPunch',
            'overTime'
        )
    );
}
public function attendanceStatusUpdate(Request $request){
try {
            DB::beginTransaction();
    
            $id = $request->id;
        
            $attendance = Attendance::find($id);

            $shift = Shift::find($attendance->shift_id);
         
            $status = $request->status;
        
            if ($attendance) {

                if($status == 6 || $status == 7 || $status == 8){
                $attendance->work_time = $shift->work_hours;    
                }
                elseif($status ==   12){
                $attendance->extra_day = 1;    
                }
                elseif($status == 5){
                 $attendance->day = 1;   
                }
             
                $attendance->status = $request->status;
                $attendance->updated_by = Auth::user()->id;
                $attendance->save();
    
                DB::commit();
        
                return response()->json(['success' => true, 'message' => 'Status Updated Successfully!'], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Request Not Found'], 404);
            }
    
         } catch (\Exception $e) {
        //     // Rollback the transaction on error
             if (DB::transactionLevel() > 0) {
                 DB::rollBack();
             }
    
             return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
         }     

}

public function attendanceUpdate(Request $request){
    $request->validate([
        'work_time' => 'required',
        'id' => 'required|integer',      
    ]);
  
    try {
        // Start the transaction
        DB::beginTransaction();

        $user = Auth::user();

        $id = $request->id;

        $attendance = Attendance::find($request->id);

        if($attendance){
            $attendance->work_time = $request->work_time;
            $attendance->break_time = $request->break_time;
            $attendance->over_time = $request->over_time;
            $attendance->out_side_work = $request->out_side_work;
            $attendance->updated_by = $user->id;
            $attendance->save();
        }

        
        DB::commit();

        return response()->json(['success' => true, 'message' => 'Attendance updated successfully!'], 200);

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }

}

public function attendanceNoteUpdate(Request $request){
    $request->validate([
        'id' => 'required|integer',      
    ]);
  
    try {
        // Start the transaction
        DB::beginTransaction();

        $user = Auth::user();

        $id = $request->id;

        $attendance = Attendance::find($id);

        if($attendance){
            $attendance->note = $request->note;
            $attendance->updated_by = $user->id;
            $attendance->save();
        }

        
        DB::commit();

        return response()->json(['success' => true, 'message' => 'Note updated successfully!'], 200);

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }

}

public function leaveRequestListAdmin(Request $request)
{
    $menuID = $request->id;

    $authUser = Auth::user();

    /*
    |--------------------------------------------------------------------------
    | FILTERS
    |--------------------------------------------------------------------------
    */

    $userId = $request->input('user_id', 0);
    $roleId = $request->input('role_id', 0);
    $departmentId = $request->input('department', 0);
    $groupId = $request->input('group_id', 0);
    $shiftId = $request->input('shift_id', 0);
    $statusId = $request->input('status_id', 0);

    $filterDateRange = $request->input('filter_date_range');
    $search = trim($request->input('search', ''));


    /*
    |--------------------------------------------------------------------------
    | ROLE
    |--------------------------------------------------------------------------
    |
    | 1 = Admin
    | 2 = Manager
    | 3 = HR
    | 4 = Employee
    |
    */

    $isAdmin = ($authUser->role_id == 1);
    $isBranchUser = in_array($authUser->role_id, [2, 3]);


    /*
    |--------------------------------------------------------------------------
    | DATE RANGE
    |--------------------------------------------------------------------------
    */

    $startDate = null;
    $endDate = null;

    if (!empty($filterDateRange)) {

        $dates = explode(' to ', $filterDateRange);

        if (count($dates) == 2) {

            $startDate = trim($dates[0]);
            $endDate = trim($dates[1]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | MAIN LEAVE REQUEST QUERY
    |--------------------------------------------------------------------------
    */

    $query = LeaveRequest::with([
        'statusInfo',
        'userInfo',
        'leaveTypeInfo',
        'createdByInfo:id,name',
        'updatedByInfo:id,name',
    ])
    ->orderByDesc('id');


    /*
    |--------------------------------------------------------------------------
    | BRANCH SECURITY
    |--------------------------------------------------------------------------
    |
    | Admin
    |   -> All branches
    |
    | Manager / HR
    |   -> Only own branch
    |
    */

    if ($isBranchUser) {

        $query->whereHas('userInfo', function ($q) use ($authUser) {

            $q->where('branch', $authUser->branch);

        });
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE FILTER
    |--------------------------------------------------------------------------
    */

    if ($userId != 0) {

        $query->where('user_id', $userId);
    }


    /*
    |--------------------------------------------------------------------------
    | ROLE FILTER
    |--------------------------------------------------------------------------
    */

    if ($roleId != 0) {

        $query->whereHas('userInfo', function ($q) use ($roleId) {

            $q->where('role_id', $roleId);

        });
    }


    /*
    |--------------------------------------------------------------------------
    | DEPARTMENT FILTER
    |--------------------------------------------------------------------------
    */

    if ($departmentId != 0) {

        $query->whereHas('userInfo', function ($q) use ($departmentId) {

            $q->where('department', $departmentId);

        });
    }


    /*
    |--------------------------------------------------------------------------
    | GROUP FILTER
    |--------------------------------------------------------------------------
    */

    if ($groupId != 0) {

        $query->whereHas('userInfo', function ($q) use ($groupId) {

            $q->where('group_id', $groupId);

        });
    }


    /*
    |--------------------------------------------------------------------------
    | SHIFT FILTER
    |--------------------------------------------------------------------------
    */

    if ($shiftId != 0) {

        $query->whereHas('userInfo', function ($q) use ($shiftId) {

            $q->where('shift_id', $shiftId);

        });
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS FILTER
    |--------------------------------------------------------------------------
    |
    | 10 = Waiting
    | 9  = Approved
    | 11 = Declined
    |
    */

    if ($statusId != 0) {

        $query->where('status', $statusId);
    }


    /*
    |--------------------------------------------------------------------------
    | DATE RANGE FILTER
    |--------------------------------------------------------------------------
    |
    | Leave request overlaps selected date range.
    |
    */

    if (!empty($startDate) && !empty($endDate)) {

        $query->where(function ($q) use ($startDate, $endDate) {

            $q->whereDate('leave_from', '<=', $endDate)
              ->whereDate('leave_to', '>=', $startDate);

        });
    }


    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    if ($search !== '') {

        $query->where(function ($q) use ($search) {

            /*
            | Leave request fields
            */

            $q->where('reason', 'LIKE', "%{$search}%")
              ->orWhere('note', 'LIKE', "%{$search}%");


            /*
            | Employee
            */

            $q->orWhereHas('userInfo', function ($employeeQuery) use ($search) {

                $employeeQuery->where(function ($employeeQuery) use ($search) {

                    $employeeQuery
                        ->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('employee_code', 'LIKE', "%{$search}%")
                        ->orWhere('mobile_no', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%")
                        ->orWhere('branch', 'LIKE', "%{$search}%");

                });

            });


            /*
            | Leave Type
            */

            $q->orWhereHas('leaveTypeInfo', function ($leaveTypeQuery) use ($search) {

                $leaveTypeQuery->where(
                    'name',
                    'LIKE',
                    "%{$search}%"
                );

            });


            /*
            | Status
            */

            $q->orWhereHas('statusInfo', function ($statusQuery) use ($search) {

                $statusQuery->where(
                    'name',
                    'LIKE',
                    "%{$search}%"
                );

            });

        });
    }


    /*
    |--------------------------------------------------------------------------
    | PAGINATION
    |--------------------------------------------------------------------------
    */

    $leaveRequestList = $query
        ->paginate(10)
        ->appends($request->query());


    /*
    |--------------------------------------------------------------------------
    | COUNT QUERY
    |--------------------------------------------------------------------------
    |
    | Same access restrictions as main query.
    |
    */

    $countQuery = LeaveRequest::query();
    


    /*
    |--------------------------------------------------------------------------
    | BRANCH SECURITY FOR COUNTS
    |--------------------------------------------------------------------------
    */

    if ($isBranchUser) {

        $countQuery->whereHas('userInfo', function ($q) use ($authUser) {

            $q->where('branch', $authUser->branch);

        });
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE FILTER FOR COUNTS
    |--------------------------------------------------------------------------
    */

    if ($userId != 0) {

        $countQuery->where('user_id', $userId);
    }


    /*
    |--------------------------------------------------------------------------
    | ROLE FILTER FOR COUNTS
    |--------------------------------------------------------------------------
    */

    if ($roleId != 0) {

        $countQuery->whereHas('userInfo', function ($q) use ($roleId) {

            $q->where('role_id', $roleId);

        });
    }


    /*
    |--------------------------------------------------------------------------
    | DEPARTMENT FILTER FOR COUNTS
    |--------------------------------------------------------------------------
    */

    if ($departmentId != 0) {

        $countQuery->whereHas('userInfo', function ($q) use ($departmentId) {

            $q->where('department', $departmentId);

        });
    }


    /*
    |--------------------------------------------------------------------------
    | GROUP FILTER FOR COUNTS
    |--------------------------------------------------------------------------
    */

    if ($groupId != 0) {

        $countQuery->whereHas('userInfo', function ($q) use ($groupId) {

            $q->where('group_id', $groupId);

        });
    }


    /*
    |--------------------------------------------------------------------------
    | SHIFT FILTER FOR COUNTS
    |--------------------------------------------------------------------------
    */

    if ($shiftId != 0) {

        $countQuery->whereHas('userInfo', function ($q) use ($shiftId) {

            $q->where('shift_id', $shiftId);

        });
    }


    /*
    |--------------------------------------------------------------------------
    | DATE FILTER FOR COUNTS
    |--------------------------------------------------------------------------
    */

    if (!empty($startDate) && !empty($endDate)) {

        $countQuery->where(function ($q) use ($startDate, $endDate) {

            $q->whereDate('leave_from', '<=', $endDate)
              ->whereDate('leave_to', '>=', $startDate);

        });
    }


    /*
    |--------------------------------------------------------------------------
    | TOTAL COUNT
    |--------------------------------------------------------------------------
    */

    $totalCount = (clone $countQuery)->count();


    /*
    |--------------------------------------------------------------------------
    | APPROVED COUNT
    |--------------------------------------------------------------------------
    |
    | 9 = Approved
    |
    */

    $approvedCount = (clone $countQuery)
        ->where('status', 9)
        ->count();


    /*
    |--------------------------------------------------------------------------
    | WAITING APPROVAL COUNT
    |--------------------------------------------------------------------------
    |
    | 10 = Waiting
    |
    */

    $waitngApprovalCount = (clone $countQuery)
        ->where('status', 10)
        ->count();


    /*
    |--------------------------------------------------------------------------
    | DECLINED COUNT
    |--------------------------------------------------------------------------
    |
    | 11 = Declined
    |
    */

    $declinedCount = (clone $countQuery)
        ->where('status', 11)
        ->count();


    /*
    |--------------------------------------------------------------------------
    | FILTER DROPDOWNS
    |--------------------------------------------------------------------------
    */

    $users = Employee::where('status', 1);

    $roles = Role::where('status', 1);

    $departments = Department::where('status', 1);

    $groups = Group::where('status', 1);

    $shifts = Shift::where('status', 1);
        $devices = Device::query()->get();


    /*
    |--------------------------------------------------------------------------
    | BRANCH SECURITY FOR EMPLOYEE DROPDOWN
    |--------------------------------------------------------------------------
    |
    | Manager / HR should not see employees from another branch.
    |
    */

    if ($isBranchUser) {

        $users->where('branch', $authUser->branch);
    }


    /*
    |--------------------------------------------------------------------------
    | GET FILTER DATA
    |--------------------------------------------------------------------------
    */

    $users = $users->get();

    $roles = $roles->get();

    $departments = $departments->get();

    $groups = $groups->get();

    $shifts = $shifts->get();


    /*
    |--------------------------------------------------------------------------
    | STATUS LIST
    |--------------------------------------------------------------------------
    */

    $statusList = $this->status($menuID, [1]);
    $leaveTypes = Status::whereIn('id', [6, 7])->get();
$medicalLeave=0;
$casualLeave=0;

    /*
    |--------------------------------------------------------------------------
    | RETURN VIEW
    |--------------------------------------------------------------------------
    */

    return view(
        'content.biometric.leaveRequest',
        compact(
            'leaveRequestList',
            'totalCount',
            'approvedCount',
            'waitngApprovalCount',
            'declinedCount',
            'statusList',
            'users',
            'leaveTypes',
            'roles',
            'devices',
            'medicalLeave',
            'casualLeave',
            'departments',
            'groups',
            'shifts'
        )
    );
}
   

public function leaveRequestListEmployee(Request $request)
{
    $menuID = $request->id;
    $authUser = Auth::user();

    /*
    |--------------------------------------------------------------------------
    | FILTERS
    |--------------------------------------------------------------------------
    */

    $leaveType = $request->input('leave_type_f', 0);
    $statusId = $request->input('status_id', 0);
    $filterDateRange = $request->input('filter_date_range');
    $search = trim($request->input('search', ''));

    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE ID
    |--------------------------------------------------------------------------
    */

    $employeeId = $authUser->emp_id;


    /*
    |--------------------------------------------------------------------------
    | DATE RANGE
    |--------------------------------------------------------------------------
    */

    $startDate = null;
    $endDate = null;

    if (!empty($filterDateRange)) {

        $dates = explode(' to ', $filterDateRange);

        if (count($dates) == 2) {

            $startDate = trim($dates[0]);
            $endDate = trim($dates[1]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | MAIN QUERY
    |--------------------------------------------------------------------------
    */

    $query = LeaveRequest::with([
        'statusInfo',
        'userInfo',
        'leaveTypeInfo',
        'createdByInfo:id,name',
        'updatedByInfo:id,name'
    ])
    ->where('user_id', $employeeId)
    ->orderByDesc('id');


    /*
    |--------------------------------------------------------------------------
    | LEAVE TYPE FILTER
    |--------------------------------------------------------------------------
    */

    if ($leaveType != 0) {

        $query->where('leave_type', $leaveType);
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS FILTER
    |--------------------------------------------------------------------------
    |
    | 10 = Waiting
    | 9  = Approved
    | 11 = Declined
    |
    */

    if ($statusId != 0) {

        $query->where('status', $statusId);
    }


    /*
    |--------------------------------------------------------------------------
    | DATE RANGE FILTER
    |--------------------------------------------------------------------------
    |
    | Show leave requests which overlap selected date range.
    |
    */

    if (!empty($startDate) && !empty($endDate)) {

        $query->where(function ($q) use ($startDate, $endDate) {

            $q->whereDate('leave_from', '<=', $endDate)
              ->whereDate('leave_to', '>=', $startDate);

        });
    }


    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    if ($search !== '') {

        $query->where(function ($q) use ($search) {

            $q->where('note', 'LIKE', "%{$search}%")
              ->orWhere('reason', 'LIKE', "%{$search}%")

              ->orWhereHas('statusInfo', function ($statusQuery) use ($search) {

                  $statusQuery->where(
                      'name',
                      'LIKE',
                      "%{$search}%"
                  );

              })

              ->orWhereHas('leaveTypeInfo', function ($leaveTypeQuery) use ($search) {

                  $leaveTypeQuery->where(
                      'name',
                      'LIKE',
                      "%{$search}%"
                  );

              })

              ->orWhereHas('userInfo', function ($userQuery) use ($search) {

                  $userQuery->where(function ($userQuery) use ($search) {

                      $userQuery->where(
                          'name',
                          'LIKE',
                          "%{$search}%"
                      )
                      ->orWhere(
                          'employee_code',
                          'LIKE',
                          "%{$search}%"
                      );

                  });

              });

        });
    }


    /*
    |--------------------------------------------------------------------------
    | PAGINATION
    |--------------------------------------------------------------------------
    */

    $leaveRequestList = $query
        ->paginate(10)
        ->appends($request->query());


    /*
    |--------------------------------------------------------------------------
    | COUNT BASE QUERY
    |--------------------------------------------------------------------------
    |
    | IMPORTANT:
    | Always restrict counts to the logged-in employee.
    |
    */

    $countQuery = LeaveRequest::where(
        'user_id',
        $employeeId
    );


    /*
    |--------------------------------------------------------------------------
    | LEAVE TYPE FILTER FOR COUNTS
    |--------------------------------------------------------------------------
    */

    if ($leaveType != 0) {

        $countQuery->where(
            'leave_type',
            $leaveType
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DATE FILTER FOR COUNTS
    |--------------------------------------------------------------------------
    */

    if (!empty($startDate) && !empty($endDate)) {

        $countQuery->where(function ($q) use ($startDate, $endDate) {

            $q->whereDate('leave_from', '<=', $endDate)
              ->whereDate('leave_to', '>=', $startDate);

        });
    }


    /*
    |--------------------------------------------------------------------------
    | TOTAL
    |--------------------------------------------------------------------------
    */

    $totalCount = (clone $countQuery)->count();


    /*
    |--------------------------------------------------------------------------
    | APPROVED
    |--------------------------------------------------------------------------
    |
    | 9 = Approved
    |
    */

    $approvedCount = (clone $countQuery)
        ->where('status', 9)
        ->count();


    /*
    |--------------------------------------------------------------------------
    | WAITING
    |--------------------------------------------------------------------------
    |
    | 10 = Waiting
    |
    */

    $waitngApprovalCount = (clone $countQuery)
        ->where('status', 10)
        ->count();


    /*
    |--------------------------------------------------------------------------
    | DECLINED
    |--------------------------------------------------------------------------
    |
    | 11 = Declined
    |
    */

    $declined = (clone $countQuery)
        ->where('status', 11)
        ->count();


    /*
    |--------------------------------------------------------------------------
    | STATUS LIST
    |--------------------------------------------------------------------------
    */

    $statusList = $this->status($menuID, [0]);


    /*
    |--------------------------------------------------------------------------
    | LEAVE TYPES
    |--------------------------------------------------------------------------
    */

    $leaveTypes = Status::whereIn('id', [6, 7])->get();


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE
    |--------------------------------------------------------------------------
    */

    $employee = Employee::find($employeeId);


    /*
    |--------------------------------------------------------------------------
    | TAKEN MEDICAL LEAVE
    |--------------------------------------------------------------------------
    |
    | 6 = Medical Leave
    | 11 = Declined
    |
    */

    $takenMLeaves = LeaveRequest::where('user_id', $employeeId)
        ->where('leave_type', 6)
        ->where('status', '!=', 11)
        ->sum('total_days');


    /*
    |--------------------------------------------------------------------------
    | TAKEN CASUAL LEAVE
    |--------------------------------------------------------------------------
    |
    | 7 = Casual Leave
    | 11 = Declined
    |
    */

    $takenCLeaves = LeaveRequest::where('user_id', $employeeId)
        ->where('leave_type', 7)
        ->where('status', '!=', 11)
        ->sum('total_days');


    /*
    |--------------------------------------------------------------------------
    | AVAILABLE LEAVE
    |--------------------------------------------------------------------------
    */

    $medicalLeave = ($employee->ml ?? 0) - $takenMLeaves;

    $casualLeave = ($employee->lwp ?? 0) - $takenCLeaves;


    /*
    |--------------------------------------------------------------------------
    | PREVENT NEGATIVE BALANCE
    |--------------------------------------------------------------------------
    */

    $medicalLeave = max(0, $medicalLeave);

    $casualLeave = max(0, $casualLeave);


    /*
    |--------------------------------------------------------------------------
    | RETURN VIEW
    |--------------------------------------------------------------------------
    */

    return view(
        'content.biometric.leaveRequestEmployee',
        compact(
            'leaveRequestList',
            'totalCount',
            'approvedCount',
            'waitngApprovalCount',
            'declined',
            'statusList',
            'leaveTypes',
            'medicalLeave',
            'casualLeave'
        )
    );
}

public function leaveRequestEmployeeCreate(Request $request)
{
    $request->validate([
        'leave_from' => 'required|date',
        'leave_to'   => 'required|date|after_or_equal:leave_from',
        'reason'     => 'required|string',
        'leave_type' => 'required|integer',
        'note'       => 'required|string',
    ]);

    try {

        DB::beginTransaction();

        $user = Auth::user();
if($request->ot_employee ==0){
        // Logged-in employee
        $employee = Employee::findOrFail($user->emp_id);
        $emp_id= $employee->id;

}
else
    {
          $emp_id= $request->ot_employee;
    }

        $leaveFrom = Carbon::parse($request->leave_from);
        $leaveTo   = Carbon::parse($request->leave_to);

        $totalDays = $leaveFrom->diffInDays($leaveTo) + 1;

        /*
        |--------------------------------------------------------------------------
        | CREATE LEAVE REQUEST
        |--------------------------------------------------------------------------
        */

        $leaveRequest = LeaveRequest::create([
            'leave_from' => $request->leave_from,
            'leave_to'   => $request->leave_to,
            'reason'     => $request->reason,
            'leave_type' => $request->leave_type,
            'note'       => $request->note,
            'total_days' => $totalDays,
            'user_id'    =>  $emp_id,
            'created_by' => $user->id,
            'status'     => 10, // Waiting
        ]);


        /*
        |--------------------------------------------------------------------------
        | FIND MANAGER + HR OF SAME BRANCH
        |--------------------------------------------------------------------------
        |
        | Role:
        | 2 = Manager
        | 3 = HR
        |
        */

        $approvers = User::whereIn('role_id', [2, 3])
            ->where('branch', $user->branch)
            ->where('status', 1)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | NOTIFY MANAGER + HR
        |--------------------------------------------------------------------------
        */

        $employeeName = $employee->name ?? 'Employee';

        $title = 'New Leave Request';

        $message = $employeeName .
            ' has submitted a leave request from ' .
            $leaveFrom->format('d-m-Y') .
            ' to ' .
            $leaveTo->format('d-m-Y') .
            ' (' . $totalDays . ' day(s)).';


        foreach ($approvers as $approver) {

            Notify::user(
                $approver->id,
                $title,
                $message,
                10
            );
        }


        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Leave request created successfully!'
        ], 200);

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
public function leaveRequestEmployeeUpdate(Request $request){

    $request->validate([
        'leave_from' => 'required|date', 
        'leave_to' => 'required|date',
        'reason' => 'required|string',
        'leave_type' => 'required|integer',
        'note' => 'required|string', 
        'id' => 'required|integer',      
    ]);
  
    try {
        // Start the transaction
        DB::beginTransaction();

        $user = Auth::user();

        $leaveFrom = $request->leave_from; // format: Y-m-d
        $leaveTo = $request->leave_to;

        $fromDate = Carbon::parse($leaveFrom);
        $toDate = Carbon::parse($leaveTo);

        $totalDays = $fromDate->diffInDays($toDate) + 1; // +1 to include both dates

        $leaveRequest = LeaveRequest::find($request->id);

        if($leaveRequest){
            $leaveRequest->leave_from = $request->leave_from;
            $leaveRequest->leave_to = $request->leave_to;
            $leaveRequest->reason = $request->reason;
            $leaveRequest->leave_type = $request->leave_type;
            $leaveRequest->note = $request->note;
            $leaveRequest->total_days = $totalDays;
            $leaveRequest->updated_by = $user->id;
            $leaveRequest->save();
        }

        
        DB::commit();

        return response()->json(['success' => true, 'message' => 'Request updated successfully!'], 200);

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
    
}

public function leaveRequestStatusUpdate(Request $request)
{
    try {

        DB::beginTransaction();

        $id = $request->id;
        $newStatus = $request->status;

        $leaveRequest = LeaveRequest::find($id);

        if (!$leaveRequest) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Request Not Found'
            ], 404);
        }


        /*
        |--------------------------------------------------------------------------
        | OLD STATUS
        |--------------------------------------------------------------------------
        */

        $oldStatus = $leaveRequest->status;


        /*
        |--------------------------------------------------------------------------
        | UPDATE STATUS
        |--------------------------------------------------------------------------
        */

        $leaveRequest->status = $newStatus;
        $leaveRequest->save();


        /*
        |--------------------------------------------------------------------------
        | NOTIFY EMPLOYEE
        |--------------------------------------------------------------------------
        |
        | 9  = Approved
        | 11 = Declined
        |
        */

        if ($newStatus == 9) {

            $title = 'Leave Request Approved';

            $message = 'Your leave request from '
                . Carbon::parse($leaveRequest->leave_from)->format('d-m-Y')
                . ' to '
                . Carbon::parse($leaveRequest->leave_to)->format('d-m-Y')
                . ' has been approved.';


            Notify::user(
                $leaveRequest->user_id,
                $title,
                $message,
                9
            );
        }


        /*
        |--------------------------------------------------------------------------
        | DECLINED
        |--------------------------------------------------------------------------
        */

        if ($newStatus == 11) {

            $title = 'Leave Request Declined';

            $message = 'Your leave request from '
                . Carbon::parse($leaveRequest->leave_from)->format('d-m-Y')
                . ' to '
                . Carbon::parse($leaveRequest->leave_to)->format('d-m-Y')
                . ' has been declined.';


            Notify::user(
                $leaveRequest->user_id,
                $title,
                $message,
                11
            );
        }


        DB::commit();


        return response()->json([
            'success' => true,
            'message' => 'Status Updated Successfully!'
        ], 200);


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

public function otRequestList(Request $request)
{
    $user = Auth::user();

    if ($user->role_id == 4) {
        return $this->otListEmployee($request);
    } else {
        return $this->otListAdmin($request);
    }
}


public function otListAdmin($request)
{
    $menuID = $request->id;
    $user = Auth::user();

    $userID = $request->input('user_id', 0);
    $otType = $request->input('ot_type_f', 0);
    $statusId = $request->input('status_id', 0);
    $deviceId = $request->input('device_id', 0);
    $groupId = $request->input('group_id', 0);
    $roleId = $request->input('role_id', 0);
    $departmentId = $request->input('department', 0);
    $shiftId = $request->input('shift_id', 0);
    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');


    /*
    |--------------------------------------------------------------------------
    | Base Queries
    |--------------------------------------------------------------------------
    */

    $totalCountQuery = OvertimeRequest::query();
    $approvedCountQuery = OvertimeRequest::query();
    $waitngApprovalCountQuery = OvertimeRequest::query();
    $declinedQuery = OvertimeRequest::query();


    $query = OvertimeRequest::with([
        'statusInfo',
        'userInfo',
        'otTypeInfo',
        'createdByInfo:id,name',
        'updatedByInfo:id,name'
    ])->orderBy('id', 'desc');


    /*
    |--------------------------------------------------------------------------
    | BRANCH SECURITY
    |--------------------------------------------------------------------------
    |
    | Admin = all branches
    | Manager / HR = own branch
    |
    */

    if ($user->role_id != 1) {

        $employeeIDs = User::where('branch', $user->branch)
            ->whereNotNull('emp_id')
            ->pluck('emp_id')
            ->toArray();


        $query->whereIn('user_id', $employeeIDs);

        $totalCountQuery->whereIn('user_id', $employeeIDs);
        $approvedCountQuery->whereIn('user_id', $employeeIDs);
        $waitngApprovalCountQuery->whereIn('user_id', $employeeIDs);
        $declinedQuery->whereIn('user_id', $employeeIDs);
    }


    /*
    |--------------------------------------------------------------------------
    | OT TYPE
    |--------------------------------------------------------------------------
    */

    if ($otType != 0) {

        $query->where('ot_type', $otType);

        $totalCountQuery->where('ot_type', $otType);
        $approvedCountQuery->where('ot_type', $otType);
        $waitngApprovalCountQuery->where('ot_type', $otType);
        $declinedQuery->where('ot_type', $otType);
    }


    /*
    |--------------------------------------------------------------------------
    | DEVICE FILTER
    |--------------------------------------------------------------------------
    */

    if ($deviceId != 0) {

        $employeeDEV = Employee::where('device_id', $deviceId)
            ->pluck('id')
            ->toArray();

        $query->whereIn('user_id', $employeeDEV);

        $totalCountQuery->whereIn('user_id', $employeeDEV);
        $approvedCountQuery->whereIn('user_id', $employeeDEV);
        $waitngApprovalCountQuery->whereIn('user_id', $employeeDEV);
        $declinedQuery->whereIn('user_id', $employeeDEV);
    }


    /*
    |--------------------------------------------------------------------------
    | GROUP FILTER
    |--------------------------------------------------------------------------
    */

    if ($groupId != 0) {

        $employeeGRP = Employee::where('group_id', $groupId)
            ->pluck('id')
            ->toArray();

        $query->whereIn('user_id', $employeeGRP);

        $totalCountQuery->whereIn('user_id', $employeeGRP);
        $approvedCountQuery->whereIn('user_id', $employeeGRP);
        $waitngApprovalCountQuery->whereIn('user_id', $employeeGRP);
        $declinedQuery->whereIn('user_id', $employeeGRP);
    }


    /*
    |--------------------------------------------------------------------------
    | ROLE FILTER
    |--------------------------------------------------------------------------
    */

    if ($roleId != 0) {

        $employeeROL = Employee::where('role_id', $roleId)
            ->pluck('id')
            ->toArray();

        $query->whereIn('user_id', $employeeROL);

        $totalCountQuery->whereIn('user_id', $employeeROL);
        $approvedCountQuery->whereIn('user_id', $employeeROL);
        $waitngApprovalCountQuery->whereIn('user_id', $employeeROL);
        $declinedQuery->whereIn('user_id', $employeeROL);
    }


    /*
    |--------------------------------------------------------------------------
    | DEPARTMENT FILTER
    |--------------------------------------------------------------------------
    */

    if ($departmentId != 0) {

        $employeeDEP = Employee::where('department', $departmentId)
            ->pluck('id')
            ->toArray();

        $query->whereIn('user_id', $employeeDEP);

        $totalCountQuery->whereIn('user_id', $employeeDEP);
        $approvedCountQuery->whereIn('user_id', $employeeDEP);
        $waitngApprovalCountQuery->whereIn('user_id', $employeeDEP);
        $declinedQuery->whereIn('user_id', $employeeDEP);
    }


    /*
    |--------------------------------------------------------------------------
    | SHIFT FILTER
    |--------------------------------------------------------------------------
    */

    if ($shiftId != 0) {

        $employeeSHF = Employee::where('shift_id', $shiftId)
            ->pluck('id')
            ->toArray();

        $query->whereIn('user_id', $employeeSHF);

        $totalCountQuery->whereIn('user_id', $employeeSHF);
        $approvedCountQuery->whereIn('user_id', $employeeSHF);
        $waitngApprovalCountQuery->whereIn('user_id', $employeeSHF);
        $declinedQuery->whereIn('user_id', $employeeSHF);
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE FILTER
    |--------------------------------------------------------------------------
    */

    if ($userID != 0) {

        $query->where('user_id', $userID);

        $totalCountQuery->where('user_id', $userID);
        $approvedCountQuery->where('user_id', $userID);
        $waitngApprovalCountQuery->where('user_id', $userID);
        $declinedQuery->where('user_id', $userID);
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    if ($statusId != 0) {

        $query->where('status', $statusId);
    }


    /*
    |--------------------------------------------------------------------------
    | DATE RANGE
    |--------------------------------------------------------------------------
    */

    if (!empty($filterDateRange)) {

        $dates = explode(' to ', $filterDateRange);

        if (count($dates) == 2) {

            $startDate = $dates[0];
            $endDate = $dates[1];


            $query->whereBetween(
                DB::raw('DATE(created_at)'),
                [$startDate, $endDate]
            );


            $totalCountQuery->whereBetween(
                DB::raw('DATE(created_at)'),
                [$startDate, $endDate]
            );

            $approvedCountQuery->whereBetween(
                DB::raw('DATE(created_at)'),
                [$startDate, $endDate]
            );

            $waitngApprovalCountQuery->whereBetween(
                DB::raw('DATE(created_at)'),
                [$startDate, $endDate]
            );

            $declinedQuery->whereBetween(
                DB::raw('DATE(created_at)'),
                [$startDate, $endDate]
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    if (!empty($search)) {

        $query->where(function ($query) use ($search) {

            $query->where('total_hours', 'LIKE', "%{$search}%")

                ->orWhereHas('statusInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })

                ->orWhereHas('otTypeInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })

                ->orWhereHas('userInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('employee_code', 'LIKE', "%{$search}%");
                });
        });
    }


    /*
    |--------------------------------------------------------------------------
    | PAGINATION
    |--------------------------------------------------------------------------
    */

    $otRquestList = $query
        ->paginate(10)
        ->appends($request->query());


    /*
    |--------------------------------------------------------------------------
    | COUNTS
    |--------------------------------------------------------------------------
    */

    $totalCount = $totalCountQuery->count();

    $approvedCount = $approvedCountQuery
        ->where('status', 14)
        ->count();

    $waitngApprovalCount = $waitngApprovalCountQuery
        ->where('status', 15)
        ->count();

    $declined = $declinedQuery
        ->where('status', 16)
        ->count();


    /*
    |--------------------------------------------------------------------------
    | STATUS / OT TYPES
    |--------------------------------------------------------------------------
    */

    $statusList = $this->status($menuID, [0]);

    $otTypes = Status::whereIn('id', [12, 13])->get();


    /*
    |--------------------------------------------------------------------------
    | DROPDOWN DATA
    |--------------------------------------------------------------------------
    */

    if ($user->role_id == 1) {

        // Admin sees everything

        $users = Employee::where('status', 1)->get();

        $roles = Role::where('status', 1)->get();

     $devices = Device::query()->get();

        $departments = Department::where('status', 1)->get();

        $shifts = Shift::where('status', 1)->get();

        $groups = Group::where('status', 1)->get();

    } else {

        /*
        |--------------------------------------------------------------------------
        | Same Branch Employees
        |--------------------------------------------------------------------------
        */

        $employeeIDs = User::where('branch', $user->branch)
            ->whereNotNull('emp_id')
            ->pluck('emp_id')
            ->toArray();


        $users = Employee::whereIn('id', $employeeIDs)
            ->where('status', 1)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Branch Related IDs
        |--------------------------------------------------------------------------
        */

        $deviceIDs = Employee::whereIn('id', $employeeIDs)
            ->whereNotNull('device_id')
            ->pluck('device_id')
            ->unique()
            ->toArray();


        $groupIDs = Employee::whereIn('id', $employeeIDs)
            ->whereNotNull('group_id')
            ->pluck('group_id')
            ->unique()
            ->toArray();


        $roleIDs = Employee::whereIn('id', $employeeIDs)
            ->whereNotNull('role_id')
            ->pluck('role_id')
            ->unique()
            ->toArray();


        $departmentIDs = Employee::whereIn('id', $employeeIDs)
            ->whereNotNull('department')
            ->pluck('department')
            ->unique()
            ->toArray();


        $shiftIDs = Employee::whereIn('id', $employeeIDs)
            ->whereNotNull('shift_id')
            ->pluck('shift_id')
            ->unique()
            ->toArray();


        $roles = Role::whereIn('id', $roleIDs)
            ->where('status', 1)
            ->get();


        $devices = Device::whereIn('id', $deviceIDs)          
            ->get();


        $departments = Department::whereIn('id', $departmentIDs)
            ->where('status', 1)
            ->get();


        $shifts = Shift::whereIn('id', $shiftIDs)
            ->where('status', 1)
            ->get();


        $groups = Group::whereIn('id', $groupIDs)
            ->where('status', 1)
            ->get();
    }


    /*
    |--------------------------------------------------------------------------
    | OT BALANCE
    |--------------------------------------------------------------------------
    */

    $employee = Employee::find($user->emp_id);


    $takenMinutesQuery = OvertimeRequest::where('ot_type', 13)
        ->where('status', '!=', 14);


    $takenEDQuery = OvertimeRequest::where('ot_type', 12)
        ->where('status', '!=', 14);


    /*
    |--------------------------------------------------------------------------
    | For Manager / HR calculate only their branch
    |--------------------------------------------------------------------------
    */

    if ($user->role_id != 1) {

        $employeeIDs = User::where('branch', $user->branch)
            ->whereNotNull('emp_id')
            ->pluck('emp_id')
            ->toArray();


        $takenMinutesQuery->whereIn('user_id', $employeeIDs);

        $takenEDQuery->whereIn('user_id', $employeeIDs);
    }


    $takenMinutes = $takenMinutesQuery
        ->get()
        ->sum(function ($item) {

            $time = explode(':', $item->total_hours);

            return ((int)$time[0] * 60) + (int)$time[1];
        });


    $takenED = $takenEDQuery->sum('ed');


    $decimal = $employee->ot ?? 0;

    $hours = floor($decimal);

    $minutes = ($decimal - $hours) * 100;

    $totalMinutesAllowed = ($hours * 60) + $minutes;


    $remainingMinutes = $totalMinutesAllowed - $takenMinutes;


    $overTime = floor($remainingMinutes / 60)
        + (($remainingMinutes % 60) / 100);


    $extraDay = ($employee->ed ?? 0) - $takenED;


    return view(
        'content.biometric.overTime',
        compact(
            'otRquestList',
            'totalCount',
            'approvedCount',
            'waitngApprovalCount',
            'declined',
            'statusList',
            'otTypes',
            'users',
            'roles',
            'devices',
            'departments',
            'groups',
            'overTime',
            'extraDay',
            'shifts'
        )
    );
}


public function otListEmployee($request)
{
    $menuID = $request->id;
    $user = Auth::user();

    $otType = $request->input('ot_type_f', 0);
    $statusId = $request->input('status_id', 0);
    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');


    /*
    |--------------------------------------------------------------------------
    | Base Queries
    |--------------------------------------------------------------------------
    */

    $totalCountQuery = OvertimeRequest::where(
        'user_id',
        $user->emp_id
    );

    $approvedCountQuery = OvertimeRequest::where(
        'user_id',
        $user->emp_id
    );

    $waitngApprovalCountQuery = OvertimeRequest::where(
        'user_id',
        $user->emp_id
    );

    $declinedQuery = OvertimeRequest::where(
        'user_id',
        $user->emp_id
    );


    $query = OvertimeRequest::with([
        'statusInfo',
        'userInfo',
        'otTypeInfo',
        'createdByInfo:id,name',
        'updatedByInfo:id,name'
    ])
        ->where('user_id', $user->emp_id)
        ->orderBy('id', 'desc');


    /*
    |--------------------------------------------------------------------------
    | OT TYPE
    |--------------------------------------------------------------------------
    */

    if ($otType != 0) {

        $query->where('ot_type', $otType);

        $totalCountQuery->where('ot_type', $otType);
        $approvedCountQuery->where('ot_type', $otType);
        $waitngApprovalCountQuery->where('ot_type', $otType);
        $declinedQuery->where('ot_type', $otType);
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    if ($statusId != 0) {

        $query->where('status', $statusId);
    }


    /*
    |--------------------------------------------------------------------------
    | DATE RANGE
    |--------------------------------------------------------------------------
    */

    if (!empty($filterDateRange)) {

        $dates = explode(' to ', $filterDateRange);

        if (count($dates) == 2) {

            $startDate = $dates[0];
            $endDate = $dates[1];


            $query->whereBetween(
                DB::raw('DATE(created_at)'),
                [$startDate, $endDate]
            );


            $totalCountQuery->whereBetween(
                DB::raw('DATE(created_at)'),
                [$startDate, $endDate]
            );

            $approvedCountQuery->whereBetween(
                DB::raw('DATE(created_at)'),
                [$startDate, $endDate]
            );

            $waitngApprovalCountQuery->whereBetween(
                DB::raw('DATE(created_at)'),
                [$startDate, $endDate]
            );

            $declinedQuery->whereBetween(
                DB::raw('DATE(created_at)'),
                [$startDate, $endDate]
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    if (!empty($search)) {

        $query->where(function ($query) use ($search) {

            $query->where('total_hours', 'LIKE', "%{$search}%")

                ->orWhereHas('statusInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })

                ->orWhereHas('otTypeInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })

                ->orWhereHas('userInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('employee_code', 'LIKE', "%{$search}%");
                });
        });
    }


    /*
    |--------------------------------------------------------------------------
    | PAGINATION
    |--------------------------------------------------------------------------
    */

    $otRquestList = $query
        ->paginate(10)
        ->appends($request->query());


    /*
    |--------------------------------------------------------------------------
    | COUNTS
    |--------------------------------------------------------------------------
    */

    $totalCount = $totalCountQuery->count();

    $approvedCount = $approvedCountQuery
        ->where('status', 14)
        ->count();

    $waitngApprovalCount = $waitngApprovalCountQuery
        ->where('status', 15)
        ->count();

    $declined = $declinedQuery
        ->where('status', 16)
        ->count();


    /*
    |--------------------------------------------------------------------------
    | STATUS / OT TYPES
    |--------------------------------------------------------------------------
    */

    $statusList = $this->status($menuID, [0]);

    $otTypes = Status::whereIn('id', [12, 13])->get();


    /*
    |--------------------------------------------------------------------------
    | OT BALANCE
    |--------------------------------------------------------------------------
    */

    $employee = Employee::find($user->emp_id);


    $takenMinutes = OvertimeRequest::where(
        'user_id',
        $user->emp_id
    )
        ->where('ot_type', 13)
        ->where('status', '!=', 14)
        ->get()
        ->sum(function ($item) {

            $time = explode(':', $item->total_hours);

            return ((int)$time[0] * 60) + (int)$time[1];
        });


    $takenED = OvertimeRequest::where(
        'user_id',
        $user->emp_id
    )
        ->where('ot_type', 12)
        ->where('status', '!=', 14)
        ->sum('ed');


    $decimal = $employee->ot ?? 0;

    $hours = floor($decimal);

    $minutes = ($decimal - $hours) * 100;

    $totalMinutesAllowed = ($hours * 60) + $minutes;


    $remainingMinutes = $totalMinutesAllowed - $takenMinutes;


    $overTime = floor($remainingMinutes / 60)
        + (($remainingMinutes % 60) / 100);


    $extraDay = ($employee->ed ?? 0) - $takenED;


    return view(
        'content.biometric.overTimeEmployee',
        compact(
            'otRquestList',
            'totalCount',
            'approvedCount',
            'waitngApprovalCount',
            'declined',
            'statusList',
            'otTypes',
            'overTime',
            'extraDay'
        )
    );
}
public function otRequestCreate(Request $request)
{
    $request->validate([
        'ot_date' => 'required|date',
        'ot_type' => 'required|integer',
    ]);

    try {

        DB::beginTransaction();

        $user = Auth::user();

        $totalHours = null;
        $ed = 1;

        if ($request->ot_type == 13) {

            $otFrom = $request->over_time_from;
            $otTo = $request->over_time_to;

            $from = Carbon::createFromFormat('H:i', $otFrom);
            $to = Carbon::createFromFormat('H:i', $otTo);

            // Handle overnight OT
            // Example: 22:00 to 02:00
            if ($to <= $from) {
                $to->addDay();
            }

            $diffInSeconds = $from->diffInSeconds($to);

            $totalHours = CarbonInterval::seconds($diffInSeconds)
                ->cascade()
                ->format('%H:%I:%S');

            $ed = 0;
        }

        /*
        |--------------------------------------------------------------------------
        | Create OT Request
        |--------------------------------------------------------------------------
        */
        if(($request->ot_employee) !=0 )
            {
                $emp_id=$request->ot_employee;
            }
            else
                {
                     $emp_id=$user->id;
                }

        $otRequest = OvertimeRequest::create([
            'over_time_from' => $request->over_time_from,
            'over_time_to'   => $request->over_time_to,
            'ot_date'        => $request->ot_date,
            'ot_type'        => $request->ot_type,
            'ed'             => $ed,
            'total_hours'    => $totalHours,
            'user_id'        => $request->ot_employee,
            'created_by'     => $user->id,
            'status'         => 15, // Waiting for Approval
        ]);


        /*
        |--------------------------------------------------------------------------
        | Notify Manager + HR of Same Branch
        |--------------------------------------------------------------------------
        */

        $managersAndHR = User::whereIn('role_id', [2, 3])
            ->where('branch', $user->branch)
            ->where('status', 1)
            ->get();


        $employee = Employee::find($user->emp_id);

        $employeeName = $employee
            ? $employee->name
            : $user->name;


        $title = 'New OT Request';

        $msg = $employeeName .
            ' has submitted a new OT request for ' .
            Carbon::parse($request->ot_date)->format('d-m-Y') .
            '. Please review and approve.';


        foreach ($managersAndHR as $managerHR) {

            Notify::user(
                $managerHR->id,
                $title,
                $msg,
                15
            );

        }


        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Request created successfully!'
        ], 200);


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
public function otRequestUpdate(Request $request){

    $request->validate([
        'ot_date' => 'required|date',
        'ot_type' => 'required|integer',     
    ]);
  
    try {
        // Start the transaction
        DB::beginTransaction();

        $user = Auth::user();

        $totalHours = null;
        $ed = 1;

        $otRequest = OvertimeRequest::find($request->id);

        if($otRequest){
            if ($request->ot_type == 13) {
            $otFrom = $request->over_time_from; // Format: H:i (e.g., "22:00")
            $otTo = $request->over_time_to;

            $from = Carbon::createFromFormat('H:i', $otFrom);
            $to = Carbon::createFromFormat('H:i', $otTo);

            // Handle overnight OT (e.g., 22:00 to 02:00)
            if ($to <= $from) {
                $to->addDay();
            }

            $diffInSeconds = $from->diffInSeconds($to);
            $totalHours = CarbonInterval::seconds($diffInSeconds)->cascade()->format('%H:%I:%S');

            $ed = 0;
        }
        

        // Create new Gst entry in the Gst table
        
            $otRequest->over_time_from = $request->over_time_from;            
            $otRequest->over_time_to = $request->over_time_to;
            $otRequest->ot_date = $request->ot_date;
            $otRequest->ot_type = $request->ot_type;
            $otRequest->ed = $ed;
            $otRequest->total_hours = $totalHours;
            $otRequest->user_id = $user->emp_id;
            $otRequest->updated_by = $user->id;
            $otRequest->save();

        DB::commit();

        return response()->json(['success' => true, 'message' => 'Request updated successfully!'], 200);

        }

        
    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
    
}

public function otStatusUpdate(Request $request)
{
    try {

        DB::beginTransaction();

        $id = $request->id;

        $otRequest = OvertimeRequest::find($id);

        if (!$otRequest) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Request Not Found'
            ], 404);
        }

        $newStatus = $request->status;

        // Update status
        $otRequest->status = $newStatus;
        $otRequest->updated_by = Auth::user()->id;
        $otRequest->save();


        /*
        |--------------------------------------------------------------------------
        | Notify Employee
        |--------------------------------------------------------------------------
        */

        $title = '';
        $msg = '';

        if ($newStatus == 14) {

            // Approved
            $title = 'OT Request Approved';

            $msg = 'Your OT request for ' .
                Carbon::parse($otRequest->ot_date)->format('d-m-Y') .
                ' has been approved.';

        } elseif ($newStatus == 16) {

            // Declined
            $title = 'OT Request Declined';

            $msg = 'Your OT request for ' .
                Carbon::parse($otRequest->ot_date)->format('d-m-Y') .
                ' has been declined.';

        } elseif ($newStatus == 13) {

            // Over Time
            $title = 'OT Request Updated';

            $msg = 'Your OT request for ' .
                Carbon::parse($otRequest->ot_date)->format('d-m-Y') .
                ' has been marked as Over Time.';
        }


        /*
        |--------------------------------------------------------------------------
        | Send Notification
        |--------------------------------------------------------------------------
        */

        if (!empty($title) && $otRequest->user_id) {

            $employeeUser = User::where(
                'emp_id',
                $otRequest->user_id
            )->first();

            if ($employeeUser) {

                Notify::user(
                    $employeeUser->id,
                    $title,
                    $msg,
                    $newStatus
                );
            }
        }


        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Status Updated Successfully!'
        ], 200);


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


public function employeeSync($id)
{
    try {

        $device = Device::findOrFail($id);

        $hikvision = new HikvisionService($device);

        $start = 0;
        $limit = 20;

        $inserted = 0;
        $updated = 0;

        do {

            $result = $hikvision->getEmployees($start, $limit);

            if (
                !isset($result['UserInfoSearch']) ||
                !isset($result['UserInfoSearch']['UserInfo'])
            ) {
                break;
            }

            foreach ($result['UserInfoSearch']['UserInfo'] as $user) {

                $employee = Employee::updateOrCreate(

                    [
                        'employee_code' => $user['employeeNo'],
                        'device_id'     => $device->id,
                    ],

                    [
                        'name'         => $user['name'] ?? '',
                        'device_name'  => $device->device_name ?? '',
                        'group_id'     => $user['groupId'] ?? 0,
                        'status'       => 1,
                        'user_id'      => $user['employeeNo'] ?? null,
                        'password'     => $user['password'] ?? null,
                        'privilege'    => $user['userType'] ?? null,
                    ]
                );

                if ($employee->wasRecentlyCreated) {
                    $inserted++;
                } else {
                    $updated++;
                }
            }

            $start += $limit;

        } while (
            isset($result['UserInfoSearch']['responseStatusStrg']) &&
            $result['UserInfoSearch']['responseStatusStrg'] == 'MORE'
        );

        return response()->json([
            'success'   => true,
            'inserted'  => $inserted,
            'updated'   => $updated,
            'total'     => $inserted + $updated,
            'message'   => "Employee synchronization completed successfully."
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}
public function checkConnection($id)
{
    try {

        $device = Device::findOrFail($id);

     //   $hikvision = new HikvisionService($device);

   //     $result = $hikvision->testConnection();
       $result = (new HikvisionService($device))->testConnection();

        $device->status = $result['success'] ? 25 : 26;
        $device->save();

        return response()->json($result);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);

    }
}

public function getEmployeeOTBalance(Request $request)
{
    $request->validate([
        'employee_id' => 'required|integer',
    ]);

    $user = Auth::user();

    // Selected employee
    $employee = Employee::find($request->employee_id);

    if (!$employee) {
        return response()->json([
            'success' => false,
            'message' => 'Employee not found.',
        ], 404);
    }

    /*
    |--------------------------------------------------------------------------
    | Branch Security
    |--------------------------------------------------------------------------
    | Admin = all employees
    | Manager / HR = only employees in their branch
    |--------------------------------------------------------------------------
    */

    if ($user->role_id != 1) {

        $employeeIDs = User::where('branch', $user->branch)
            ->whereNotNull('emp_id')
            ->pluck('emp_id')
            ->toArray();

        if (!in_array($employee->id, $employeeIDs)) {

            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to access this employee.',
            ], 403);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | USED OT
    |--------------------------------------------------------------------------
    */

    $takenMinutesQuery = OvertimeRequest::where('ot_type', 13)
        ->where('status', '!=', 14)
        ->where('user_id', $employee->id);

    /*
    |--------------------------------------------------------------------------
    | USED EXTRA DAYS
    |--------------------------------------------------------------------------
    */

    $takenEDQuery = OvertimeRequest::where('ot_type', 12)
        ->where('status', '!=', 14)
        ->where('user_id', $employee->id);

    /*
    |--------------------------------------------------------------------------
    | Calculate Used OT Minutes
    |--------------------------------------------------------------------------
    */

    $takenMinutes = $takenMinutesQuery
        ->get()
        ->sum(function ($item) {

            if (empty($item->total_hours)) {
                return 0;
            }

            $time = explode(':', $item->total_hours);

            $hours = (int) ($time[0] ?? 0);
            $minutes = (int) ($time[1] ?? 0);

            return ($hours * 60) + $minutes;
        });

    /*
    |--------------------------------------------------------------------------
    | Calculate Used Extra Days
    |--------------------------------------------------------------------------
    */

    $takenED = $takenEDQuery->sum('ed');

    /*
    |--------------------------------------------------------------------------
    | Employee Allowed OT
    |--------------------------------------------------------------------------
    */

    $decimal = $employee->ot ?? 0;

    $hours = floor($decimal);

    $minutes = ($decimal - $hours) * 100;

    $totalMinutesAllowed = ($hours * 60) + $minutes;

    /*
    |--------------------------------------------------------------------------
    | Remaining OT
    |--------------------------------------------------------------------------
    */

    $remainingMinutes = max(
        0,
        $totalMinutesAllowed - $takenMinutes
    );

    /*
    |--------------------------------------------------------------------------
    | Convert Minutes Back To HH.MM
    |--------------------------------------------------------------------------
    */

    $remainingHours = floor($remainingMinutes / 60);

    $remainingOTMinutes = $remainingMinutes % 60;

    $overTime = $remainingHours
        + ($remainingOTMinutes / 100);

    /*
    |--------------------------------------------------------------------------
    | Remaining Extra Days
    |--------------------------------------------------------------------------
    */

    $extraDay = max(
        0,
        ($employee->ed ?? 0) - $takenED
    );

    return response()->json([
        'success' => true,

        'employee_id' => $employee->id,

        'ot_hours' => number_format($overTime, 2, '.', ''),

        'extra_days' => $extraDay,
    ]);
}

public function getEmployeeLeaveBalance($employeeId)
{
    try {

        /*
        |--------------------------------------------------------------------------
        | EMPLOYEE
        |--------------------------------------------------------------------------
        */

        $employee = Employee::find($employeeId);

        if (!$employee) {

            return response()->json([
                'success' => false,
                'message' => 'Employee not found.'
            ], 404);
        }


        /*
        |--------------------------------------------------------------------------
        | TAKEN MEDICAL LEAVE
        |--------------------------------------------------------------------------
        |
        | 6  = Medical Leave
        | 11 = Declined
        |
        */

        $takenMLeaves = LeaveRequest::where(
                'user_id',
                $employeeId
            )
            ->where(
                'leave_type',
                6
            )
            ->where(
                'status',
                '!=',
                11
            )
            ->sum('total_days');


        /*
        |--------------------------------------------------------------------------
        | TAKEN CASUAL LEAVE
        |--------------------------------------------------------------------------
        |
        | 7  = Casual Leave
        | 11 = Declined
        |
        */

        $takenCLeaves = LeaveRequest::where(
                'user_id',
                $employeeId
            )
            ->where(
                'leave_type',
                7
            )
            ->where(
                'status',
                '!=',
                11
            )
            ->sum('total_days');


        /*
        |--------------------------------------------------------------------------
        | AVAILABLE MEDICAL LEAVE
        |--------------------------------------------------------------------------
        */

        $medicalLeave =
            ($employee->ml ?? 0) - $takenMLeaves;


        /*
        |--------------------------------------------------------------------------
        | AVAILABLE CASUAL LEAVE
        |--------------------------------------------------------------------------
        */

        $casualLeave =
            ($employee->lwp ?? 0) - $takenCLeaves;


        /*
        |--------------------------------------------------------------------------
        | PREVENT NEGATIVE BALANCE
        |--------------------------------------------------------------------------
        */

        $medicalLeave = max(
            0,
            $medicalLeave
        );

        $casualLeave = max(
            0,
            $casualLeave
        );


        /*
        |--------------------------------------------------------------------------
        | RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'success' => true,

            'employee_id' => $employee->id,

            'medicalLeave' => $medicalLeave,

            'casualLeave' => $casualLeave,

            'takenMedicalLeave' => $takenMLeaves,

            'takenCasualLeave' => $takenCLeaves,

            'medicalLeaveAllocation' => $employee->ml ?? 0,

            'casualLeaveAllocation' => $employee->lwp ?? 0,

        ]);

    } catch (\Throwable $e) {

        Log::error(
            'Employee Leave Balance Error',
            [
                'employee_id' => $employeeId,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]
        );

        return response()->json([

            'success' => false,

            'message' =>
                'Unable to fetch employee leave balance.'

        ], 500);
    }
}


}
