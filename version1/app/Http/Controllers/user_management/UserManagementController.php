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
use App\Models\BankDetails;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Facades\Image;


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
        try {
            DB::beginTransaction();
    
            $id = $request->id;

           $user = Auth::user();

            $userData = User::find($id);
    
            if ($userData) {
                $userData->name = $request->name ?: $userData->name;
                $userData->email = $request->email ?: $userData->name;
                $userData->user_id = $request->emp_id ?: $userData->user_id;
                $userData->role_id = $request->role ?: $userData->role_id;
                $userData->mobile_no = $request->mobile ?: $userData->mobile_no;
                $userData->updated_by = $user->id;
                $userData->save();
    
                DB::commit();
        
                $responseData = [
                    'success' => true,
                    'message' => 'User updated successfully!',
                    'data' => [
                        'id' => $userData->id,
                        'name' => $userData->name,
                        'emp_id' => $userData->user_id,
                        'email' => $userData->email,
                        'mobile_no' => $userData->mobile_no,
                        'role' => $userData->roleInfo->role,
                        'role_id' =>$userData->role_id,
                        'created_by'=> $userData->createdByInfo->name,
                        'update_by'=> $userData->updatedByInfo->name,
                        'created_at' => $userData->created_at,
                        'updated_at' => $userData->updated_at,
                    ]
                ];
            
                return response()->json($responseData, 200);        
            } else {
                return response()->json(['success' => false, 'message' => 'userData not found!'], 404);
            }
    
        } catch (\Exception $e) {
            // Rollback the transaction on error
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    }

    public function clientList(){

        $clientList = User::where('type',1)->with(['statusInfo','roleInfo:id,role','createdByInfo:id,name','updatedByInfo:id,name','bankInfo.createdByInfo:id,name','bankInfo.updatedByInfo:id,name'])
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

        $roles = Role::where('type',1)->get();

        return view('content.user-management.client-list', compact('clientList','options','roles','menus','subMenus'));

    }

    public function clientAdd(){

        $roles = Role::where('type',1)->get();

        return view('content.user-management.client-creation', compact('roles'));
    }
    public function clientCreation(Request $request){
        //dd($request);
        $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'client_id' => 'required|string|unique:users,user_id',
            'email' => 'required|string|unique:users,email',
            'mobile' => 'required|string|unique:users,mobile_no',
            'role' => 'required',
            // Optionally validate bank details fields if provided
            'bank_name' => 'nullable|string',
            'account_number' => 'nullable|string',
            'ifsc_code' => 'nullable|string',
            'bank_address' => 'nullable|string',
            'branch' => 'nullable|string',
            'company' => 'nullable|string',
            'contact_no' => 'nullable|string',
            'contact_person' => 'nullable|string'
        ]);

        $user = Auth::user();
        $role = $request->role;

        $roleData = Role::find($role);

        try {
            // Start the transaction
            DB::beginTransaction();
    
            $client = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'name' => trim($request->first_name . " " . $request->last_name),
                'user_id' => $request->client_id,
                'menu'=> $roleData->menu,
                'sub_menu'=> $roleData->sub_menu,
                'option'=> $roleData->option,
                'status'=> 1,
                'password' =>Hash::make($request->emp_id),
                'role_id' => $role,
                'created_by'=> $user->id,
                'type' => $roleData->type,
                'email' => $request->email,
                'mobile_no' => $request->mobile,
                'company' => $request->company,
                'contact_no'=> $request->contact_no,
                'contact_person'=> $request->contact_person
            ]);
    
            if (!empty($request->bank_name) && 
            !empty($request->ac_no) && 
            !empty($request->ifsc)) {
    
            // Create bank details if all fields are filled
            $bankDetails = BankDetails::create([
                'user_id' => $client->id, // Assuming you link bank details to the client
                'name' => $request->bank_name,
                'ac_no' => $request->ac_no,
                'ifsc' => $request->ifsc,
                'address' => $request->bank_address,
                'branch' => $request->branch,
                'status' => 1,
                'created_by' => $user->id

            ]);
        }      
            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Client created successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error uiuoirewruwoerwe
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    

    }

    public function addBank(Request $request){

        $request->validate([
            'bank_name' => 'required|string',
            'ac_no' => 'required|string',
            'ifsc' => 'required|string',
            'bank_address' => 'nullable|string',
            'branch' => 'nullable|string',
            
        ]);


        $user = Auth::user();

        $id = $request->id;
        try {
            // Start the transaction
            DB::beginTransaction();
    
        $bankDetails = BankDetails::create([
            'user_id' => $id,
            'name' => $request->bank_name,
            'ac_no' => $request->ac_no,
            'ifsc' => $request->ifsc,
            'address' => $request->bank_address,
            'branch' => $request->branch,
            'status' => 1,
            'created_by' => $user->id
        ]);

        DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Bank created successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error uiuoirewruwoerwe
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    }

    public function updateBank(Request $request){
        
        try {
            DB::beginTransaction();
    
            $id = $request->id;

           $user = Auth::user();

            $bankData = BankDetails::find($id);
    
            if ($bankData) {
                $bankData->name = $request->name ?: $bankData->name;
                $bankData->ac_no = $request->ac_no ?: $bankData->ac_no;
                $bankData->ifsc = $request->ifsc ?: $bankData->ifsc;
                $bankData->branch = $request->branch ?: $bankData->branch;
                $bankData->address = $request->bank_address ?: $bankData->address;
                $bankData->updated_by = $user->id;
                $bankData->save();
    
                DB::commit();
        
                $responseData = [
                    'success' => true,
                    'message' => 'Bank Details successfully!',
                    'data' => [
                        'id' => $bankData->id,
                        'name' => $bankData->name,
                        'ac_no' => $bankData->ac_no,
                        'ifsc' => $bankData->ifsc,
                        'branch' => $bankData->branch,
                        'address' => $bankData->address,
                        'created_by'=> $bankData->createdByInfo->name,
                        'updated_by'=> $bankData->updatedByInfo->name,
                        'created_at' => $bankData->created_at,
                        'updated_at' => $bankData->updated_at,
                    ]
                ];
            
                return response()->json($responseData, 200);        
            } else {
                return response()->json(['success' => false, 'message' => 'Bank Data not found!'], 404);
            }
    
        } catch (\Exception $e) {
            // Rollback the transaction on error
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    }

    public function dataDeletion(Request $request)
{
    $request->validate([
        'id' => 'required',
        'type' => 'required|string',
    ]);

    $id = $request->id;
    $type = $request->type;
    $user = Auth::user();
    try {
        DB::beginTransaction();

    if($type = "user"){
        $userData = User::find($id);
        if($userData){
            $bankData = BankDetails::where('user_id',$userData->id)->first();
            if($bankData){
                $bankData->updated_by = $user->id;
                $bankData->save();
                $bankData->delete();    
            }
            $userData->updated_by = $user->id;
            $userData->save();
            $userData->delete();   

            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Data Binned successfully!'], 200);

        }
        else{
            return response()->json([
                'success' => false,
                'message' => 'Data Not Found',
            ], 404);
    
        }
    }
    else {
        return response()->json([
            'success' => false,
            'message' => 'Undefined Type',
        ], 404);
    }

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
}

public function accountSettings(Request $request,$id){

    $data = User::find($id);
    
    if($data->type == 1){
        $roles = Role::where('type',1)->get();

    }
    else{
        $roles = Role::where('type',2)->get();

    }
    
    return view('content.pages.pages-account-settings-account',compact('roles','data'));

}

public function getProfileImage($data)
{
    if (empty($data->profile_image)) {
        // Get the initials from first and last name
        $firstNameInitial = strtoupper($data->first_name[0]);
        $lastNameInitial = strtoupper($data->last_name[0]);
        $initials = $firstNameInitial . $lastNameInitial;

        // Generate a random background color
        $bgColor = $this->getRandomColor();

        // Create an image with the random background color and initials text
        $img = Image::canvas(120, 120, $bgColor)
            ->text($initials, 60, 60, function($font) {
                $font->file(public_path('path_to_font/arial.ttf')); // Optional custom font
                $font->size(48);
                $font->color('#FFFFFF'); // White text for good contrast
                $font->align('center');
                $font->valign('center');
            });

        // Save the generated image to a public directory
        $img->save(public_path('uploads/profile_images/default_' . $data->id . '.png'));

        // Return the path to the generated image
        return asset('uploads/profile_images/default_' . $data->id . '.png');
    } else {
        return asset('uploads/profile_images/' . $data->profile_image);
    }
}

// Function to generate a random color in hexadecimal format
private function getRandomColor()
{
    $randomColor = sprintf('#%06X', mt_rand(0, 0xFFFFFF));
    return $randomColor;
}    
}
