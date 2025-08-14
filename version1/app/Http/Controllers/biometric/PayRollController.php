<?php

namespace App\Http\Controllers\biometric;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\User;
use App\Models\PayRoll;
use App\Models\PayRollItems;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Carbon\CarbonInterval;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PayRollController extends Controller
{
    public function payRollList(Request $request){

        $menuID = $request->id;

    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');

    $query = PayRoll::with(['createdByInfo:id,name', 'updatedByInfo:id,name', 'prItemInfo'])->orderBy('id', 'desc');

    if (!empty($filterDateRange)) {
        $dates = explode(' to ', $filterDateRange);
        if (count($dates) == 2) {
            $startDate = $dates[0];
            $endDate = $dates[1];

            $query->where(function($q) use ($startDate, $endDate) {
                $q->whereBetween('pr_from', [$startDate, $endDate])
                ->orWhereBetween('pr_to', [$startDate, $endDate])
                ->orWhere(function($q2) use ($startDate, $endDate) {
                    $q2->where('pr_from', '<=', $startDate)
                        ->where('pr_to', '>=', $endDate);
                });
            });
        }
    } 

    if (!empty($search)) {
        $query->where(function ($query) use ($search) {
            $query->where('pr_no', 'LIKE', "%{$search}%");
        });
    }

    $payRollList = $query->paginate(10)->appends($request->query());

    $count = PayRoll::count();

    $lastId = PayRoll::latest('id')->value('id') ?? 0;


    $prNo = "PR-" . ($count + 1);
    
    return view('content.payroll.payroll', compact(
        'payRollList',
        'menuID',
        'prNo',
        'lastId'
    ));

    }
}
