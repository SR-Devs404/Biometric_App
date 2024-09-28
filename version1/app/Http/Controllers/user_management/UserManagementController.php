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

        $userList = User::where('type',2)->with(['statusInfo','roleInfo:id,role','createdByInfo:id,name','updatedByInfo:id,name'])
        ->addSelect([
            // Comma-separated menu names
            'menuNames' => Menu::selectRaw('GROUP_CONCAT(menus.name ORDER BY menus.name ASC)')
                ->whereRaw('JSON_CONTAINS(users.menu, JSON_QUOTE(CAST(menus.id AS CHAR)))')
                ->limit(1),
    
            'subMenuNames' => Menu::selectRaw('GROUP_CONCAT(menus.name ORDER BY menus.name ASC)')
                ->whereRaw('JSON_CONTAINS(users.sub_menu, JSON_QUOTE(CAST(menus.id AS CHAR)))')
                ->limit(1),
            
            'optionNames' => Options::selectRaw('GROUP_CONCAT(options.name ORDER BY options.name ASC)')
                ->whereRaw('JSON_CONTAINS(users.options, JSON_QUOTE(CAST(options.id AS CHAR)))')
                ->limit(1),
            
            
        ])->paginate(10);

        $options = Options::all();

        $roles = Role::where('type',2)->get();

        return view('content.user-management.user-list', compact('userList','options','roles'));

    }

    public function userCreation(Request $request){

        $request->validate([
            'name' => 'required|string|unique:users,name',
            'emp_id' => 'required|string|unique:users,user_id',
        ]);


    }
}
