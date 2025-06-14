<?php

namespace App\Http\Controllers\crm;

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
use App\Models\Gstpage;
use App\Models\Productcategory;
use App\Models\Productmaster;
use App\Models\Headerpage;
use App\Models\StatusCategory;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;


class CRMController extends Controller
{
     // Technology Module
    public function technologyList(Request $request)
{

    $menuID = $request->id;
    $technologyList = Technology::withCount([
        'techRoles as roleCount' => function ($query) {
            $query->selectRaw('count(*)');
        },
        'tenants as tenantCount' => function ($query) {
            $query->selectRaw('count(*)');
        }
    ])
    ->addSelect([
        // Comma-separated menu names
        'menuNames' => Menu::selectRaw('GROUP_CONCAT(menus.name ORDER BY menus.name ASC)')
            ->whereRaw('JSON_CONTAINS(technologies.menu, JSON_QUOTE(CAST(menus.id AS CHAR)))')
            ->limit(1),

        'subMenuNames' => Menu::selectRaw('GROUP_CONCAT(menus.name ORDER BY menus.name ASC)')
            ->whereRaw('JSON_CONTAINS(technologies.sub_menu, JSON_QUOTE(CAST(menus.id AS CHAR)))')
            ->limit(1),
        
        // Comma-separated role names from the roles table
        'roleNames' => TechnologyRole::selectRaw('GROUP_CONCAT(technology_roles.role ORDER BY technology_roles.role ASC)')
            ->whereColumn('technology_roles.tech_id', 'technologies.id')
            ->limit(1),
        
        // Comma-separated tenant names from the tenants table
        'tenantNames' => Tenant::selectRaw('GROUP_CONCAT(tenants.name ORDER BY tenants.name ASC)')
            ->whereColumn('tenants.tech_id', 'technologies.id')
            ->limit(1)
    ])
    ->selectRaw('json_length(menu) as menuCount')  
    ->selectRaw("IF(JSON_TYPE(sub_menu) = 'NULL', 0, json_length(sub_menu)) as submenuCount")
    ->paginate(10);

    Log::channel('custom_channel')->info('Tech:', ['structure' => $technologyList]);

    $menus = Menu::whereNull('parent_id')->get();
    $subMenus = Menu::whereNotNull('parent_id')->get();
    $roles = Role::all();

    return view('content.crm.technology-list', compact('technologyList', 'menus', 'roles', 'subMenus'));
}


