<?php

namespace App\Http\Controllers\biometric;
use App\Http\Controllers\Controller;

use App\Models\Employee;
use App\Models\OutsideAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\OutsideAttendancePunchMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

use Carbon\Carbon;

class OutsideAttendanceController extends Controller
{
    /**
     * Show outside attendance assignment form
     */
    public function outsideAttendanceList(Request $request)
{
    $menuID = $request->id;

   
    $statusId = $request->input('status_id', 0);
    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');

    $query = OutsideAttendance::with([
        'statusInfo',
        'createdByInfo:id,name',
        'updatedByInfo:id,name'
    ])->orderBy('id', 'desc');

    
    // Status Filter
    if ($statusId != 0) {
        $query->where('status', $statusId);
    }

    // Date Filter
    if (!empty($filterDateRange)) {

        $dates = explode(' to ', $filterDateRange);

        if (count($dates) == 2) {

            $startDate = $dates[0];
            $endDate = $dates[1];

            $query->whereBetween(
                DB::raw('DATE(created_at)'),
                [$startDate, $endDate]
            );
        }
    }

    // Search
    if (!empty($search)) {

        $query->where(function ($query) use ($search) {

            $query->where('email', 'LIKE', "%{$search}%")                 
                  ->orWhereHas('statusInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                  })
                   ->orWhereHas('employee', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                  });;
        });
    }

    $outsideAttendances = $query->paginate(10)->appends($request->query());

    // Dashboard Counts
    $totalCount = OutsideAttendance::count();

    $activeCount = OutsideAttendance::where('status', 28)->count();

    $inactiveCount = OutsideAttendance::where('status', 30)->count();

    // Status List
    $statusList = $this->status($menuID, [0]);
     $employees = Employee::where('status', 1)->get();

    return view(
        'content.biometric.outsideAttendance',
        compact(
            'totalCount',
            'activeCount',
            'inactiveCount',
            'outsideAttendances',
            'statusList',
            'employees'
        )
    );
}

    
    /**
     * Save assignment and send email
     */

public function store(Request $request)
{
 //   dd($request);
    $request->validate([
        'employeeTest_id' => 'required|integer|exists:employees,id',
        'email' => 'required|email|max:255',
        'location_name' => 'required|string|max:255',
        'address' => 'required|string',
        'work_date' => 'required|date',
        'start_time' => 'nullable',
        'end_time' => 'nullable',
        'reason' => 'nullable|string',
    ]);

    $employee = Employee::findOrFail($request->employeeTest_id);

    /*
    |--------------------------------------------------------------------------
    | Generate secure token
    |--------------------------------------------------------------------------
    */

    $token = Str::random(64);

    /*
    |--------------------------------------------------------------------------
    | Create outside attendance assignment
    |--------------------------------------------------------------------------
    */

    $outsideAttendance = OutsideAttendance::create([
        'employee_id' => $employee->id,

        // Direct email entered by admin
        'email' => $request->email,

        'location_name' => $request->location_name,
        'address' => $request->address,

        'work_date' => $request->work_date,

        'start_time' => $request->start_time,
        'end_time' => $request->end_time,

        'reason' => $request->reason,

        'punch_token' => $token,

        'status' => 28,

        'created_by' => auth()->id(),
    ]);

    /*
    |--------------------------------------------------------------------------
    | Send Punch Link
    |--------------------------------------------------------------------------
    */

    Mail::to($request->email)
        ->send(new OutsideAttendancePunchMail($outsideAttendance));

    return response()->json([
        'success' => true,
        'message' => 'Outside attendance assigned and punch link sent successfully.',
    ]);
}




