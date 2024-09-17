<?php

namespace App\Http\Controllers\crm;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Role;
use App\Models\Status;
use App\Models\User;
use App\Models\Technology;
use App\Models\TechnologyRole;
use App\Models\Tenant;
use App\Models\Options;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CRMController extends Controller
{

    public function technologyList(){

        $technologyList = Technology::withCount([
            'techRoles as roleCount' => function ($query) {
                $query->selectRaw('count(*)');
            },
            'tenants as tenantCount' => function ($query) {
                $query->selectRaw('count(*)');
            }
        ])
        ->selectRaw('*, json_length(menu) as menuCount, json_length(submenu) as submenuCount')
        ->paginate(10);

        $menus = Menu::whereNull('parent_id')->get();

        $roles = Role::all();

        return view('content.crm.technology-list', compact('technologyList','menus','roles'));


    }

    public function techCreation(Request $request){

    }

    public function roleList(){

        $roleList = Role::with('optionInfo')->selectRaw('*, json_length(menu) as menuCount, json_length(sub_menu) as submenuCount')->paginate(10);

        $options = Options::all();

        return view('content.crm.role-list', compact('roleList','options'));

    }

    public function roleCreation(Request $request){

        Log::channel('custom_channel')->info('Request:', ['structure' => $request]);

        $request->validate([
            'role' => 'required|string',
            'option'=> 'required|string'
        ]);
    
        try {
            // Start the transaction
            DB::beginTransaction();
    
            // Create new tenant entry in the tenants table
            $menu = Role::create([
                'role' => $request->role,
                'option' => $request->option
            ]);
    
            
            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Role created successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    
    }

    public function optionList(){

        $optionList = Options::paginate(10);

        return view('content.crm.option-list', compact('optionList'));

    }

    public function optionCreation(Request $request){
        $request->validate([
            'option_name' => 'required|string',
        ]);
    
        try {
            // Start the transaction
            DB::beginTransaction();
    
            // Create new tenant entry in the tenants table
            $menu = Options::create([
                'name' => $request->option_name,
            ]);
    
            
            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Option created successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    

    }

    public function menuList(){
        
        $menus = Menu::paginate(10);

        $menuHeaders = Menu::select('menuHeader')->where('is_active', 1)->distinct()->get();


        return view('content.crm.menu-list', compact('menus','menuHeaders'));

    }

    public function menuCreation(Request $request){

        $request->validate([
            'menuHeader' => 'required|string',
            'name' => 'required|string',
            'url' => 'required|string',
            'slug' => 'required|string',
            'icon' => 'required|string',
        ]);
    
        try {
            // Start the transaction
            DB::beginTransaction();
    
            // Create new tenant entry in the tenants table
            $menu = Menu::create([
                'name' => $request->name,
                'url' => $request->url,
                'menuHeader' => $request->menuHeader,
                'slug' => $request->slug,
                'icon' => "menu-icon tf-icons mdi ".$request->icon,
                'is_active' => 1
            ]);
    
            
            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Menu created successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    
    }
}
