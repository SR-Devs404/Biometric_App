<?php

namespace App\Http\Controllers\crm;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Device;
use App\Models\Group;
use App\Models\Leave;
use App\Models\LeaveDays;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Role;
use App\Models\Status;
use App\Models\User;
use App\Models\Options;
use App\Models\Shift;
use App\Models\StatusCategory;
use App\Models\EmailConfiguration;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Validation\Rule;


class CRMController extends Controller
{
     
    public function roleList(Request $request){

        $menuID = $request->id;

        $user = Auth::user();

        $search = $request->input('search');

        $query = Role::with("statusInfo")->addSelect([
            // Comma-separated menu names
            'menuNames' => Menu::selectRaw('GROUP_CONCAT(menus.name ORDER BY menus.name ASC)')
                ->whereRaw('JSON_CONTAINS(roles.menu, JSON_QUOTE(CAST(menus.id AS CHAR)))')
                ->limit(1),
    
            'subMenuNames' => Menu::selectRaw('GROUP_CONCAT(menus.name ORDER BY menus.name ASC)')
                ->whereRaw('JSON_CONTAINS(roles.sub_menu, JSON_QUOTE(CAST(menus.id AS CHAR)))')
                ->limit(1)
        ]);

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('role', 'LIKE', "%{$search}%")
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            });
        }

        $roleList = $query->paginate(10)->appends($request->query());


        $options = Options::all();

        if($user->id == 1){
            $menus = Menu::all();

        }
        else{
            $menus = Menu::where("super_admin",0)->get();

        }

        $totalRoles = Role::count();
        $activeRoles = Role::where('status',1)->count();
        $inActiveRoles = Role::where('status',2)->count();

        $statusList = $this->status($menuID, [1]);
       

        return view('content.crm.role-list', compact('roleList','options','menus','statusList','totalRoles','activeRoles','inActiveRoles'));

    }

    public function roleCreation(Request $request){


        $request->validate([
            'role' => 'required|string',
        ]);
    
        try {
            // Start the transaction
            DB::beginTransaction();
    
            $user = Auth::user();
            // Create new tenant entry in the tenants table
            $menu = Role::create([
                'role' => $request->role,
                'menu' => $request->menu,
                'sub_menu' => $request->sub_menu,
                'type' => $request->type,
                'status' => 1,
                'created_by' => $user->id,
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

    public function roleUpdation(Request $request)
{
    // Validate the input
    $request->validate([
        'role_id' => 'required|integer',
    ]);

    try {
        // Start the transaction
        DB::beginTransaction();

        $user = Auth::user();
        $id = $request->role_id;

        $role = Role::find($id);

        if (!$role) {
            // Return error if the role does not exist
            return response()->json(['success' => false, 'message' => 'Role not found.'], 404);
        }

        // Update role details
        $role->role = $request->role ?? $role->role;
        $role->menu = $request->menu ?? $role->menu;
        $role->sub_menu = $request->sub_menu ?? $role->sub_menu;
        $role->type = $request->type ?? $role->type;
         $role->option = $request->option ?? $role->option;
        $role->updated_by = $user->id;
        $role->save();

        $user = User::where("role_id", $role->id)->update([
            'menu' => $role->menu,
            'sub_menu' => $role->sub_menu,
            'type' => $role->type,
        ]);
        

        // Commit the transaction
        DB::commit();

        // Return success response
        return response()->json(['success' => true, 'message' => 'Role updated successfully!'], 200);

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        // Return error response
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
}

    public function roleStatusUpdate(Request $request){

        try {
            DB::beginTransaction();
    
            $id = $request->role_id;
        
            $role = Role::find($id);
            $user = Auth::user();
         
        
            if ($role) {
             
                $role->status = $request->status;
                $role->updated_by = $user->id;
                $role->save();
    
                DB::commit();
        
                return response()->json(['success' => true, 'message' => 'Status Updated Successfully!'], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Role Not Found'], 404);
            }
    
         } catch (\Exception $e) {
        //     // Rollback the transaction on error
             if (DB::transactionLevel() > 0) {
                 DB::rollBack();
             }
    
             return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
         }     
    

    }
     // Option Module
    public function optionList(Request $request){
        $menuID = $request->id;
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

    public function optionModalView(Request $request, $id) {
        $optionData = Options::find($id);
        
        if (!$optionData) {
            return response()->json(['error' => 'Option not found'], 404);
        }
        
        return view('modal.option-modal', compact('optionData'))->render(); // Render the view as a string
    }
    // Menu Module

    public function optionUpation(Request $request ){

        try {
            DB::beginTransaction();
    
            $id = $request->id;
           
            $option = Options::find($id);
    
            if ($option) {
                $option->name = $request->option_name ?: $option->name;
                $option->save();
    
                DB::commit();
        
                $responseData = [
                    'success' => true,
                    'message' => 'Option updated successfully!',
                    'data' => [
                        'optionName' => $option->name,
                        'created_at' => $option->created_at,
                        'updated_at' => $option->updated_at,
                        'id' => $option->id,
                    ]
                ];
            
                return response()->json($responseData, 200);        
            } else {
                return response()->json(['success' => false, 'message' => 'Status not found!'], 404);
            }
    
        } catch (\Exception $e) {
            // Rollback the transaction on error
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }     

    }


    public function menuList(Request $request){
        
        $menuID = $request->id;

        $menuHeader = $request->input('menu_header');  
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');    


        $query = Menu::whereNull('parent_id')->with('submenus:id,parent_id,name')->with('statusInfo')->orderBy('id', 'desc');

        if ($menuHeader != 0) {
            $query->where('menuHeader', $menuHeader); 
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
                      ->orWhere('menuHeader', 'LIKE', "%{$search}%")
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            });
        }

        $menus = $query->paginate(10)->appends($request->query());

        $totalCount = Menu::whereNull('parent_id')->count();

        $activeCount = Menu::whereNull('parent_id')->where('status', 1)->count();

        $inActiveCount = Menu::whereNull('parent_id')->where('status', 2)->count();


        $menuHeaders = Menu::select('menuHeader')->where('status', 1)->distinct()->get();

        $mainMenus = Menu::whereNull('parent_id')
            ->orderBy('order')
            ->get()
            ->groupBy('menuHeader');

            $statusList = $this->status($menuID, [1]);


        return view('content.crm.menu-list', compact('menus','menuHeaders','mainMenus','statusList','totalCount','activeCount','inActiveCount','menuID'));

    }

    
    public function menuOrderUpdate(Request $request)
{
    $orders = $request->input('orders');  // { 'Master' => [3,1,2], 'Reports' => [5,6] }

    foreach ($orders as $header => $menuIds) {
        foreach ($menuIds as $index => $id) {
            Menu::where('id', $id)->update(['order' => $index + 1]);
        }
    }

    return response()->json(['success' => true, 'message' => 'Menu order updated successfully.']);
}


    
    public function subMenuList(Request $request){

        $menuID = $request->id;

        $menuHeader = $request->input('menu_header');
        $mainMenu = $request->input('mainMenu',0);  
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');    


        $query = Menu::whereNotNull('parent_id')->with('parent:id,name,parent_id')->with('statusInfo')->orderBy('id', 'desc');

        if (!empty($menuHeader)) {
            $query->where('menuHeader', $menuHeader); 
        }


        if ($mainMenu != 0) {
            $query->where('parent_id', $mainMenu);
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
                      ->orWhere('menuHeader', 'LIKE', "%{$search}%")
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            });
        }

        $menus = $query->paginate(10)->appends($request->query());

        $menuHeaders = Menu::select('menuHeader')->where('status', 1)->distinct()->get();



        if(!empty($menuHeader) ){
        $mainMenu = Menu::whereNull('parent_id')->where('status', 1)->where('menuHeader', $menuHeader)->get();
        }
        else{
        $mainMenu = Menu::whereNull('parent_id')->where('status', 1)->get();
        }

        $totalCount = Menu::whereNotNull('parent_id')->count();

        $activeCount = Menu::whereNotNull('parent_id')->where('status', 1)->count();

        $inActiveCount = Menu::whereNotNull('parent_id')->where('status', 2)->count();

        $subMenus = Menu::whereNotNull('parent_id')
                ->orderBy('parent_id')
                ->orderBy('order')
                ->get()
                ->groupBy('parent_id');

        $statusList = $this->status($menuID, [1]);        

        return view('content.crm.subMenu-list', compact('menus','menuHeaders','mainMenu','subMenus','statusList','totalCount','activeCount','inActiveCount','menuID'));

    }

    public function subMenuOrderUpdate(Request $request)
{
    $subOrders  = $request->input('orders');  // { 'Master' => [3,1,2], 'Reports' => [5,6] }

     foreach ($subOrders as $parentId => $menuIds) {
        foreach ($menuIds as $index => $id) {
            Menu::where('id', $id)->update(['order' => $index + 1]);
        }
    }

    return response()->json(['success' => true, 'message' => 'SubMenu order updated successfully.']);
}

    public function menuCreation(Request $request){

        $request->validate([
            'menuHeader' => 'required|string',
            'name' => 'required|string',
            'slug' => 'required|string',
            'icon' => 'required|string',
        ]);
    
        try {
            // Start the transaction
            DB::beginTransaction();
    
            $maxOrder = Menu::whereNull('parent_id') // or use specific condition if needed
                ->where('menuHeader', $request->menuHeader)
                ->max('order');
            // Create new tenant entry in the tenants table
            $menu = Menu::create([
                'name' => $request->name,
                'url' => $request->url,
                'menuHeader' => $request->menuHeader,
                'slug' => $request->slug,
                'icon' => "menu-icon tf-icons mdi ".$request->icon,
                'is_active' => 1,
                'order' => $maxOrder ? $maxOrder + 1 : 1,
                'super_admin' => $request->super_admin ?? 0,
            ]);

            $app = env('APP_ENV');

            // if($app === "local"){

            //  DB::connection('live_mysql')->table('menus')->insert([
            //     'name' => $request->name,
            //     'url' => $request->url,
            //     'menuHeader' => $request->menuHeader,
            //     'slug' => $request->slug,
            //     'icon' => "menu-icon tf-icons mdi " . $request->icon,
            //     'is_active' => 1,
            //     'created_at' => now(),
            //     'updated_at' => now(),
            // ]);
// }

            
            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Menu created successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error uiuoirewruwoerwe
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    
    }

    public function menuUpdate(Request $request){
        try {
            DB::beginTransaction();
    
            $id = $request->id;
        
            $menu = Menu::find($id);
         
        if($menu->menuHeader != $request->menuHeader){

            $maxOrder = Menu::whereNull('parent_id') // or use specific condition if needed
                ->where('menuHeader', $request->menuHeader)
                ->max('order');    
        }
        else{

            $maxOrder = $menu->order;
        }
            
            if ($menu) {
             
                $menu->menuHeader = $request->menuHeader;
                $menu->name = $request->name;
                $menu->slug = $request->slug;
                $menu->url = $request->url;
                $menu->icon = $request->icon;
                $menu->order = $maxOrder;
                $menu->super_admin = $request->super_admin ?? 0;
                $menu->save();
    
                DB::commit();
        
                return response()->json(['success' => true, 'message' => 'Menu Updated Successfully!'], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Menu Not Found'], 404);
            }
    
         } catch (\Exception $e) {
        //     // Rollback the transaction on error
             if (DB::transactionLevel() > 0) {
                 DB::rollBack();
             }
    
             return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
         }
    }

    public function subMenuUpdate(Request $request){
        try {
            DB::beginTransaction();
    
            $id = $request->id;
        
            $menu = Menu::find($id);

            $menuHeader = Menu::find($request->main_menu);
         
        if($menu->parent_id != $request->main_menu){

            $maxOrder = Menu::where('parent_id', $request->main_menu)
                ->max('order');
    
        }
        else{

            $maxOrder = $menu->order;
        }
            
            if ($menu) {
             
                $menu->menuHeader = $menuHeader->menuHeader;
                $menu->name = $request->name;
                $menu->slug = $request->slug;
                $menu->url = $request->url;
                $menu->icon = $request->icon;
                $menu->parent_id = $request->main_menu;
                $menu->order = $maxOrder;
                $menu->super_admin = $request->super_admin ?? 0;
                $menu->save();
    
                DB::commit();
        
                return response()->json(['success' => true, 'message' => 'Sub Menu Updated Successfully!'], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Menu Not Found'], 404);
            }
    
         } catch (\Exception $e) {
        //     // Rollback the transaction on error
             if (DB::transactionLevel() > 0) {
                 DB::rollBack();
             }
    
             return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
         }
    }

    public function subMenuCreation(Request $request){

        $request->validate([
            'name' => 'required|string',
            'url' => 'required|string',
            'slug' => 'required|string',
            'icon' => 'required|string',
        ]);
    
        try {
            // Start the transaction
            DB::beginTransaction();
    
            $menuHeader = Menu::find($request->main_menu);

            $firstPart = explode('-', $request->slug)[0];
            $menuHeader->url = null;
            $menuHeader->slug = $firstPart;
            $menuHeader->save();

            $maxOrder = Menu::where('parent_id', $request->main_menu)
                ->max('order');

            $menu = Menu::create([
                'name' => $request->name,
                'url' => $request->url,
                'menuHeader' => $menuHeader->menuHeader,
                'parent_id' => $request->main_menu,
                'slug' => $request->slug,
                'icon' => "menu-icon tf-icons mdi ".$request->icon,
                'is_active' => 1,
                'order' => $maxOrder ? $maxOrder + 1 : 1,
                'super_admin' => $request->super_admin ?? 0,
            ]);

            $app = env('APP_ENV');

                // if($app === "local"){

            // DB::connection('live_mysql')->table('menus')
            //     ->where('id', $request->main_menu)
            //     ->update([
            //         'url' => null,
            //         'slug' => $firstPart,
            //         'updated_at' => now(),
            //     ]);

            // Create the new menu in live DB
            // DB::connection('live_mysql')->table('menus')->insert([
            //     'name' => $request->name,
            //     'url' => $request->url,
            //     'menuHeader' => $menuHeader->menuHeader,
            //     'parent_id' => $request->main_menu,
            //     'slug' => $request->slug,
            //     'icon' => "menu-icon tf-icons mdi " . $request->icon,
            //     'is_active' => 1,
            //     'created_at' => now(),
            //     'updated_at' => now(),
            // ]);
        // }
            
            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Sub Menu created successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error uiuoirewruwoerwe
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    
    }

    public function menuStatusUpdate(Request $request){

    try {
            DB::beginTransaction();
    
            $id = $request->menu_id;
        
            $menu = Menu::find($id);
            $user = Auth::user();
         
        
            if ($menu) {
             
                $menu->status = $request->status;
                $menu->save();
    
                DB::commit();
        
                return response()->json(['success' => true, 'message' => 'Status Updated Successfully!'], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Menu Not Found'], 404);
            }
    
         } catch (\Exception $e) {
        //     // Rollback the transaction on error
             if (DB::transactionLevel() > 0) {
                 DB::rollBack();
             }
    
             return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
         }     
    
    }
    
    public function statusList(Request $request){

        $menuID = $request->id;

        $category = $request->input('category',0); 
        $search = $request->input('search');    

        $query = Status::with(['categoryInfo'])->orderBy('id', 'desc');


        if($category != 0){
            $query->where('category',$category);
        }
        
        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('color', 'LIKE', "%{$search}%")
                    ->orWhereHas('categoryInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    });       
            });
        }

        $statues = $query->paginate(10)->appends($request->query());

        $totalStatus = Status::count();
        
        $menuStatus = Status::whereHas('categoryInfo', function ($query) {
            $query->whereNot('menu_id', 0);
        })->count();
        

        $billingStatus = Status::whereHas('categoryInfo', function ($query) {
            $query->where('menu_id', 0);
        })->count();
        
        $nonCategory = Status::where('category',0)->count();

        $statusCategorys = StatusCategory::orderBy('id', 'desc')->get();


        return view('content.crm.status', compact('statues','statusCategorys','totalStatus','menuStatus','billingStatus','nonCategory'));

    }

    public function statusCreate(Request $request){

        $request->validate([
            'name' => [
                'required',
                'string',
                Rule::unique('statuses')->where(function ($query) use ($request) {
                    return $query->where('category', $request->category);
                }),
            ],
            'status_color' => 'required|string',
            'category' => 'required|integer',
        ]);
    
        try {
            // Start the transaction
            DB::beginTransaction();
    
            $status = Status::create([
                'name' => $request->name,
                'color' => $request->status_color,
                'description'=> $request->description,
                'category' => $request->category
            ]);

           $app = env('APP_ENV');

        //    if($app === "local"){
        //         DB::connection('live_mysql')->table('statuses')->insert([
        //             'name' => $request->name,
        //             'color' => $request->status_color,
        //             'description' => $request->description,
        //             'category' => $request->category,
        //             'created_at' => now(),
        //             'updated_at' => now(),
        //         ]);
        //    }

            
    
            
            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Status created successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error uiuoirewruwoerwe
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    

    }

    public function statusUpdation(Request $request){

        try {
            DB::beginTransaction();
    
            $id = $request->id;
           
            $status = Status::find($id);
    
            if ($status) {
                $status->name = $request->name;
                $status->color = $request->status_color;
                $status->description = $request->description ?: $status->description;
                $status->category = $request->category;
                $status->save();

                $app = env('APP_ENV');

                // if($app === "local"){ 
                //         DB::connection('live_mysql')->table('statuses')
                //         ->where('id', $status->id) // Ensure you update the correct record
                //         ->update([
                //             'name' => $request->name,
                //             'color' => $request->status_color,
                //             'description' => $request->description ?: $status->description,
                //             'category' => $request->category,
                //             'updated_at' => now(),
                //         ]);
                // }    
                
            
                DB::commit();

                return response()->json(['success' => true, 'message' => 'Status updated successfully!'], 200);
                        
            } else {
                return response()->json(['success' => false, 'message' => 'Status not found!'], 404);
            }
    
        } catch (\Exception $e) {
            // Rollback the transaction on error
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }     

    }
     

public function statusCategoryList(Request $request){

        $menuID = $request->id;

        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');    

        $query = StatusCategory::with(['menuInfo:id,name'])->orderBy('id', 'desc');

       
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
                    ->orWhereHas('menuInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
            
                    });       
            });
        }

        $statusCategoryList = $query->paginate(10)->appends($request->query());

        $menuList = Menu::all();
        
        $totalCategory = StatusCategory::count();
        $menuCategory = StatusCategory::whereNot('menu_id',0)->count();
        $nonMenu = StatusCategory::where('menu_id',0)->count();
        $both = StatusCategory::count();
    
    

    return view('content.crm.statusCategory', compact('statusCategoryList','menuList','totalCategory','menuCategory','nonMenu','both'));

}

public function statusCategoryCreation(Request $request){

    $request->validate([
        'name' => 'required|string|unique:status_categories,name',
    ]);
  
    try {
        
        DB::beginTransaction();

        // Create new tenant entry in the tenants table
        $statusCategory = StatusCategory::create([
            'name' => $request->name,
            'menu_id' => $request->menu,
        ]);

        $app = env('APP_ENV');

    //             if($app === "local"){ 
    //                      DB::connection('live_mysql')->table('status_categories')->insert([
    //     'name' => $request->name,
    //     'menu_id' => $request->menu,
    //     'created_at' => now(),
    //     'updated_at' => now(),
    // ]);
    //     }    
                
        
        DB::commit();

        return response()->json(['success' => true, 'message' => 'Category created successfully!'], 200);

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
}

public function statusCategoryUpdation(Request $request){

    $request->validate([
        'name' => 'required|string|unique:status_categories,name,' . $request->id,
        'id' => 'required|integer|exists:status_categories,id',
    ]);

    try {
        
        DB::beginTransaction();


    $statusCategory = StatusCategory::find($request->id);

    if($statusCategory){

        $statusCategory->name = $request->name;
        $statusCategory->menu_id = $request->menu;
        $statusCategory->save();

        $app = env('APP_ENV');

    //             if($app === "local"){ 
    //                     DB::connection('live_mysql')
    //                     ->table('status_categories')
    //                     ->where('id', $statusCategory->id)
    //                     ->update([
    //                         'name' => $request->name,
    //                         'menu_id' => $request->menu,
    //                         'updated_at' => now(),
    //                     ]);
    //             }    
                
    }


    DB::commit();

    return response()->json(['success' => true, 'message' => 'Category Updated successfully!'], 200);

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
}

public function deviceList(Request $request)
{
    $menuID = $request->id;

    $user = auth()->user();

    $location = $request->input('device_location');
    $branch = $request->input('device_branch');
    $statusId = $request->input('status_id', 0);
    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');


    /*
    |--------------------------------------------------------------------------
    | Base Device Query
    |--------------------------------------------------------------------------
    */

    $query = Device::with([
        'statusInfo',
        'createdByInfo:id,name',
        'updatedByInfo:id,name'
    ]);

    // Admin = all branches
    // Other users = only their own branch
    if ($user->role_id != 1) {
        $query->where('branch', $user->branch);
    }


    /*
    |--------------------------------------------------------------------------
    | Filters
    |--------------------------------------------------------------------------
    */

    if (!empty($location)) {
        $query->where('location', $location);
    }

    // Branch filter
    // For non-admin, don't allow another branch to be selected
    if ($user->role_id == 1 && !empty($branch)) {
        $query->where('branch', $branch);
    }

    if ($statusId != 0) {
        $query->where('status', $statusId);
    }


    /*
    |--------------------------------------------------------------------------
    | Date Filter
    |--------------------------------------------------------------------------
    */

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


    /*
    |--------------------------------------------------------------------------
    | Search
    |--------------------------------------------------------------------------
    */

    if (!empty($search)) {

        $query->where(function ($query) use ($search) {

            $query->where('location', 'LIKE', "%{$search}%")
                  ->orWhere('branch', 'LIKE', "%{$search}%")
                  ->orWhere('device_ip', 'LIKE', "%{$search}%")
                  ->orWhereHas('statusInfo', function ($q) use ($search) {
                      $q->where('name', 'LIKE', "%{$search}%");
                  });

        });
    }


    /*
    |--------------------------------------------------------------------------
    | Device List
    |--------------------------------------------------------------------------
    */

    $deviceList = $query
        ->orderBy('id', 'desc')
        ->paginate(10)
        ->appends($request->query());


    /*
    |--------------------------------------------------------------------------
    | Counts
    |--------------------------------------------------------------------------
    */

    $countQuery = Device::query();

    if ($user->role_id != 1) {
        $countQuery->where('branch', $user->branch);
    }

    $totalCount = (clone $countQuery)->count();

    $activeCount = (clone $countQuery)
        ->where('status', 25)
        ->count();

    $inActiveCount = (clone $countQuery)
        ->where('status', 26)
        ->count();


    /*
    |--------------------------------------------------------------------------
    | Status
    |--------------------------------------------------------------------------
    */

    $statusList = $this->status($menuID, [1]);


    /*
    |--------------------------------------------------------------------------
    | Locations
    |--------------------------------------------------------------------------
    */

    $locationQuery = Device::query();

    if ($user->role_id != 1) {
        $locationQuery->where('branch', $user->branch);
    }

    $locations = $locationQuery
        ->select('location')
        ->distinct()
        ->get();


    /*
    |--------------------------------------------------------------------------
    | Branches
    |--------------------------------------------------------------------------
    */

    $branchQuery = Device::query();

    if ($user->role_id != 1) {

        // Only user's branch
        $branchQuery->where('branch', $user->branch);

    } elseif (!empty($location)) {

        // Admin + selected location
        $branchQuery->where('location', $location);
    }

    $branches = $branchQuery
        ->select('branch')
        ->distinct()
        ->get();


    return view(
        'content.crm.device',
        compact(
            'totalCount',
            'activeCount',
            'inActiveCount',
            'deviceList',
            'statusList',
            'locations',
            'branches'
        )
    );
}    public function deviceCreate(Request $request){
        $request->validate([
            'device_ip' => 'required|string|unique:devices,device_ip',
            'location' => 'required|string',
            'branch' => 'required|string',
        ]);
    
        try {
            // Start the transaction
            DB::beginTransaction();
    
            $user = Auth::user();

            $deviceCount = Device::withTrashed()->count();


            $device = Device::create([
                 'device_name' => $request->device_name,
                'device_id' => $request->device_id,
                'device_ip' => $request->device_ip,
                'port' => $request->port,
                'username' => $request->username,
                'password' => $request->password,
                'location' => $request->location,
                'branch' => $request->branch,
                'break' => $request->break_type,
                'created_by' => $user->id,
            ]);

            
            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Device created successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error uiuoirewruwoerwe
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    }

    public function deviceUpdate(Request $request){
        $request->validate([
                'device_ip' => 'required|string|unique:devices,device_ip,' . $request->id,
                'id' => 'required|integer',
                'location' => 'required|string',
                'branch' => 'required|string',
            ]);

            try {
                
                DB::beginTransaction();


            $device = Device::find($request->id);
            $user = Auth::user();

            if($device){

                $device->device_name = $request->device_name;
                 $device->device_id = $request->device_id;
                  $device->device_ip = $request->device_ip;
                   $device->port = $request->port;
                   $device->username = $request->username;
                   $device->password = $request->password;
                $device->location = $request->location;
                $device->branch = $request->branch;
                $device->break = $request->break_type;
                $device->updated_by = $user->id;
                $device->save();
            
            }


            DB::commit();

            return response()->json(['success' => true, 'message' => 'Device Updated successfully!'], 200);

            } catch (\Exception $e) {
                // Rollback the transaction on error
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }

                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
    }

    public function deviceStatusUpdate(Request $request){

try {
            DB::beginTransaction();
    
            $id = $request->device_id;
        
            $device = Device::find($id);
            $user = Auth::user();
         
        
            if ($device) {
             
                $device->status = $request->status;
                $device->updated_by = $user->id;
                $device->save();
    
                DB::commit();
        
                return response()->json(['success' => true, 'message' => 'Status Updated Successfully!'], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Device Not Found'], 404);
            }
    
         } catch (\Exception $e) {
        //     // Rollback the transaction on error
             if (DB::transactionLevel() > 0) {
                 DB::rollBack();
             }
    
             return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
         }     
    
    }

    public function groupList(Request $request){

        $menuID = $request->id;

        $user = Auth::user();

        $search = $request->input('search');

        $query = Group::with(['statusInfo','createdByInfo:id,name','updatedByInfo:id,name'])->orderBy('id', 'desc');

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            });
        }

        $groupList = $query->paginate(10)->appends($request->query());


        $totalCount = Group::count();
        $activeCount = Group::where('status',1)->count();
        $inActiveCount = Group::where('status',2)->count();

        $statusList = $this->status($menuID, [1]);
       

        return view('content.crm.group', compact('groupList','statusList','totalCount','activeCount','inActiveCount'));

    }

    public function groupCreate(Request $request){
        $request->validate([
            'name' => 'required|string|unique:groups,name',
        ]);
    
        try {
            // Start the transaction
            DB::beginTransaction();
    
            $user = Auth::user();

            $group = Group::create([
                'name' => $request->name,
                'created_by' => $user->id,
            ]);

            
            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Group created successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error uiuoirewruwoerwe
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    }

    public function groupUpdate(Request $request){
        $request->validate([
                'name' => 'required|string|unique:groups,name,' . $request->id,
                'id' => 'required|integer',
            ]);

            try {
                
                DB::beginTransaction();


            $group = Group::find($request->id);
            $user = Auth::user();

            if($group){

                $group->name = $request->name;
                $group->updated_by = $user->id;
                $group->save();
            
            }


            DB::commit();

            return response()->json(['success' => true, 'message' => 'Group Updated successfully!'], 200);

            } catch (\Exception $e) {
                // Rollback the transaction on error
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }

                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
    }

    public function groupStatusUpdate(Request $request){

try {
            DB::beginTransaction();
    
            $id = $request->group_id;
        
            $group = Group::find($id);
            $user = Auth::user();
         
        
            if ($group) {
             
                $group->status = $request->status;
                $group->updated_by = $user->id;
                $group->save();
    
                DB::commit();
        
                return response()->json(['success' => true, 'message' => 'Status Updated Successfully!'], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Group Not Found'], 404);
            }
    
         } catch (\Exception $e) {
        //     // Rollback the transaction on error
             if (DB::transactionLevel() > 0) {
                 DB::rollBack();
             }
    
             return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
         }     
    
    }

    public function shiftList(Request $request){

        $menuID = $request->id;

        $user = Auth::user();

        $search = $request->input('search');

        $query = Shift::with(['statusInfo','createdByInfo:id,name','updatedByInfo:id,name'])->orderBy('id', 'desc');

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('shift', 'LIKE', "%{$search}%")
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            });
        }

        $shiftList = $query->paginate(10)->appends($request->query());


        $totalCount = Shift::count();
        $activeCount = Shift::where('status',1)->count();
        $inActiveCount = Shift::where('status',2)->count();

        $statusList = $this->status($menuID, [1]);
       

        return view('content.crm.shift', compact('shiftList','statusList','totalCount','activeCount','inActiveCount'));

    }

    public function shiftCreate(Request $request)
{
    $request->validate([
        'shift' => 'required|string',
        'work_hours' => 'required|date_format:H:i',
        'break_hours' => 'required|date_format:H:i',
        'work_from' => 'required|date_format:H:i',
        'work_to' => 'required|date_format:H:i',
        'grace_before_start' => 'required|numeric',
        'grace_after_start' => 'required|numeric',
        'grace_before_end' => 'required|numeric',
        'grace_after_end' => 'required|numeric',
    ]);

    try {
        DB::beginTransaction();

        $user = Auth::user();

        // Convert times to HH:MM:SS (database time format)
        $work_hours = $request->work_hours;
        $break_hours = $request->break_hours;
        $work_from = $request->work_from;
        $work_to = $request->work_to;
        $minTime = $request->min_hours;

        list($work_h, $work_m) = explode(':', $work_hours);
        list($break_h, $break_m) = explode(':', $break_hours);

        $work_minutes = ($work_h * 60) + $work_m;
        $break_minutes = ($break_h * 60) + $break_m;

        // Subtract break time
        $total_minutes = $work_minutes - $break_minutes;

        // Convert back to HH:MM format (optional)
        $total_hours = floor($total_minutes / 60);
        $total_remaining_minutes = $total_minutes % 60;
        $total_work_hours = sprintf('%02d:%02d', $total_hours, $total_remaining_minutes);


        $shift = Shift::create([
            'shift' => $request->shift,
            'work_hours' => $work_hours,
            'break_hours' => $break_hours,
            'work_from' => $work_from,
            'work_to' => $work_to,
            'min_time' => $minTime, 
            'total_work_hours' => $total_work_hours,
            'grace_before_start' => $request->grace_before_start,
            'grace_after_start' => $request->grace_after_start,
            'grace_before_end' => $request->grace_before_end,
            'grace_after_end' => $request->grace_after_end,
            'created_by' => $user->id,
        ]);

        DB::commit();

        return response()->json(['success' => true, 'message' => 'Shift created successfully!'], 200);

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
}

    public function shiftUpdate(Request $request){
        $request->validate([
                'shift' => 'required|string',
                'id' => 'required|integer',
                'work_hours' => 'required',
                'break_hours' => 'required',
                'work_from' => 'required',
                'work_to' => 'required',
                'grace_before_start' => 'required|numeric',
                'grace_after_start' => 'required|numeric',
                'grace_before_end' => 'required|numeric',
                'grace_after_end' => 'required|numeric',
            ]);

            try {
                
                DB::beginTransaction();


            $shift = Shift::find($request->id);
            $user = Auth::user();

            $work_hours = $request->work_hours;
            $break_hours = $request->break_hours;
            $work_from = $request->work_from;
            $work_to = $request->work_to;
            $min_time = $request->min_hours;

            list($work_h, $work_m) = explode(':', $work_hours);
            list($break_h, $break_m) = explode(':', $break_hours);

            $work_minutes = ($work_h * 60) + $work_m;
            $break_minutes = ($break_h * 60) + $break_m;

            // Subtract break time
            $total_minutes = $work_minutes - $break_minutes;

            // Convert back to HH:MM format (optional)
            $total_hours = floor($total_minutes / 60);
            $total_remaining_minutes = $total_minutes % 60;
            $total_work_hours = sprintf('%02d:%02d', $total_hours, $total_remaining_minutes);



            if($shift){

                $shift->shift = $request->shift;
                $shift->work_hours = $work_hours;
                $shift->break_hours = $break_hours;
                $shift->work_from = $work_from;
                $shift->min_time = $min_time;
                $shift->work_to = $work_to;
                $shift->total_work_hours = $total_work_hours;
                $shift->grace_before_start = $request->grace_before_start;
                $shift->grace_after_start = $request->grace_after_start;
                $shift->grace_before_end = $request->grace_before_end;
                $shift->grace_after_end = $request->grace_after_end;
                $shift->updated_by = $user->id;
                $shift->save();
            
            }


            DB::commit();

            return response()->json(['success' => true, 'message' => 'Shift Updated successfully!'], 200);

            } catch (\Exception $e) {
                // Rollback the transaction on error
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }

                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
    }

    public function shiftStatusUpdate(Request $request){

try {
            DB::beginTransaction();
    
            $id = $request->shift_id;
        
            $shift = Shift::find($id);
            $user = Auth::user();
         
        
            if ($shift) {
             
                $shift->status = $request->status;
                $shift->updated_by = $user->id;
                $shift->save();
    
                DB::commit();
        
                return response()->json(['success' => true, 'message' => 'Status Updated Successfully!'], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Shift Not Found'], 404);
            }
    
         } catch (\Exception $e) {
        //     // Rollback the transaction on error
             if (DB::transactionLevel() > 0) {
                 DB::rollBack();
             }
    
             return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
         }     
    
    }


    public function leaveList(Request $request){

        $menuID = $request->id;

        $user = Auth::user();

        $deviceId = $request->input('device_id', 0);
        
        $groupId = $request->input('group_id', 0);

        $shiftId = $request->input('shift_id', 0);

        $filterDateRange = $request->input('filter_date_range');

        $search = $request->input('search');

        $query = Leave::with(['createdByInfo:id,name','updatedByInfo:id,name','deviceInfo','groupInfo','shiftInfo'])->orderBy('id', 'desc');

        if($deviceId != 0){
            $query->where('device_id', $deviceId);
        }

        if($groupId != 0){
            $query->where('group_id', $deviceId);
        }

        if($shiftId != 0){
            $query->where('shift_id', $deviceId);
        }


        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->WhereHas('deviceInfo', function ($q) use ($search) {
                          $q->where('device_id', 'LIKE', "%{$search}%");
                      })
                      ->orWhereHas('groupInfo', function ($q) use ($search) {
                          $q->where('name ', 'LIKE', "%{$search}%");
                      })
                      ->orWhereHas('shiftInfo', function ($q) use ($search) {
                          $q->where('shift ', 'LIKE', "%{$search}%");
                      });
            });
        }

        $leaveList = $query->paginate(10)->appends($request->query());

        $devices = Device::all();
        $groups = Group::all();
        $shifts = Shift::all();

        $statusList = $this->status($menuID, [1]);

        return view('content.crm.leave', compact('leaveList','statusList','devices','groups','shifts'));

    }

    public function leaveCreate(Request $request)
{
    $request->validate([
        'device_id' => 'required|integer',
        'group_id'  => 'required|integer',
        'shift_id'  => 'required|integer',
    ]);

    try {
        DB::beginTransaction();

        $exists = Leave::where('device_id', $request->device_id)
            ->where('group_id', $request->group_id)
            ->where('shift_id', $request->shift_id)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'This Device, Group and Shift combination already exists.'
            ], 422);
        }

        Leave::create([
            'device_id' => $request->device_id,
            'group_id'  => $request->group_id,
            'shift_id'  => $request->shift_id,
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Leave Created Successfully!'
        ], 200);

    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => 'Something went wrong!'
        ], 500);
    }
}


    public function leaveUpdate(Request $request)
{
    $request->validate([
        'leave_id' => 'required|integer',
        'entries' => 'required|array',
        'entries.*.day' => 'required|integer',
        'entries.*.month' => 'required|integer',
        'entries.*.year' => 'required|integer',
        'entries.*.note' => 'required|string',
    ]);

    try {
        DB::beginTransaction();

        $leaveId = $request->leave_id;
        $entries = collect($request->entries);

        if ($entries->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'No entries provided.'], 400);
        }

        // Assume all dates are from the same month/year (single calendar view)
        $month = $entries->first()['month'];
        $year = $entries->first()['year'];

        // Get all existing leave dates for the month/year
        $existing = LeaveDays::where('leave_id', $leaveId)
            ->where('month', $month)
            ->where('year', $year)
            ->get()
            ->map(fn($ld) => sprintf('%04d-%02d-%02d', $ld->year, $ld->month, $ld->day))
            ->toArray();

        $incomingDates = $entries->map(fn($entry) => sprintf('%04d-%02d-%02d', $entry['year'], $entry['month'], $entry['day']))->toArray();

        // Insert only the new dates
        foreach ($entries as $entry) {
            $formatted = sprintf('%04d-%02d-%02d', $entry['year'], $entry['month'], $entry['day']);

            if (!in_array($formatted, $existing)) {
                LeaveDays::create([
                    'leave_id' => $leaveId,
                    'day' => $entry['day'],
                    'month' => $entry['month'],
                    'year' => $entry['year'],
                    'note' => $entry['note'],
                ]);
            }
        }

        // Delete dates that are in DB but not in request (within the same month/year)
        $datesToDelete = array_diff($existing, $incomingDates);
        foreach ($datesToDelete as $dateStr) {
            [$y, $m, $d] = explode('-', $dateStr);

            LeaveDays::where('leave_id', $leaveId)
                ->where('day', (int)$d)
                ->where('month', (int)$m)
                ->where('year', (int)$y)
                ->delete();
        }

        DB::commit();

        return response()->json(['success' => true, 'message' => 'Leave Updated Successfully!'], 200);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
}


    public function getLeaveEvents(Request $request, $leaveId)
{
    $month = $request->query('month');
    $year = $request->query('year');

    $leaves = LeaveDays::where('leave_id', $leaveId)
        ->where('month', $month)
        ->where('year', $year)
        ->get(['day', 'month', 'year', 'note']);

    $events = $leaves->map(function ($leave) {
        return [
            'title' => '📝',
            'start' => sprintf('%04d-%02d-%02d', $leave->year, $leave->month, $leave->day),
            'color' => '#ffd1d1',
            'note' => $leave->note
        ];
    });

    return response()->json($events);
}


