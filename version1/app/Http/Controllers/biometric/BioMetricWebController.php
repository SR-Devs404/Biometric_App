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
use App\Services\HikvisionService;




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

    $query = Punch::with(['deviceInfo', 'userInfo:id,name', 'shiftInfo', 'groupInfo'])->orderBy('id', 'desc');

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
public function attendanceList(Request $request){
$menuID = $request->id;

    $device = $request->input('device_id', 0);
    $shift = $request->input('shift_id', 0);
    $group = $request->input('group_id', 0);
    $role = $request->input('role_id', 0);
    $userID = $request->input('user_id', 0);
    $department = $request->input('department_id', 0);
    $statusId = $request->input('status_id', 0);
    $page = $request->input('pageNo', 10);
    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');

    $deviceQuery = Device::query();
    $shiftQuery = Shift::query();
    $groupQuery = Group::query();
    $roleQuery = Role::query();
    $departmentQuery = Department::query();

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

    $query = Attendance::with(['statusInfo','deviceInfo','shiftInfo','roleInfo','groupInfo','departmentInfo','userInfo','updatedByInfo:id,name'])->orderBy('id', 'desc');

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

    if($role != 0){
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

    if ($department != 0) {
        $query->where('department_id', $department);
        
        $totalEmpQuery->where('department', $department);
        
        $presentQuery->where('department_id', $department);
        $absentQuery->where('department_id', $department);
        $mlCountQuery->where('department_id', $department);
        $lwpQuery->where('department_id', $department);
        $speacilQuery->where('department_id', $department);
        $missedPunchQuery->where('department_id', $department);
        $overTimeQuery->where('department_id', $department);

    }

    
    if ($statusId != 0) {
        $query->where('status', $statusId);
    }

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
            $month = (int) $startDate1->format('n'); // 1–12
            $year = (int) $startDate1->format('Y');

            if (!in_array($month, $months)) {
                $months[] = $month;
            }

            if (!in_array($year, $years)) {
                $years[] = $year;
            }

            $startDate1->addMonth();
        }



        $query->whereBetween("att_date", [$startDate, $endDate]);

        $presentQuery->whereBetween("att_date", [$startDate, $endDate]);
            $absentQuery->whereBetween("att_date", [$startDate, $endDate]);
            $mlCountQuery->whereBetween("att_date", [$startDate, $endDate]);
            $lwpQuery->whereBetween("att_date", [$startDate, $endDate]);
            $speacilQuery->whereBetween("att_date", [$startDate, $endDate]);
            $missedPunchQuery->whereBetween("att_date", [$startDate, $endDate]);
            $overTimeQuery->whereBetween("att_date", [$startDate, $endDate]);


        $daysInMonth = $startDate2->diffInDays($endDate2) + 1;

        $leaveCount = $leaveDayQuery
            ->whereIn('month', $months)
            ->whereIn('year', $years);
    }
}

    else{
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
            $leaveDayQuery->where('month', $currentMonth)->where('year',$currentYear);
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

    $attendanceList = $query->paginate($page)->appends($request->query());


    $devices = $deviceQuery->where('status', 1)->get();
    $shifts = $shiftQuery->where('status', 1)->get();
    $groups = $groupQuery->where('status', 1)->get();
    $roles = $roleQuery->where('status', 1)->get();
    $departments = $departmentQuery->where('status', 1)->get();
    $users = $totalEmpQuery->where('status', 1)->get();

    $statusList = $this->status($menuID,[0]);

    $totalEmp = $totalEmpQuery->where('status', 1)->count();
    $present = $presentQuery->whereIn('status',[4,5])->count();
    $absent = $absentQuery->where('status', 3)->count();
    $mlCount = $mlCountQuery->where('status', 6)->count();
    $lwp = $lwpQuery->where('status', 7)->count();
    $speacil = $speacilQuery->where('status', 8)->count();
    $missedPunch = $missedPunchQuery->sum('missed_punch');
    $overTime = $overTimeQuery->where('status', 13)->count();
    $leaveDay = $leaveDayQuery->count(); 
    $workDay = $daysInMonth - $leaveDay;

    return view('content.biometric.attendance', compact(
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
    ));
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

public function leaveRequestList(Request $request){

   $user = Auth::user();
   
   if($user->role_id == 4){
    return $this->leaveRequestListEmployee($request);
   }
   else{
   return $this->leaveRequestListAdmin($request);
   }

}

public function leaveRequestListAdmin($request){
$menuID = $request->id;
$user = Auth::user();

    $userID = $request->input('user_id',0);
    $leaveType = $request->input('leave_type_f', 0);
    $statusId = $request->input('status_id', 0);
    $deviceId = $request->input('device_id', 0);
    $groupId = $request->input('group_id', 0);
    $roleId = $request->input('role_id', 0);
    $departmentId = $request->input('department_id', 0);
    $shiftId = $request->input('shift_id', 0);
    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');


    $totalCountQuery = LeaveRequest::query();
    $approvedCountQuery = LeaveRequest::query();
    $waitngApprovalCountQuery = LeaveRequest::query();
    $declinedQuery = LeaveRequest::query();

    $query = LeaveRequest::with(['statusInfo','userInfo', 'leaveTypeInfo', 'createdByInfo:id,name','updatedByInfo:id,name'])->orderBy('id', 'desc');

    if ($leaveType != 0) {
        $query->where('leave_type', $leaveType);

        $totalCountQuery->where('leave_type', $leaveType);
        $approvedCountQuery->where('leave_type', $leaveType);
        $waitngApprovalCountQuery->where('leave_type', $leaveType);
        $declinedQuery->where('leave_type', $leaveType);

    }

    if($deviceId != 0){

        $employeeDEV = Employee::where('device_id', $deviceId)->pluck('id')->toArray();

        $query->whereIn('user_id', $employeeDEV);

        $totalCountQuery->whereIn('user_id', $employeeDEV);
        $approvedCountQuery->whereIn('user_id', $employeeDEV);
        $waitngApprovalCountQuery->whereIn('user_id', $employeeDEV);
        $declinedQuery->whereIn('user_id', $employeeDEV);
    }

    if($groupId != 0){

        $employeeGRP = Employee::where('group_id', $groupId)->pluck('id')->toArray();

        $query->whereIn('user_id', $employeeGRP);

        $totalCountQuery->whereIn('user_id', $employeeGRP);
        $approvedCountQuery->whereIn('user_id', $employeeGRP);
        $waitngApprovalCountQuery->whereIn('user_id', $employeeGRP);
        $declinedQuery->whereIn('user_id', $employeeGRP);
    }

    if($roleId != 0){

        $employeeROL = Employee::where('role_id', $roleId)->pluck('id')->toArray();

        $query->whereIn('user_id', $employeeROL);

        $totalCountQuery->whereIn('user_id', $employeeROL);
        $approvedCountQuery->whereIn('user_id', $employeeROL);
        $waitngApprovalCountQuery->whereIn('user_id', $employeeROL);
        $declinedQuery->whereIn('user_id', $employeeROL);
    }

    if($departmentId != 0){

        $employeeDEP = Employee::where('department', $departmentId)->pluck('id')->toArray();

        $query->whereIn('user_id', $employeeDEP);

        $totalCountQuery->whereIn('user_id', $employeeDEP);
        $approvedCountQuery->whereIn('user_id', $employeeDEP);
        $waitngApprovalCountQuery->whereIn('user_id', $employeeDEP);
        $declinedQuery->whereIn('user_id', $employeeDEP);
    }

    if($shiftId != 0){

        $employeeSHF = Employee::where('shift_id', $shiftId)->pluck('id')->toArray();

        $query->whereIn('user_id', $employeeSHF);

        $totalCountQuery->whereIn('user_id', $employeeSHF);
        $approvedCountQuery->whereIn('user_id', $employeeSHF);
        $waitngApprovalCountQuery->whereIn('user_id', $employeeSHF);
        $declinedQuery->whereIn('user_id', $employeeSHF);
    }


    if($userID != 0){
        $query->where('user_id', $userID);

        $totalCountQuery->where('user_id', $userID);
        $approvedCountQuery->where('user_id', $userID);
        $waitngApprovalCountQuery->where('user_id', $userID);
        $declinedQuery->where('user_id', $userID);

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

            $totalCountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            $approvedCountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            $waitngApprovalCountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            $declinedQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);

        }
    } 

    if (!empty($search)) {
        $query->where(function ($query) use ($search) {
            $query->where('note', 'LIKE', "%{$search}%")
                  ->orWhere('reason', 'LIKE', "%{$search}%")
                ->orWhereHas('statusInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('leaveTypeInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('userInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                    $q->where('employee_code', 'LIKE', "%{$search}%");
                });
                
        });
    }

    $leaveRquestList = $query->paginate(10)->appends($request->query());


    $totalCount = $totalCountQuery->count();
    $approvedCount = $approvedCountQuery->where('status',9)->count();
    $waitngApprovalCount = $waitngApprovalCountQuery->where('status',10)->count();
    $declined = $declinedQuery->where('status',11)->count();

    $users = Employee::all();
    $statusList = $this->status($menuID,[0]);
    $leaveTypes = Status::whereIn('id',[6,7])->get();
    $roles = Role::all();
    $devices = Device::all();
    $departments = Department::all();
    $shifts = Shift::all();
    $groups = Group::all();

   
        $employee = Employee::find($user->emp_id);
        $takenMLeaves = LeaveRequest::where('leave_type',6)->whereNot('status',11)->sum('total_days');
        $takenCLeaves = LeaveRequest::where('leave_type', 7)->whereNot('status',11)->sum('total_days');

        $medicalLeave = $employee->ml ?? 0 - $takenMLeaves;
        $casualLeave = $employee->lwp ?? 0 - $takenCLeaves;
     


    return view('content.biometric.leaveRequest', compact(
        'leaveRquestList',
        'totalCount',
        'approvedCount',
        'waitngApprovalCount',
        'declined',
        'statusList',
        'leaveTypes',
        'users',
        'roles',
        'devices',
        'departments',
        'groups',
        'medicalLeave',
        'casualLeave',
        'shifts',
    ));
}