    public function techCreation(Request $request)
{

    $request->validate([
        'name' => 'required|string',
        'roles' => 'required|array',
        'menus' => 'required|array',
    ]);

    try {
        DB::beginTransaction();

        // Creating the Technology record
        $techData = [
            'name' => $request->name,
            'menu' => json_encode($request->menus),
            'sub_menu' => json_encode($request->sub_menu),

        ];
        $tech = Technology::create($techData);

        Log::channel('custom_channel')->info('Tech:', ['structure' => $tech]);

        // Check if the technology record is successfully created
        if (!$tech || !$tech->id) {
            // Rollback and return error if tech record wasn't created properly
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Technology creation failed.'], 400);
        }

        // Now proceed to create TechnologyRoles
        $roles = $request->roles;

        foreach ($roles as $role) {
            TechnologyRole::create([
                'tech_id' => $tech->id, // Make sure $tech->id is available
                'role' => $role,
                'menu' => $request->menus,
                'sub_menu' => $request->sub_menu,
            ]);
        }

        DB::commit();

        return response()->json(['success' => true, 'message' => 'Technology created successfully!'], 200);
    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
}

public function techUpdate(Request $request)
{

    try {
        DB::beginTransaction();

        $id = $request->id;
       
        $tech = Technology::find($id);

        if ($tech) {
            $tech->name = $request->name ?: $tech->name;
            $tech->menu = !empty($request->menus) ? $request->menus : $tech->menus;
            $tech->sub_menu = !empty($request->sub_menus) ? $request->sub_menus : $tech->sub_menu;
            $tech->save();

            $roles = $request->roles ?? [];
            $techRoles = TechnologyRole::where('tech_id', $id)->pluck('role')->toArray();

            $rolesToAdd = array_diff($roles, $techRoles);
            
            $rolesToRemove = array_diff($techRoles, $roles);

        
            foreach ($rolesToAdd as $role) {
                TechnologyRole::create([
                    'tech_id' => $id,
                    'role' => $role,
                    'menu' => $tech->menu,
                    'sub_menu'=> $tech->sub_menu
                ]);
            }

            foreach ($rolesToRemove as $role) {
                TechnologyRole::where('tech_id', $id)->where('role', $role)->delete();
            }

            $technologyList = Technology::where('id',$id)->withCount([
                'techRoles as roleCount' => function ($query) {
                    $query->selectRaw('count(*)');
                },
                'tenants as tenantCount' => function ($query) {
                    $query->selectRaw('count(*)');
                }
            ])
            ->addSelect([
                // Comma-separated menu names
                'menuNames' => Menu::selectRaw('GROUP_CONCAT(menus.name ORDER BY menus.name ASC)')
                    ->whereRaw('JSON_CONTAINS(technologies.menu, JSON_QUOTE(CAST(menus.id AS CHAR)))')
                    ->limit(1),
        
                'subMenuNames' => Menu::selectRaw('GROUP_CONCAT(menus.name ORDER BY menus.name ASC)')
                    ->whereRaw('JSON_CONTAINS(technologies.sub_menu, JSON_QUOTE(CAST(menus.id AS CHAR)))')
                    ->limit(1),
                
                // Comma-separated role names from the roles table
                'roleNames' => TechnologyRole::selectRaw('GROUP_CONCAT(technology_roles.role ORDER BY technology_roles.role ASC)')
                    ->whereColumn('technology_roles.tech_id', 'technologies.id')
                    ->limit(1),
                
                // Comma-separated tenant names from the tenants table
                'tenantNames' => Tenant::selectRaw('GROUP_CONCAT(tenants.name ORDER BY tenants.name ASC)')
                    ->whereColumn('tenants.tech_id', 'technologies.id')
                    ->limit(1)
            ])
            ->first();
    
            DB::commit();
    
            $responseData = [
                'success' => true,
                'message' => 'Technology updated successfully!',
                'data' => [
                    'name' => $technologyList->name,
                    'roles' => $technologyList->roleNames,
                    'menu' => $technologyList->menuNames,
                    'sub_menu' => $technologyList->subMenuNames,
                    'tenants' => $technologyList->tenantNames,
                    'created_at' => $technologyList->created_at,
                    'updated_at' => $technologyList->updated_at,
                ]
            ];
        
            return response()->json($responseData, 200);        
        } else {
            return response()->json(['success' => false, 'message' => 'Technology not found!'], 404);
        }

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
}
          //Role Module
    public function roleList(Request $request){

        $menuID = $request->id;

        $user = Auth::user();

        $roleList = Role::with("statusInfo")->addSelect([
            // Comma-separated menu names
            'menuNames' => Menu::selectRaw('GROUP_CONCAT(menus.name ORDER BY menus.name ASC)')
                ->whereRaw('JSON_CONTAINS(roles.menu, JSON_QUOTE(CAST(menus.id AS CHAR)))')
                ->limit(1),
    
            'subMenuNames' => Menu::selectRaw('GROUP_CONCAT(menus.name ORDER BY menus.name ASC)')
                ->whereRaw('JSON_CONTAINS(roles.sub_menu, JSON_QUOTE(CAST(menus.id AS CHAR)))')
                ->limit(1)
        ])->paginate(10);

        $options = Options::all();

        if($user->id == 1){
            $menus = Menu::all();

        }
        else{
            $menus = Menu::where("super_admin",0)->get();

        }

        $menuCategory = StatusCategory::where('menu_id', $menuID)->first();

        $nonMenuCategory = StatusCategory::whereIn('id', [9])->pluck('id')->toArray();

        // Ensure menu category ID exists before merging
        $statusCategoryIds = array_merge($menuCategory ? [$menuCategory->id] : [], $nonMenuCategory ? [$nonMenuCategory] : []);

        // Query Status
        $statusList = Status::whereIn('category', $statusCategoryIds)->get();


        $types = CommonData::whereIn('id',[1,2])->get();        

        return view('content.crm.role-list', compact('roleList','options','menus','statusList','types'));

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

        $menus = Menu::whereNull('parent_id')->with('submenus:id,parent_id,name')->paginate(10);

        $menuHeaders = Menu::select('menuHeader')->where('is_active', 1)->distinct()->get();


        return view('content.crm.menu-list', compact('menus','menuHeaders'));

    }

    
    public function subMenuList(Request $request){

        $menuID = $request->id;

        $menus = Menu::whereNotNull('parent_id')->with('parent:id,name,parent_id')->paginate(10);

        $menuHeaders = Menu::select('menuHeader')->where('is_active', 1)->distinct()->get();

        $mainMenu = Menu::whereNull('parent_id')->get();

        return view('content.crm.subMenu-list', compact('menus','menuHeaders','mainMenu'));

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
    
            // Create new tenant entry in the tenants table
            $menu = Menu::create([
                'name' => $request->name,
                'url' => $request->url,
                'menuHeader' => $request->menuHeader,
                'slug' => $request->slug,
                'icon' => "menu-icon tf-icons mdi ".$request->icon,
                'is_active' => 1
            ]);

            $app = env('APP_ENV');

            if($app === "local"){

             DB::connection('live_mysql')->table('menus')->insert([
                'name' => $request->name,
                'url' => $request->url,
                'menuHeader' => $request->menuHeader,
                'slug' => $request->slug,
                'icon' => "menu-icon tf-icons mdi " . $request->icon,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
}
    
            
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

            $menu = Menu::create([
                'name' => $request->name,
                'url' => $request->url,
                'menuHeader' => $menuHeader->menuHeader,
                'parent_id' => $request->main_menu,
                'slug' => $request->slug,
                'icon' => "menu-icon tf-icons mdi ".$request->icon,
                'is_active' => 1
            ]);

            $app = env('APP_ENV');

                if($app === "local"){

            DB::connection('live_mysql')->table('menus')
                ->where('id', $request->main_menu)
                ->update([
                    'url' => null,
                    'slug' => $firstPart,
                    'updated_at' => now(),
                ]);

            // Create the new menu in live DB
            DB::connection('live_mysql')->table('menus')->insert([
                'name' => $request->name,
                'url' => $request->url,
                'menuHeader' => $menuHeader->menuHeader,
                'parent_id' => $request->main_menu,
                'slug' => $request->slug,
                'icon' => "menu-icon tf-icons mdi " . $request->icon,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
            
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

    public function techRolelist(Request $request){

        $menuID = $request->id;

        $techRoleList = TechnologyRole::with('tech:id,name')
        ->addSelect([
            // Comma-separated menu names
            'menuNames' => Menu::selectRaw('GROUP_CONCAT(menus.name ORDER BY menus.name ASC)')
                ->whereRaw('JSON_CONTAINS(technology_roles.menu, JSON_QUOTE(CAST(menus.id AS CHAR)))')
                ->limit(1),
    
            'subMenuNames' => Menu::selectRaw('GROUP_CONCAT(menus.name ORDER BY menus.name ASC)')
                ->whereRaw('JSON_CONTAINS(technology_roles.sub_menu, JSON_QUOTE(CAST(menus.id AS CHAR)))')
                ->limit(1),
        ])
        ->selectRaw('json_length(menu) as menuCount')  
        ->selectRaw("IF(JSON_TYPE(sub_menu) = 'NULL', 0, json_length(sub_menu)) as submenuCount")
        ->paginate(10);

        $menus = Menu::whereNull('parent_id')->get();

        $subMenus = Menu::whereNotNull('parent_id')->get();

        return view('content.crm.techRole-list', compact('techRoleList','menus','subMenus'));

    }
        //End
        // Status Module 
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

           if($app === "local"){
                DB::connection('live_mysql')->table('statuses')->insert([
                    'name' => $request->name,
                    'color' => $request->status_color,
                    'description' => $request->description,
                    'category' => $request->category,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
           }

            
    
            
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

                if($app === "local"){ 
                        DB::connection('live_mysql')->table('statuses')
                        ->where('id', $status->id) // Ensure you update the correct record
                        ->update([
                            'name' => $request->name,
                            'color' => $request->status_color,
                            'description' => $request->description ?: $status->description,
                            'category' => $request->category,
                            'updated_at' => now(),
                        ]);
                }    
                
            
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
     //End
    // Group Name Module
    public function groupList(Request $request){

        $groupList = Groupname::with('statusInfo')->with('userInfo:id,name')->with('commonInfo:id,name')->paginate(10);

        return view('content.crm.group-list', compact('groupList'));

    }
    public function groupCreation(Request $request){
       
        $request->validate([
            'group_name' => 'required|string|unique:groupnames,name',
            'group_type' => 'required',
           
        ]);
      $created_by = Auth::user()->id;
        try {
            // Start the transaction
            DB::beginTransaction();
    
            // Create new tenant entry in the tenants table
            $groupData = Groupname::create([
                'name' => $request->group_name,
                'created_by' => $created_by,
                'status' =>1,
                'type' => $request->group_type,
            ]);
    
            
            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Group created successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    

    }

    public function groupUpdation(Request $request){

        try {
            DB::beginTransaction();
    
            $id = $request->id;
           
            $group = Groupname::find($id);
    
            if ($group) {
                $group->name = $request->group_name ?: $group->name;
                $group->type = $request->group_type ?: $group->type;
                $group->save();
    
                DB::commit();
        
                $groupType = CommonData::find($group->type);
                $createdBy = User::find($group->created_by);
                $responseData = [
                    'success' => true,
                    'message' => 'Group updated successfully!',
                    'data' => [
                        'groupName' => $group->name,
                        'groupType' => $groupType->name,
                        'createdBy' => $createdBy->name,
                        'created_at' => $group->created_at,
                        'updated_at' => $group->updated_at,
                        'id' => $group->id,
                        'type'=> $group->type,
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

     // GST  Module
     public function gstList(Request $request){

        $menuID = $request->id;

        $gstList = Gstpage::with('statusInfo')->with('userInfo:id,name')->with('updatedByInfo:id,name')->paginate(10);

        return view('content.crm.gst-list', compact('gstList'));

    }
    public function gstCreation(Request $request){
       
        $request->validate([
            'gst_name' => 'required|string|unique:gstpages,name',
            
           
        ]);
      $created_by = Auth::user()->id;
        try {
            // Start the transaction
            DB::beginTransaction();
    
            // Create new tenant entry in the tenants table
            $gstData = Gstpage::create([
                'name' => $request->gst_name,
                'created_by' => $created_by,
                'status' =>1,
                'sgst' => $request->sgst,
                'cgst' => $request->cgst,
                'igst' => $request->igst,
                'description' => $request->description,
            ]);
    
            
            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'GST Info created successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    

    }
    public function gstUpdation(Request $request){
        

        try {
            DB::beginTransaction();
    
            $id = $request->id;
           
            $gst = Gstpage::find($id);
            $updated_by = Auth::user()->id;
    
            if ($gst) {
                $gst->name = $request->gst_name ?: $gst->name;
                $gst->sgst = $request->sgst ?: $gst->sgst;
                $gst->cgst = $request->cgst ?: $gst->cgst;
                $gst->igst = $request->igst ?: $gst->igst;
                $gst->description = $request->description ?: $gst->description;
                $gst->updated_by =$updated_by;
                $gst->save();
    
                DB::commit();
        
               
                $createdBy = User::find($gst->created_by);
                $updatedBy = User::find($gst->updated_by);
                $responseData = [
                    'success' => true,
                    'message' => 'GST updated successfully!',
                    'data' => [
                        'gstName' => $gst->name,
                        'sgst' => $gst->sgst,
                        'cgst' => $gst->cgst,
                        'igst' => $gst->igst,
                        'description' => $gst->description,

                        'createdBy' => $createdBy->name,
                        'updatedBy' => $updatedBy->name,
                        'created_at' => $gst->created_at,
                        'updated_at' => $gst->updated_at,
                        'id' => $gst->id,
                        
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

     // Product Category  Module
     public function productCategoryList(Request $request){

        $menuID = $request->id;

        $categoryList = Productcategory::with('statusInfo')->with('userInfo:id,name')->with('updatedByInfo:id,name')->paginate(10);


        return view('content.crm.productCategory', compact('categoryList'));

    }
    public function productCategoryCreation(Request $request){
       
        $request->validate([
            'category_name' => 'required|string|unique:productcategories,name',
            
           
        ]);
      $created_by = Auth::user()->id;
        try {
            // Start the transaction
            DB::beginTransaction();
    
            // Create new tenant entry in the tenants table
            $categoryData = Productcategory::create([
                'name' => $request->category_name,
                'created_by' => $created_by,
                'status' =>1,
            ]);
    
            
            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Category Info created successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    

    }
    public function productCategoryUpdation(Request $request){
        

        try {
            DB::beginTransaction();
    
            $id = $request->id;
           
            $category = Productcategory::find($id);
            $updated_by = Auth::user()->id;
    
            if ($category) {
                $category->name = $request->category_name ?: $category->name;
               
                $category->description = $request->description ?: $category->description;
                $category->updated_by =$updated_by;
                $category->save();
    
                DB::commit();
        
               
                $createdBy = User::find($category->created_by);
                $updatedBy = User::find($category->updated_by);
                $responseData = [
                    'success' => true,
                    'message' => 'Category updated successfully!',
                    'data' => [
                        'categoryName' => $category->name,
                       'description' => $category->description,
                        'createdBy' => $createdBy->name,
                        'updatedBy' => $updatedBy->name,
                        'created_at' => $category->created_at,
                        'updated_at' => $category->updated_at,
                        'id' => $category->id,
                        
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

// Product Master  Module
public function productList(Request $request){

        $menuID = $request->id;

        $category = $request->input('category', 0);  
        $product = $request->input('product', 0);  
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');    

        $totalProductQuery = Productmaster::query();
        $commonProductQuery = Productmaster::query();
        $hsnPendingQuery = Productmaster::query();
        $ratePendingQuery = Productmaster::query();


        $query = Productmaster::with(['statusInfo','userInfo:id,name','updatedByInfo:id,name','categoryInfo:id,name','gstInfo:id,name'])->orderBy('id', 'desc');

        if ($category != 0) {

            $query->where('categoryid', $category);

            $totalProductQuery->where('categoryid', $category);
            $hsnPendingQuery->where('categoryid', $category);
            $ratePendingQuery->where('categoryid', $category);
        }
     
        if ($product != 0) {
            $query->where('id', $product);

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
                      ->orWhere('hsncode', 'LIKE', "%{$search}%")
                      ->orWhere('rate', 'LIKE', "%{$search}%")
                    ->orWhereHas('categoryInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
            
                    })

                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            });
        }

        $productList = $query->paginate(10)->appends($request->query());

        $totalProduct = $totalProductQuery->count();
        $commonProduct = $commonProductQuery->where('categoryid',42)->count();
        $hsnPending = $hsnPendingQuery->whereNull('hsncode')->count();
        $ratePending = $ratePendingQuery->where('rate',0)->count();

    $productCategory = Productcategory::all();
    
    if($category != 0){
        $products = Productmaster::where('categoryid',$category)->get();
    }
    else{
        $products = Productmaster::all();
    }
    

    $productGst = Gstpage::all();

    $menuCategory = StatusCategory::where('menu_id', $menuID)->first();
$nonMenuCategory = StatusCategory::whereIn('id', [9, 10])->pluck('id')->toArray();

// Ensure menu category ID exists before merging
$statusCategoryIds = array_merge($menuCategory ? [$menuCategory->id] : [], $nonMenuCategory);
        // Query Status
    $statusList = Status::whereIn('category', $statusCategoryIds)->get();


    return view('content.crm.productMaster', compact('totalProduct','commonProduct','hsnPending','ratePending','productList','productCategory','productGst','products','statusList'));

}

public function productCreation(Request $request){
       
    $request->validate([
        'product_name' => 'required|string',
        'hsncode' => 'required|string',
        'categoryid' => 'required|integer', 
        'sgst' => 'required|numeric',
        'cgst' => 'required|numeric',
        'price' => 'required|numeric',  
    ]);
  $created_by = Auth::user()->id;
    try {
        // Start the transaction
        DB::beginTransaction();

        $gst = $request->sgst + $request->cgst;
        // Create new tenant entry in the tenants table
        $status = 1;
        if($request->price == 0){
            $status = 20;
        }
        $productData = Productmaster::create([
            'name' => $request->product_name,
            'hsncode' => $request->hsncode,
            'categoryid' => $request->categoryid,
            'rate' => $request->price,
            'sgst' => $request->sgst,
            'cgst' => $request->cgst,
            'gst' => $gst,
            'igst' => $request->igst ?? 0,
            'created_by' => $created_by,
            'status' => $status,
          
        ]);

        
        DB::commit();

        return response()->json(['success' => true, 'message' => 'Product Added successfully!'], 200);

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }


}
public function productUpdation(Request $request){
    
   // dd($request);

   try {
        DB::beginTransaction();

        $id = $request->id;
       
        $product = Productmaster::find($id);
        $updated_by = Auth::user()->id;
        $gst = $request->sgst + $request->cgst;
        $status = 1;
        if($request->price == 0){
            $status = 20;
        }
        if ($product) {
            $product->name = $request->name ?: $product->name;
            $product->hsncode = $request->hsn ?: $product->hsncode;
            $product->categoryid = $request->categoryid ?: $product->categoryid;
            $product->gst = $gst;
            $product->sgst = $request->sgst ?: $product->sgst;
            $product->cgst = $request->cgst ?: $product->cgst;
            $product->igst = $request->igst ?: $product->igst;
            $product->rate = $request->price ?: 0;
            $product->status = $status;
            $product->updated_by = $updated_by;
            $product->save();

            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Product Updated successfully!'], 200);
        } else {
            return response()->json(['success' => false, 'message' => 'Status not found!'], 404);
        }

     } catch (\Exception $e) {
    //     // Rollback the transaction on error
         if (DB::transactionLevel() > 0) {
             DB::rollBack();
         }

         return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
     }     

}

// Header Master  Module
public function headerList(Request $request){

    $menuID = $request->id;

    $filterDateRange = $request->input('filter_date_range'); 
    $search = $request->input('search');  
   

    $query = Headerpage::with('statusInfo')->with('userInfo:id,name')->with('updatedByInfo:id,name')->orderBy('id', 'desc');

    if (!empty($filterDateRange)) {
        // Split the date range into start and end date
        $dates = explode(' to ', $filterDateRange);
        if (count($dates) == 2) {
            $startDate = $dates[0];
            $endDate = $dates[1];

            // Filter the query based on the date range
            $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);

        }
    }
    

    if (!empty($search)) {
        $query->where(function ($query) use ($search) {
            $query->where('name', 'LIKE', "%{$search}%")
                  ->orWhereHas('userInfo', function ($q) use ($search) {
                      $q->where('name', 'LIKE', "%{$search}%");  
                  });
                  
        });
    }

    $headerList = $query->paginate(10)->appends($request->query());


    return view('content.crm.headerPage', compact('headerList'));

}
public function headerCreation(Request $request){
       
    $request->validate([
        'header_name' => 'required|string|unique:headerpages,name',
        
       
    ]);
  $created_by = Auth::user()->id;
    try {
        // Start the transaction
        DB::beginTransaction();

        // Create new tenant entry in the tenants table
        $headerData = Headerpage::create([
            'name' => $request->header_name,
            'created_by' => $created_by,
            'status' =>1,
            'description' => $request->description,
        ]);

        
        DB::commit();

        return response()->json(['success' => true, 'message' => 'Header Info created successfully!'], 200);

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }


}
public function headerUpdation(Request $request){
        

    try {
        DB::beginTransaction();

        $id = $request->id;
       
        $header = Headerpage::find($id);
        $updated_by = Auth::user()->id;

        if ($header) {
            $header->name = $request->header_name ?: $header->name;
           
            $header->description = $request->description ?: $header->description;
            $header->updated_by =$updated_by;
            $header->save();

            DB::commit();
    
           
            $createdBy = User::find($header->created_by);
            $updatedBy = User::find($header->updated_by);
            $responseData = [
                'success' => true,
                'message' => 'header updated successfully!',
                'data' => [
                    'headerName' => $header->name,
                   'description' => $header->description,
                    'createdBy' => $createdBy->name,
                    'updatedBy' => $updatedBy->name,
                    'created_at' => $header->created_at,
                    'updated_at' => $header->updated_at,
                    'id' => $header->id,
                    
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

                if($app === "local"){ 
                         DB::connection('live_mysql')->table('status_categories')->insert([
        'name' => $request->name,
        'menu_id' => $request->menu,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
        }    
                
        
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

                if($app === "local"){ 
                        DB::connection('live_mysql')
                        ->table('status_categories')
                        ->where('id', $statusCategory->id)
                        ->update([
                            'name' => $request->name,
                            'menu_id' => $request->menu,
                            'updated_at' => now(),
                        ]);
                }    
                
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
    
}