public function leaveDelete(Request $request)
{
    $request->validate([
        'leave_id' => 'required|integer',
        'dates' => 'required|array'
    ]);

    foreach ($request->dates as $dateStr) {
        try {
            [$year, $month, $day] = explode('-', $dateStr);

            LeaveDays::where('leave_id', $request->leave_id)
                ->where('day', (int) $day)
                ->where('month', (int) $month)
                ->where('year', (int) $year)
                ->delete();

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error processing date: ' . $dateStr
            ], 500);
        }
    }

    return response()->json([
        'success' => true,
        'message' => 'Leave(s) removed successfully!'
    ]);
}

public function departmentList(Request $request){
    $menuID = $request->id;

    $filterDateRange = $request->input('filter_date_range'); 
    $search = $request->input('search'); 
    
    $totalCountQuery = Department::query();
    $activeCountQuery = Department::query();
    $inActiveCountQuery = Department::query();

    $query = Department::with('statusInfo')->orderBy('id', 'desc');

   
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
                ->orWhereHas('statusInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");  
                });
                      
        });
    }

    $List = $query->paginate(100)->appends($request->query());

    $totalCount = $totalCountQuery->count();
    $activeCount = $activeCountQuery->where('status', 1)->count();
    $inActiveCount = $inActiveCountQuery->where('status',2)->count();

    $statusList = $this->status($menuID,[1]);
    
    return view('content.crm.department', compact('List','statusList','menuID','totalCount','activeCount','inActiveCount'));

    
}