    /**
 * Show employee punch page
 */
public function outpunch($token)
{
    // 1. Find record or throw a clean 404 if token is altered
    $outsideAttendance = OutsideAttendance::where('punch_token', $token)->firstOrFail();

    /*
    |--------------------------------------------------------------------------
    | Validate Workflow Status Boundaries
    |--------------------------------------------------------------------------
    */
    $status = (int) $outsideAttendance->status;

    // If already fully completed (32 = OUT Punched)
    if ($status === 32) {
        abort(403, 'This attendance log has already been fully completed today.');
    }

    // If rejected (31) or already verified by HR (30)
    if (in_array($status, [30, 31])) {
        abort(403, 'This attendance link is closed or has already been verified.');
    }

    // Secure Check: Ensure it is currently in an allowed punchable state (28 or 29)
    if (!in_array($status, [28, 29])) {
        abort(403, 'This attendance link is no longer active.');
    }

    /*
    |--------------------------------------------------------------------------
    | Check Work Date Validity
    |--------------------------------------------------------------------------
    */
    if (Carbon::today()->toDateString() !== Carbon::parse($outsideAttendance->work_date)->toDateString()) {
        abort(403, 'This attendance link is not valid for today.');
    }

    // 2. Safely render view if all hardware conditions clear out
    return view('content.biometric.outsidePunch', [
        'outsideAttendance' => $outsideAttendance,
        'submitUrl' => url()->current(), // unchanged behavior — same token URL
    ]);
}
/**
 * Employee IN / OUT Punch
 *
 * Same link is used for both IN and OUT.
 *
 * Status:
 * 28 = Assigned
 * 29 = IN Punched
 * 30 = Verified
 * 31 = Rejected
 * 32 = OUT Punched
 */
    /**
     * Process asynchronous In/Out punch data transmission.
     */
public function submitPunch(Request $request, $token)
{
    /*
    |--------------------------------------------------------------------------
    | Find Assignment
    |--------------------------------------------------------------------------
    */
    $outsideAttendance = OutsideAttendance::where(
        'punch_token',
        $token
    )->first();

    if (!$outsideAttendance) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid or expired punch link.'
        ], 404);
    }

    /*
    |--------------------------------------------------------------------------
    | Check Work Date
    |--------------------------------------------------------------------------
    */
    if (
        Carbon::today()->toDateString() !==
        Carbon::parse($outsideAttendance->work_date)->toDateString()
    ) {
        return response()->json([
            'success' => false,
            'message' => 'This attendance link is not valid today.'
        ], 403);
    }

    /*
    |--------------------------------------------------------------------------
    | Check Status Boundaries (Rejected / Verified)
    |--------------------------------------------------------------------------
    */
    if ((int)$outsideAttendance->status === 31) { // 31 = STATUS_REJECTED
        return response()->json([
            'success' => false,
            'message' => 'This outside attendance has been rejected.'
        ], 403);
    }

    if ((int)$outsideAttendance->status === 30) { // 30 = STATUS_VERIFIED
        return response()->json([
            'success' => false,
            'message' => 'This attendance has already been verified.'
        ], 403);
    }

    /*
    |--------------------------------------------------------------------------
    | Validate Request Payload Constraints
    |--------------------------------------------------------------------------
    */
    $request->validate([
        'latitude'  => ['required', 'numeric', 'between:-90,90'],
        'longitude' => ['required', 'numeric', 'between:-180,180'],
        'accuracy'  => ['nullable', 'numeric', 'min:0'],
        'image'     => ['required', 'string'], 
    ]);

    /*
    |--------------------------------------------------------------------------
    | Determine IN / OUT Stage
    |--------------------------------------------------------------------------
    */
    $punchType = null;
    $directionType = 1; // Default 1 = In
    $directionStr  = 'In';

    if ((int)$outsideAttendance->status === 28) { // 28 = STATUS_ASSIGNED
        $punchType = 'IN';
        $directionType = 1;
        $directionStr  = 'In';
    } 
    elseif ((int)$outsideAttendance->status === 29) { // 29 = STATUS_PUNCHED (IN completed)
        if (empty($outsideAttendance->in_punched_at)) {
            return response()->json([
                'success' => false,
                'message' => 'IN punch is required before OUT punch.'
            ], 422);
        }

        if (!empty($outsideAttendance->out_punched_at)) {
            return response()->json([
                'success' => false,
                'message' => 'OUT punch has already been recorded.'
            ], 422);
        }

        $punchType = 'OUT';
        $directionType = 0; // 0 = Out
        $directionStr  = 'Out';
    } 
    else {
        return response()->json([
            'success' => false,
            'message' => 'This attendance is not available for punching.'
        ], 422);
    }

    /*
    |--------------------------------------------------------------------------
    | BASE64 DECODER & FILE STORAGE DISK INTERFACE
    |--------------------------------------------------------------------------
    */
    $photoPath = null;
    $base64Image = $request->input('image');

    try {
        if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $matches)) {
            $extension = strtolower($matches[1]); 
            $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);

            $imageBinary = base64_decode($base64Image);
            if ($imageBinary === false) {
                return response()->json(['success' => false, 'message' => 'Image decode sequence failed.'], 422);
            }

            $fileName = 'outside-attendance/' . $token . '_' . strtolower($punchType) . '_' . time() . '.' . $extension;
            \Illuminate\Support\Facades\Storage::disk('public')->put($fileName, $imageBinary);
            $photoPath = $fileName; 
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid picture signature framework format.'], 422);
        }
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Failed to write snapshot block to disk storage.'], 500);
    }

    /*
    |--------------------------------------------------------------------------
    | Commit Transaction State Changes Natively
    |--------------------------------------------------------------------------
    */
    $punchedAt = Carbon::now('Asia/Kolkata');
    $dbFormatTime = $punchedAt->toDateTimeString();

    // Fetch employee data structure context directly to pass into the punches table
    $employee = DB::table('employees')
        ->where('id', $outsideAttendance->employee_id)
        ->first();

    if (!$employee) {
        return response()->json(['success' => false, 'message' => 'Associated employee profile mapping missing.'], 422);
    }

    // Generate a clean pseudo unique tracking identity reference block for auid checks
    $generatedSerialNo = rand(100000, 999999);

    if ($punchType === 'IN') {
        $outsideAttendance->in_latitude   = $request->latitude;
        $outsideAttendance->in_longitude  = $request->longitude;
        $outsideAttendance->in_accuracy   = $request->accuracy;
        $outsideAttendance->in_photo      = $photoPath;
        $outsideAttendance->in_punched_at = $punchedAt;
        $outsideAttendance->status        = 29; 
        $outsideAttendance->save();

        /*
        |--------------------------------------------------------------------------
        | CORE PUNCHES LEDGER AUTO-INSERTION PASSTHROUGH (IN STAMP)
        |--------------------------------------------------------------------------
        */
       DB::table('punches')->insert([
            'device_id'     => 0, // 0 tracks mobile/outside entries cleanly
            'auid'          => $generatedSerialNo,
            'serial_no'     => $generatedSerialNo,
            'user_id'       => (int) $employee->id,
            'employee_code' => (string) $employee->employee_code,
            'employee_id'   => (int) $employee->id,
            'punch_date'    => $dbFormatTime,
            'status'        => 1,
            'punch'         => 1,
            'verify_mode'   => 'mobile_gps_photo',
            'punch_type'    => 'web', // Enum tracker mapping column
            'remarks'       => 'Logged via Mobile Outside Attendance Web Engine Link',
            'created_at'    => Carbon::now('Asia/Kolkata'),
            'updated_at'    => null,
            'c1'            => (int) $directionType, // 1 = In
            'c2'            => (string) $directionStr, // "In"
            'processed'     => 0,
            'shift_id'      => (int) ($employee->shift_id ?? 1),
            'group_id'      => (int) ($employee->group_id ?? 1)
        ]);

        // Trigger dynamic attendance calculation hook engine if class available
        if (class_exists(\App\Services\AttendanceService::class)) {
            try {
                app(\App\Services\AttendanceService::class)->updateAttendanceAfterPunch($employee, $dbFormatTime);
            } catch (\Throwable $attEx) {
                // Fail silently to safeguard submission response layout context returns
            }
        }

        return response()->json([
            'success'    => true,
            'type'       => 'IN',
            'status'     => 29,
            'message'    => 'IN punch recorded successfully and ledger synchronized.',
            'punched_at' => $punchedAt->format('d-m-Y h:i A'),
        ]);
    }

    if ($punchType === 'OUT') {
        $outsideAttendance->out_latitude   = $request->latitude;
        $outsideAttendance->out_longitude  = $request->longitude;
        $outsideAttendance->out_accuracy   = $request->accuracy;
        $outsideAttendance->out_photo      = $photoPath;
        $outsideAttendance->out_punched_at = $punchedAt;
        $outsideAttendance->status         = 32; 
        $outsideAttendance->save();

        /*
        |--------------------------------------------------------------------------
        | CORE PUNCHES LEDGER AUTO-INSERTION PASSTHROUGH (OUT STAMP)
        |--------------------------------------------------------------------------
        */
        DB::table('punches')->insert([
            'device_id'     => 0, 
            'auid'          => $generatedSerialNo,
            'serial_no'     => $generatedSerialNo,
            'user_id'       => (int) $employee->id,
            'employee_code' => (string) $employee->employee_code,
            'employee_id'   => (int) $employee->id,
            'punch_date'    => $dbFormatTime,
            'status'        => 1,
            'punch'         => 1,
            'verify_mode'   => 'mobile_gps_photo',
            'punch_type'    => 'web',
            'remarks'       => 'Logged via Mobile Outside Attendance Web Engine Link',
            'created_at'    => Carbon::now('Asia/Kolkata'),
            'updated_at'    => null,
            'c1'            => (int) $directionType, // 0 = Out
            'c2'            => (string) $directionStr, // "Out"
            'processed'     => 0,
            'shift_id'      => (int) ($employee->shift_id ?? 1),
            'group_id'      => (int) ($employee->group_id ?? 1)
        ]);

if (class_exists(\App\Services\AttendanceService::class)) {
    try {app(\App\Services\AttendanceService::class)->updateAttendanceAfterPunch($employee, $dbFormatTime);
    } 
    catch (\Throwable $attEx) {
        
    }
    }return response()->json(['success'    => true,'type'       => 'OUT','status'     => 32,'message'    => 'OUT punch recorded successfully and ledger synchronized.','punched_at' => $punchedAt->format('d-m-Y h:i A'),]);}return response()->json(['success' => false, 'message' => 'Execution context failure.'], 500);}

     /**
 * Verify Outside Attendance
 */
public function verify(Request $request)
{
    try {
 
    $id = $request->outside_attendance_id;

        $outsideAttendance = OutsideAttendance::findOrFail($id);

        // Only completed OUT attendance can be verified
        if ((int) $outsideAttendance->status !== 32) {
            return response()->json([
                'success' => false,
                'message' => 'Only completed OUT attendance can be verified.'
            ], 422);
        }

        // Already verified
        if ((int) $outsideAttendance->status === 30) {
            return response()->json([
                'success' => false,
                'message' => 'This attendance is already verified.'
            ], 422);
        }

        $outsideAttendance->status = 30;

        // If your table has updated_by
        if (Schema::hasColumn('outside_attendance', 'updated_by')) {
            $outsideAttendance->updated_by = auth()->id();
        }

        $outsideAttendance->updated_at = Carbon::now('Asia/Kolkata');

        $outsideAttendance->save();

        return response()->json([
            'success' => true,
            'message' => 'Outside attendance verified successfully.',
            'status' => 30
        ]);

    } catch (\Throwable $e) {

        Log::error('Outside Attendance Verification Failed', [
            'id' => $id,
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Unable to verify attendance.'
        ], 500);
    }
}
    }
