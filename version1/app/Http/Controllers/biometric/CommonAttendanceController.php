<?php

namespace App\Http\Controllers\biometric;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\OutsideAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CommonAttendanceController extends Controller
{
    /**
     * Employee selection screen — only menu this login sees
     */
    public function index()
    {
        $employees = Employee::where('status', 1)->get();

        return view('content.biometric.commonAttendanceSelect', compact('employees'));
    }

    /**
     * Find or create today's record for the selected employee,
     * then redirect into the shared punch screen
     */
    public function start(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|integer|exists:employees,id',
        ]);

        $today = Carbon::today()->toDateString();

        $record = OutsideAttendance::where('employee_id', $request->employee_id)
            ->whereDate('work_date', $today)
            ->first();

        if (!$record) {
            $record = OutsideAttendance::create([
                'employee_id'   => $request->employee_id,
                'work_date'     => $today,
                'location_name' => 'Common Login Entry',
                'address'       => 'Captured via device GPS',
                'status'        => 28,
                'created_by'    => auth()->id(),
                'punch_token'   => null,
            ]);
        }

        $status = (int) $record->status;

        if (in_array($status, [30, 31, 32])) {
            return back()->with('error', 'Attendance for this employee is already completed/closed for today.');
        }

        return redirect()->route('commonAttendance.punch', $record->id);
    }

    /**
     * Show the shared punch screen (same blade as the token flow)
     */
    public function punchScreen($id)
    {
        $outsideAttendance = OutsideAttendance::with('employee')->findOrFail($id);

        $status = (int) $outsideAttendance->status;

        if (in_array($status, [30, 31, 32])) {
            abort(403, 'Attendance already completed for today.');
        }

        return view('content.biometric.outsidePunch', [
            'outsideAttendance' => $outsideAttendance,
            'submitUrl' => route('commonAttendance.submit', $outsideAttendance->id),
        ]);
    }

    /**
     * Handle IN / OUT punch submission for common-login flow
     */
    public function submitPunch(Request $request, $id)
    {
        $outsideAttendance = OutsideAttendance::find($id);

        if (!$outsideAttendance) {
            return response()->json([
                'success' => false,
                'message' => 'Attendance record not found.'
            ], 404);
        }

        if (Carbon::today()->toDateString() !== Carbon::parse($outsideAttendance->work_date)->toDateString()) {
            return response()->json([
                'success' => false,
                'message' => 'This attendance is not valid today.'
            ], 403);
        }

        $status = (int) $outsideAttendance->status;

        if ($status === 31) {
            return response()->json(['success' => false, 'message' => 'This attendance has been rejected.'], 403);
        }

        if ($status === 30) {
            return response()->json(['success' => false, 'message' => 'This attendance has already been verified.'], 403);
        }

        $request->validate([
            'latitude'  => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'accuracy'  => ['nullable', 'numeric', 'min:0'],
            'image'     => ['required', 'string'],
        ]);

        $punchType = null;
        $directionType = 1;
        $directionStr  = 'In';

        if ($status === 28) {
            $punchType = 'IN';
            $directionType = 1;
            $directionStr  = 'In';
        } elseif ($status === 29) {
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
            $directionType = 0;
            $directionStr  = 'Out';
        } else {
            return response()->json([
                'success' => false,
                'message' => 'This attendance is not available for punching.'
            ], 422);
        }

        $base64Image = $request->input('image');

        try {
            if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $matches)) {
                $extension = strtolower($matches[1]);
                $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);

                $imageBinary = base64_decode($base64Image);

                if ($imageBinary === false) {
                    return response()->json(['success' => false, 'message' => 'Image decode failed.'], 422);
                }

                $fileName = 'outside-attendance/common_' . $outsideAttendance->id . '_' . strtolower($punchType) . '_' . time() . '.' . $extension;

                Storage::disk('public')->put($fileName, $imageBinary);

                $photoPath = $fileName;
            } else {
                return response()->json(['success' => false, 'message' => 'Invalid image format.'], 422);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to save photo.'], 500);
        }

        $punchedAt = Carbon::now('Asia/Kolkata');
        $dbFormatTime = $punchedAt->toDateTimeString();

        $employee = DB::table('employees')->where('id', $outsideAttendance->employee_id)->first();

        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Employee not found.'], 422);
        }

        $generatedSerialNo = rand(100000, 999999);

        if ($punchType === 'IN') {
            $outsideAttendance->in_latitude   = $request->latitude;
            $outsideAttendance->in_longitude  = $request->longitude;
            $outsideAttendance->in_accuracy   = $request->accuracy;
            $outsideAttendance->in_photo      = $photoPath;
            $outsideAttendance->in_punched_at = $punchedAt;
            $outsideAttendance->status        = 29;
            $outsideAttendance->save();
        } else {
            $outsideAttendance->out_latitude   = $request->latitude;
            $outsideAttendance->out_longitude  = $request->longitude;
            $outsideAttendance->out_accuracy   = $request->accuracy;
            $outsideAttendance->out_photo      = $photoPath;
            $outsideAttendance->out_punched_at = $punchedAt;
            $outsideAttendance->status         = 32;
            $outsideAttendance->save();
        }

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
            'remarks'       => 'Logged via Common Attendance Login',
            'created_at'    => Carbon::now('Asia/Kolkata'),
            'updated_at'    => null,
            'c1'            => $directionType,
            'c2'            => $directionStr,
            'processed'     => 0,
            'shift_id'      => (int) ($employee->shift_id ?? 1),
            'group_id'      => (int) ($employee->group_id ?? 1),
        ]);

        if (class_exists(\App\Services\AttendanceService::class)) {
            try {
                app(\App\Services\AttendanceService::class)->updateAttendanceAfterPunch($employee, $dbFormatTime);
            } catch (\Throwable $e) {}
        }

        return response()->json([
            'success'    => true,
            'type'       => $punchType,
            'status'     => $outsideAttendance->status,
            'message'    => $punchType . ' punch recorded successfully.',
            'punched_at' => $punchedAt->format('d-m-Y h:i A'),
        ]);
    }
}