public function leaveRequestListEmployee($request){
$menuID = $request->id;
$user = Auth::user();

    $leaveType = $request->input('leave_type_f', 0);
    $statusId = $request->input('status_id', 0);
    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');


    $totalCountQuery = LeaveRequest::query();
    $approvedCountQuery = LeaveRequest::query();
    $waitngApprovalCountQuery = LeaveRequest::query();
    $declinedQuery = LeaveRequest::query();

    $query = LeaveRequest::with(['statusInfo','userInfo', 'leaveTypeInfo', 'createdByInfo:id,name','updatedByInfo:id,name'])->where('user_id', $user->emp_id)->orderBy('id', 'desc');

    if ($leaveType != 0) {
        $query->where('leave_type', $leaveType);

        $totalCountQuery->where('leave_type', $leaveType);
        $approvedCountQuery->where('leave_type', $leaveType);
        $waitngApprovalCountQuery->where('leave_type', $leaveType);
        $declinedQuery->where('leave_type', $leaveType);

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

            $totalCountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            $approvedCountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            $waitngApprovalCountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            $declinedQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);

        }
    } 

    if (!empty($search)) {
        $query->where(function ($query) use ($search) {
            $query->where('note', 'LIKE', "%{$search}%")
                  ->orWhere('reason', 'LIKE', "%{$search}%")
                ->orWhereHas('statusInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('leaveTypeInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('userInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                });
                
        });
    }

    $leaveRquestList = $query->paginate(10)->appends($request->query());


    $totalCount = $totalCountQuery->count();
    $approvedCount = $approvedCountQuery->where('status',9)->count();
    $waitngApprovalCount = $waitngApprovalCountQuery->where('status',10)->count();
    $declined = $declinedQuery->where('status',11)->count();

    $statusList = $this->status($menuID,[0]);
    $leaveTypes = Status::whereIn('id',[6,7])->get();

   
        $employee = Employee::find($user->emp_id);
        $takenMLeaves = LeaveRequest::where('leave_type',6)->whereNot('status',11)->sum('total_days');
        $takenCLeaves = LeaveRequest::where('leave_type', 7)->whereNot('status',11)->sum('total_days');

        $medicalLeave = $employee->ml ?? 0 - $takenMLeaves;
        $casualLeave = $employee->lwp ?? 0 - $takenCLeaves;
     


    return view('content.biometric.leaveRequestEmployee', compact(
        'leaveRquestList',
        'totalCount',
        'approvedCount',
        'waitngApprovalCount',
        'declined',
        'statusList',
        'leaveTypes',
        'medicalLeave',
        'casualLeave',
    ));
}

public function leaveRequestEmployeeCreate(Request $request){

    $request->validate([
        'leave_from' => 'required|date', 
        'leave_to' => 'required|date',
        'reason' => 'required|string',
        'leave_type' => 'required|integer',
        'note' => 'required|string',       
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

        // Create new Gst entry in the Gst table
        $leaveRequest = LeaveRequest::create([
            'leave_from' => $request->leave_from,            
            'leave_to' => $request->leave_to,
            'reason' => $request->reason,
            'leave_type' => $request->leave_type,
            'note' => $request->note,
            'total_days' => $totalDays,
            'user_id' => $user->emp_id,
            'created_by' => $user->id,
            'status' => 10,
        ]);

        
        DB::commit();

        return response()->json(['success' => true, 'message' => 'Request created successfully!'], 200);

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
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

public function leaveRequestStatusUpdate(Request $request){
try {
            DB::beginTransaction();
    
            $id = $request->id;
        
            $leaveRequest = LeaveRequest::find($id);
         
        
            if ($leaveRequest) {
             
                $leaveRequest->status = $request->status;
                $leaveRequest->save();
    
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

public function otRequestList(Request $request){

    $user = Auth::user();
   
   if($user->role_id == 4){
    return $this->otListEmployee($request);
   }
   else{
   return $this->otListAdmin($request);
   }

}

public function otListAdmin($request){
$menuID = $request->id;
$user = Auth::user();

    $userID = $request->input('user_id',0);
    $otType = $request->input('ot_type_f', 0);
    $statusId = $request->input('status_id', 0);
    $deviceId = $request->input('device_id', 0);
    $groupId = $request->input('group_id', 0);
    $roleId = $request->input('role_id', 0);
    $departmentId = $request->input('department_id', 0);
    $shiftId = $request->input('shift_id', 0);
    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');

    $totalCountQuery = OvertimeRequest::query();
    $approvedCountQuery = OvertimeRequest::query();
    $waitngApprovalCountQuery = OvertimeRequest::query();
    $declinedQuery = OvertimeRequest::query();

    $query = OvertimeRequest::with(['statusInfo','userInfo', 'otTypeInfo', 'createdByInfo:id,name','updatedByInfo:id,name'])->orderBy('id', 'desc');

    if ($otType != 0) {
        $query->where('ot_type', $otType);

        $totalCountQuery->where('ot_type', $otType);
        $approvedCountQuery->where('ot_type', $otType);
        $waitngApprovalCountQuery->where('ot_type', $otType);
        $declinedQuery->where('ot_type', $otType);

    }


    if($deviceId != 0){

        $employeeDEV = Employee::where('device_id', $deviceId)->pluck('id')->toArray();

        $query->whereIn('user_id', $employeeDEV);

        $totalCountQuery->whereIn('user_id', $employeeDEV);
        $approvedCountQuery->whereIn('user_id', $employeeDEV);
        $waitngApprovalCountQuery->whereIn('user_id', $employeeDEV);
        $declinedQuery->whereIn('user_id', $employeeDEV);
    }

    if($groupId != 0){

        $employeeGRP = Employee::where('group_id', $groupId)->pluck('id')->toArray();

        $query->whereIn('user_id', $employeeGRP);

        $totalCountQuery->whereIn('user_id', $employeeGRP);
        $approvedCountQuery->whereIn('user_id', $employeeGRP);
        $waitngApprovalCountQuery->whereIn('user_id', $employeeGRP);
        $declinedQuery->whereIn('user_id', $employeeGRP);
    }

    if($roleId != 0){

        $employeeROL = Employee::where('role_id', $roleId)->pluck('id')->toArray();

        $query->whereIn('user_id', $employeeROL);

        $totalCountQuery->whereIn('user_id', $employeeROL);
        $approvedCountQuery->whereIn('user_id', $employeeROL);
        $waitngApprovalCountQuery->whereIn('user_id', $employeeROL);
        $declinedQuery->whereIn('user_id', $employeeROL);
    }

    if($departmentId != 0){

        $employeeDEP = Employee::where('department', $departmentId)->pluck('id')->toArray();

        $query->whereIn('user_id', $employeeDEP);

        $totalCountQuery->whereIn('user_id', $employeeDEP);
        $approvedCountQuery->whereIn('user_id', $employeeDEP);
        $waitngApprovalCountQuery->whereIn('user_id', $employeeDEP);
        $declinedQuery->whereIn('user_id', $employeeDEP);
    }

    if($shiftId != 0){

        $employeeSHF = Employee::where('shift_id', $shiftId)->pluck('id')->toArray();

        $query->whereIn('user_id', $employeeSHF);

        $totalCountQuery->whereIn('user_id', $employeeSHF);
        $approvedCountQuery->whereIn('user_id', $employeeSHF);
        $waitngApprovalCountQuery->whereIn('user_id', $employeeSHF);
        $declinedQuery->whereIn('user_id', $employeeSHF);
    }


    if($userID != 0){
        $query->where('user_id', $userID);

        $totalCountQuery->where('user_id', $userID);
        $approvedCountQuery->where('user_id', $userID);
        $waitngApprovalCountQuery->where('user_id', $userID);
        $declinedQuery->where('user_id', $userID);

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

            $totalCountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            $approvedCountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            $waitngApprovalCountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            $declinedQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);

        }
    } 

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
                    $q->where('name', 'LIKE', "%{$search}%");
                    $q->where('employee_code', 'LIKE', "%{$search}%");
                });
                
        });
    }

    $otRquestList = $query->paginate(10)->appends($request->query());


    $totalCount = $totalCountQuery->count();
    $approvedCount = $approvedCountQuery->where('status',14)->count();
    $waitngApprovalCount = $waitngApprovalCountQuery->where('status',15)->count();
    $declined = $declinedQuery->where('status',16)->count();

    $statusList = $this->status($menuID,[0]);
    $otTypes = Status::whereIn('id',[12,13])->get();      
    $users = Employee::all();
    $roles = Role::all();
    $devices = Device::all();
    $departments = Department::all();
    $shifts = Shift::all();
    $groups = Group::all();

    $employee = Employee::find($user->emp_id);
        $takenMinutes = OvertimeRequest::where('ot_type',13)
                        ->whereNot('status',14)
                        ->get()
                        ->sum(function ($item) {
                            $time = explode(':', $item->total_hours); // ["01","45","00"]
                            return ((int)$time[0] * 60) + (int)$time[1];
                        });

        $takenED = OvertimeRequest::where('ot_type', 12)->whereNot('status',14)->sum('ed');

        $decimal = $employee->ot ?? 0;
        $hours = floor($decimal); // 2
        $minutes = ($decimal - $hours) * 100; // 30
        $totalMinutesAllowed = ($hours * 60) + $minutes; // 150

        $remainingMinutes = $totalMinutesAllowed - $takenMinutes;
        $overTime = floor($remainingMinutes / 60) + (($remainingMinutes % 60) / 100);
        $extraDay = $employee->ed ?? 0 - $takenED;
    



    return view('content.biometric.overTime', compact(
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
        'shifts',
    ));
}


