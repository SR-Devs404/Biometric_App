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
public function punch($token)
{
    $outsideAttendance = OutsideAttendance::where(
        'punch_token',
        $token
    )->firstOrFail();

    /*
    |--------------------------------------------------------------------------
    | Validate assignment
    |--------------------------------------------------------------------------
    */

    if ($outsideAttendance->status != 1) {
        abort(403, 'This attendance link is no longer active.');
    }

    /*
    |--------------------------------------------------------------------------
    | Check work date
    |--------------------------------------------------------------------------
    */

    if (
        Carbon::today()->toDateString() !==
        Carbon::parse($outsideAttendance->work_date)->toDateString()
    ) {
        abort(403, 'This attendance link is not valid for today.');
    }

    return view(
        'content.biometric.outsidePunch',
        compact('outsideAttendance')
    );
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
    | Check Rejected
    |--------------------------------------------------------------------------
    */

    if ($outsideAttendance->status === OutsideAttendance::STATUS_REJECTED) {

        return response()->json([
            'success' => false,
            'message' => 'This outside attendance has been rejected.'
        ], 403);
    }


    /*
    |--------------------------------------------------------------------------
    | Check Already Verified
    |--------------------------------------------------------------------------
    |
    | Once admin verifies the attendance, no further punch should happen.
    |
    */

    if ($outsideAttendance->status === OutsideAttendance::STATUS_VERIFIED) {

        return response()->json([
            'success' => false,
            'message' => 'This attendance has already been verified.'
        ], 403);
    }


    /*
    |--------------------------------------------------------------------------
    | Validate Request
    |--------------------------------------------------------------------------
    */

    $request->validate([

        'latitude' => [
            'required',
            'numeric',
            'between:-90,90'
        ],

        'longitude' => [
            'required',
            'numeric',
            'between:-180,180'
        ],

        'accuracy' => [
            'nullable',
            'numeric',
            'min:0'
        ],

        'photo' => [
            'required',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120'
        ],

    ]);


    /*
    |--------------------------------------------------------------------------
    | Determine IN / OUT
    |--------------------------------------------------------------------------
    */

    $punchType = null;


    /*
    |--------------------------------------------------------------------------
    | IN PUNCH
    |--------------------------------------------------------------------------
    |
    | Assignment is waiting for first punch.
    |
    */

    if (
        $outsideAttendance->status ===
        OutsideAttendance::STATUS_ASSIGNED
    ) {

        $punchType = 'IN';

    }


    /*
    |--------------------------------------------------------------------------
    | OUT PUNCH
    |--------------------------------------------------------------------------
    |
    | IN has already been punched.
    |
    */

    elseif (
        $outsideAttendance->status ===
        OutsideAttendance::STATUS_PUNCHED
    ) {

        /*
        |--------------------------------------------------------------------------
        | Make sure IN exists
        |--------------------------------------------------------------------------
        */

        if (empty($outsideAttendance->in_punched_at)) {

            return response()->json([
                'success' => false,
                'message' => 'IN punch is required before OUT punch.'
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | Prevent duplicate OUT
        |--------------------------------------------------------------------------
        */

        if (!empty($outsideAttendance->out_punched_at)) {

            return response()->json([
                'success' => false,
                'message' => 'OUT punch has already been recorded.'
            ], 422);
        }


        $punchType = 'OUT';

    }


    /*
    |--------------------------------------------------------------------------
    | Invalid Status
    |--------------------------------------------------------------------------
    */

    else {

        return response()->json([
            'success' => false,
            'message' => 'This attendance is not available for punching.'
        ], 422);
    }


    /*
    |--------------------------------------------------------------------------
    | Store Photo
    |--------------------------------------------------------------------------
    */

    $photoPath = null;

    if ($request->hasFile('photo')) {

        $photoPath = $request->file('photo')->store(
            'outside-attendance',
            'public'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Current Time
    |--------------------------------------------------------------------------
    */

    $punchedAt = Carbon::now();


    /*
    |--------------------------------------------------------------------------
    | Save IN Punch
    |--------------------------------------------------------------------------
    */

    if ($punchType === 'IN') {

        $outsideAttendance->in_latitude =
            $request->latitude;

        $outsideAttendance->in_longitude =
            $request->longitude;

        $outsideAttendance->in_accuracy =
            $request->accuracy;

        $outsideAttendance->in_photo =
            $photoPath;

        $outsideAttendance->in_punched_at =
            $punchedAt;

        /*
        |--------------------------------------------------------------------------
        | STATUS = 29
        | IN Punched
        |--------------------------------------------------------------------------
        */

        $outsideAttendance->status =
            OutsideAttendance::STATUS_PUNCHED;

        $outsideAttendance->save();


        return response()->json([
            'success' => true,
            'type' => 'IN',
            'status' => OutsideAttendance::STATUS_PUNCHED,
            'message' => 'IN punch recorded successfully.',
            'punched_at' => $punchedAt->format('d-m-Y h:i A'),
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Save OUT Punch
    |--------------------------------------------------------------------------
    */

    if ($punchType === 'OUT') {

        $outsideAttendance->out_latitude =
            $request->latitude;

        $outsideAttendance->out_longitude =
            $request->longitude;

        $outsideAttendance->out_accuracy =
            $request->accuracy;

        $outsideAttendance->out_photo =
            $photoPath;

        $outsideAttendance->out_punched_at =
            $punchedAt;

        /*
        |--------------------------------------------------------------------------
        | STATUS = 32
        | OUT Punched
        |--------------------------------------------------------------------------
        */

        $outsideAttendance->status = 32;

        $outsideAttendance->save();


        return response()->json([
            'success' => true,
            'type' => 'OUT',
            'status' => 32,
            'message' => 'OUT punch recorded successfully.',
            'punched_at' => $punchedAt->format('d-m-Y h:i A'),
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Fallback
    |--------------------------------------------------------------------------
    */

    return response()->json([
        'success' => false,
        'message' => 'Unable to process punch.'
    ], 422);
}


}