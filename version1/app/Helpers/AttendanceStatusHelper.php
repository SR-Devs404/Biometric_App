<?php

namespace App\Helpers;

use App\Models\LeaveRequest;
use App\Models\LeaveDays;
use Carbon\Carbon;

class AttendanceStatusHelper
{
    /**
     * Holiday / Weekly Off
     */
    public static function isHoliday($date)
    {
        $day = Carbon::parse($date);

        return LeaveDays::where('day', $day->day)
            ->where('month', $day->month)
            ->where('year', $day->year)
            ->exists();
    }

    /**
     * Approved Leave
     */
    public static function getApprovedLeave($employeeId, $date)
    {
        return LeaveRequest::where('user_id', $employeeId)
            ->where('status', 9) // Approved
            ->whereDate('leave_from', '<=', $date)
            ->whereDate('leave_to', '>=', $date)
            ->first();
    }

    /**
     * Attendance Status
     */
    public static function getAttendanceStatus($employeeId, $date)
    {
        // Holiday
        if (self::isHoliday($date)) {
            return 12; // Extra Day / Holiday
        }

        // Leave
        $leave = self::getApprovedLeave($employeeId, $date);

        if ($leave) {

            switch ($leave->leave_type) {

                case 1:
                    return 6; // Medical Leave

                case 2:
                    return 7; // Casual Leave

                case 3:
                    return 8; // Special Circumstances

                default:
                    return 6;
            }
        }

        return 3; // Absent
    }
}