public function otListEmployee($request){
$menuID = $request->id;
$user = Auth::user();

    $otType = $request->input('ot_type_f', 0);
    $statusId = $request->input('status_id', 0);
    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');


    $totalCountQuery = OvertimeRequest::query();
    $approvedCountQuery = OvertimeRequest::query();
    $waitngApprovalCountQuery = OvertimeRequest::query();
    $declinedQuery = OvertimeRequest::query();

    $query = OvertimeRequest::with(['statusInfo','userInfo', 'otTypeInfo', 'createdByInfo:id,name','updatedByInfo:id,name'])->where('user_id', $user->emp_id)->orderBy('id', 'desc');

    if ($otType != 0) {
        $query->where('ot_type', $otType);

        $totalCountQuery->where('ot_type', $otType);
        $approvedCountQuery->where('ot_type', $otType);
        $waitngApprovalCountQuery->where('ot_type', $otType);
        $declinedQuery->where('ot_type', $otType);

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

            $totalCountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            $approvedCountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            $waitngApprovalCountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            $declinedQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);

        }
    } 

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
                    $q->where('name', 'LIKE', "%{$search}%");
                });
                
        });
    }

    $otRquestList = $query->paginate(10)->appends($request->query());


    $totalCount = $totalCountQuery->count();
    $approvedCount = $approvedCountQuery->where('status',14)->count();
    $waitngApprovalCount = $waitngApprovalCountQuery->where('status',15)->count();
    $declined = $declinedQuery->where('status',16)->count();

    $statusList = $this->status($menuID,[0]);
    $otTypes = Status::whereIn('id',[12,13])->get();

   
        $employee = Employee::find($user->emp_id);
        $takenMinutes = OvertimeRequest::where('ot_type',13)
                        ->whereNot('status',14)
                        ->get()
                        ->sum(function ($item) {
                            $time = explode(':', $item->total_hours); // ["01","45","00"]
                            return ((int)$time[0] * 60) + (int)$time[1];
                        });

        $takenED = OvertimeRequest::where('ot_type', 12)->whereNot('status',14)->sum('ed');

        $decimal = $employee->ot ?? 0;
        $hours = floor($decimal); // 2
        $minutes = ($decimal - $hours) * 100; // 30
        $totalMinutesAllowed = ($hours * 60) + $minutes; // 150

        $remainingMinutes = $totalMinutesAllowed - $takenMinutes;
        $overTime = floor($remainingMinutes / 60) + (($remainingMinutes % 60) / 100);
        $extraDay = $employee->ed ?? 0 - $takenED;
     


    return view('content.biometric.overTimeEmployee', compact(
        'otRquestList',
        'totalCount',
        'approvedCount',
        'waitngApprovalCount',
        'declined',
        'statusList',
        'otTypes',
        'overTime',
        'extraDay',
    ));
}

public function otRequestCreate(Request $request){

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
        $otRequest = OvertimeRequest::create([
            'over_time_from' => $request->over_time_from,            
            'over_time_to' => $request->over_time_to,
            'ot_date' => $request->ot_date,
            'ot_type' => $request->ot_type,
            'ed' => $ed,
            'total_hours' => $totalHours,
            'user_id' => $user->emp_id,
            'created_by' => $user->id,
            'status' => 15,
        ]);

        
        DB::commit();

        return response()->json(['success' => true, 'message' => 'Request created successfully!'], 200);

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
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

public function otStatusUpdate(Request $request){
try {
            DB::beginTransaction();
    
            $id = $request->id;
        
            $otRequest = OvertimeRequest::find($id);
         
        
            if ($otRequest) {
             
                $otRequest->status = $request->status;
                $otRequest->save();
    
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

}
