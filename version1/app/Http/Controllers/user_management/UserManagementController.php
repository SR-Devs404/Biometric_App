<?php

namespace App\Http\Controllers\user_management;

use App\Http\Controllers\Controller;
use App\Models\CommonData;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Role;
use App\Models\Status;
use App\Models\User;
use App\Models\Technology;
use App\Models\TechnologyRole;
use App\Models\Tenant;
use App\Models\Options;
use App\Models\Groupname;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class UserManagementController extends Controller
{
    public function userList(){

        $userList = User::where('type',2)->paginate(10);
        
    }
}
