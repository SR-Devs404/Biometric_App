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
use Illuminate\Support\Facades\Hash;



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
                ->whereRaw('JSON_CONTAINS(users.option, JSON_QUOTE(CAST(options.id AS CHAR)))')
                ->limit(1),
            
            
        ])->paginate(10);

        $options = Options::all();

        $menus = Menu::whereNull('parent_id')->get();

        $subMenus = Menu::whereNotNull('parent_id')->get();

        $roles = Role::where('type',2)->get();

        return view('content.user-management.user-list', compact('userList','options','roles','menus','subMenus'));

    }

    public function userCreation(Request $request){

        $request->validate([
            'name' => 'required|string|unique:users,name',
            'emp_id' => 'required|string|unique:users,user_id',
            'email' => 'required|string|unique:users,email',
            'mobile_no' => 'required|string|unique:users,mobile_no',
            'role' => 'required',
        ]);

        $user = Auth::user();
        $role = $request->role;

        $roleData = Role::find($role);

        try {
            // Start the transaction
            DB::beginTransaction();
    
            $user = User::create([
                'name' => $request->name,
                'user_id' => $request->emp_id,
                'menu'=> $roleData->menu,
                'sub_menu'=> $roleData->sub_menu,
                'option'=> $roleData->option,
                'status'=> 1,
                'password' =>Hash::make($request->emp_id),
                'role_id' => $role,
                'created_by'=> $user->id,
                'type' => $roleData->type,
                'email' => $request->email,
                'mobile_no' => $request->mobile_no
            ]);
    
            
            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Employee created successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error uiuoirewruwoerwe
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    


    }

    public function userUpdation(Request $request){
        $request->validate([
            'name' => 'required|string|unique:users,name',
            'emp_id' => 'required|string|unique:users,user_id',
            'email' => 'required|string|unique:users,email',
            'mobile_no' => 'required|string|unique:users,mobile_no',
            'role' => 'required',
        ]);

    }
}