public function departmentCreation(Request $request){
   
    $request->validate([
        'name' => 'required|string|unique:departments,name',        
    ]);
  
    try {
        // Start the transaction
        DB::beginTransaction();

        // Create new Gst entry in the Gst table
        $departemnt = Department::create([
            'name' => $request->name,            
            'description' => $request->description,
            'status' =>1,
        ]);

        
        DB::commit();

        return response()->json(['success' => true, 'message' => 'Department created successfully!'], 200);

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
}

public function departmentUpdation(Request $request){
    
    $request->validate([
            'name' => 'required|string|unique:departments,name,' . $request->id,
        ]);

    try {
        DB::beginTransaction();

        $id = $request->id;
       
        $departemnt= Department::find($id);

        if ($departemnt) {
            $departemnt->name = $request->name;                  
            $departemnt->description = $request->description;
            $departemnt->save();

            DB::commit();
    
           
            
        
            return response()->json(['success' => true, 'message' => 'Department updated successfully!'], 200);
        } else {
            return response()->json(['success' => false, 'message' => 'Not found!'], 404);
        }

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }     

}
 public function departmentStatusUpdate(Request $request){

        try {
            DB::beginTransaction();
    
            $id = $request->data1_id;
        
            $departemnt = Department::find($id);
         
        
            if ($departemnt) {
             
                $departemnt->status = $request->status;
                $departemnt->save();
    
                DB::commit();
        
                return response()->json(['success' => true, 'message' => 'Status Updated Successfully!'], 200);
            } else {
                return response()->json(['success' => false, 'message' => ' Not Found'], 404);
            }
    
         } catch (\Exception $e) {
        //     // Rollback the transaction on error
             if (DB::transactionLevel() > 0) {
                 DB::rollBack();
             }
    
             return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
         }     
    

    }

    // Email Configuration

    public function emailConfigurationList(Request $request)
{
    $menuID = $request->id;

    $reportType = $request->input('report_type');
    $frequency = $request->input('frequency');
    $statusId = $request->input('status_id', 0);
    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');

    $query = EmailConfiguration::with([
        'statusInfo',
        'createdByInfo:id,name',
        'updatedByInfo:id,name'
    ])->orderBy('id', 'desc');

    // Report Type Filter
    if (!empty($reportType)) {
        $query->where('report_type', $reportType);
    }

    // Frequency Filter
    if (!empty($frequency)) {
        $query->where('frequency', $frequency);
    }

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

            $query->where('email_to', 'LIKE', "%{$search}%")
                  ->orWhere('email_cc', 'LIKE', "%{$search}%")
                  ->orWhere('applicable_branches', 'LIKE', "%{$search}%")
                  ->orWhereHas('statusInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                  });
        });
    }

    $emailConfigurations = $query->paginate(10)->appends($request->query());

    // Dashboard Counts
    $totalCount = EmailConfiguration::count();

    $activeCount = EmailConfiguration::where('status', 1)->count();

    $inactiveCount = EmailConfiguration::where('status', 2)->count();

    // Status List
    $statusList = $this->status($menuID, [1]);

    return view(
        'content.crm.emailConfig-list',
        compact(
            'totalCount',
            'activeCount',
            'inactiveCount',
            'emailConfigurations',
            'statusList'
        )
    );
}

     public function emailCreate(Request $request)
{
    $request->validate([
        'report_type'      => 'required|integer',
        'frequency'        => 'required|integer',
        'send_time'        => 'required',
        'email_to'         => 'required|string',
              
       
    ]);

    try {

        DB::beginTransaction();

        $user = Auth::user();

        EmailConfiguration::create([
            'report_type'     => $request->report_type,
             'branch'     => $request->branch,
            'frequency'       => $request->frequency,
            'send_time'       => $request->send_time,
            'email_to'        => $request->email_to,
            'email_cc'        => $request->email_cc,
            'attachment_type' => 2,
            'status'          => 1,
            'created_by'      => $user->id,
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Email Configuration created successfully!'
        ], 200);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => 'Error : '.$e->getMessage()
        ], 400);
    }
}
 public function emailUpdate(Request $request){
        $request->validate([              
                'id' => 'required|integer'
                
            ]);

            try {                
                DB::beginTransaction();
            $data = EmailConfiguration::find($request->id);
            $user = Auth::user();
                        if($data){
               $data->report_type = $request->report_type;
             $data->branch     = $request->branch;
             $data->frequency = $request->frequency;
            $data->send_time  = $request->send_time;
            $data->email_to  = $request->email_to;
            $data->email_cc = $request->email_cc;              
                $data->updated_by = $user->id;
                $data->save();    
                            }
            DB::commit();

            return response()->json(['success' => true, 'message' => 'Updated successfully!'], 200);

            } catch (\Exception $e) {
                // Rollback the transaction on error
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }

                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
    }

 public function emailStatusUpdate(Request $request){

try {
            DB::beginTransaction();
    
            $id = $request->email_id;
        
            $device = Device::find($id);
            $user = Auth::user();
         
        
            if ($device) {
             
                $device->status = $request->status;
                $device->updated_by = $user->id;
                $device->save();
    
                DB::commit();
        
                return response()->json(['success' => true, 'message' => 'Status Updated Successfully!'], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Device Not Found'], 404);
            }
    
         } catch (\Exception $e) {
        //     // Rollback the transaction on error
             if (DB::transactionLevel() > 0) {
                 DB::rollBack();
             }
    
             return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
         }     
    
    }

    
}
