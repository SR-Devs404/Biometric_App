<?php

namespace App\Http\Controllers\user_management;

use App\Http\Controllers\Controller;
use App\Models\CommonData;
use App\Models\Productmaster;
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
use App\Models\BillingSr;
use App\Models\EstimateAkc;
use App\Models\EstimateServiceAkc;
use App\Models\EstimationSr;
use App\Models\Expense;
use App\Models\Hosting;
use App\Models\JobListSr;
use App\Models\OrderSr;
use App\Models\PurchaseSr;
use App\Models\StockSr;
use App\Models\LaptopDetails;
use App\Models\LaptopSr;
use App\Models\PurchaseOrder;
use App\Models\PurchaseReturn;
use App\Models\SalesOpen;
use App\Models\StatusCategory;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;


class UserManagementController extends Controller
{
    public function userList(Request $request){

        $menuID = $request->id;

        $role = $request->input('user_role', 0);  
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');    



        $query = User::where('type',2)->with(['statusInfo','roleInfo:id,role','createdByInfo:id,name','updatedByInfo:id,name'])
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
            
            
        ])->orderBy('id', 'desc');


        if ($role != 0) {
            $query->where('role_id', $role); 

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
                      ->orWhere('mobile_no', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%")
                      ->orWhereHas('roleInfo', function ($q) use ($search) {
                          $q->where('role', 'LIKE', "%{$search}%");
                      });
            });
        }

        $userList = $query->paginate(10)->appends($request->query());

        $totalCount = User::where('type',2)->count();

        $adminCount = User::where('type',2)->where('role_id',1)->count();

        $managerCount = User::where('type',2)->where('role_id',2)->count();

        $employeeCount = User::where('type',2)->where('role_id',3)->count();

        $options = Options::all();

        $menus = Menu::whereNull('parent_id')->get();

        $subMenus = Menu::whereNotNull('parent_id')->get();

        $roles = Role::where('type',2)->get();

        $nonMenuCategory = StatusCategory::where('id', 9)->first();

        // Extract IDs
        $statusCategoryIds = [$nonMenuCategory->id];

        // Query Status
        $statusList = Status::whereIn('category', $statusCategoryIds)->get();



        return view('content.user-management.user-list', compact('totalCount','adminCount','managerCount','employeeCount','userList','options','roles','menus','subMenus','statusList'));

    }

    public function userCreation(Request $request){
        $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'nullable|string|unique:users,email',
            'mobile' => 'required|numeric|unique:users,mobile_no',
            'role' => 'required',
            'address' => 'nullable|string',

        ]);

        $user = Auth::user();
        $role = $request->role;

        $roleData = Role::find($role);

        try {
            // Start the transaction
            DB::beginTransaction();

            $profileImagePath = $this->generateProfileImage($request->first_name, $request->last_name);

            $UserCount = User::where('type',2)->withTrashed()->count();

            $userID = "E-". $UserCount + 1;

            $client = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'name' => trim($request->first_name . " " . $request->last_name),
                'user_id' => $userID,
                'menu'=> $roleData->menu,
                'sub_menu'=> $roleData->sub_menu,
                'option'=> $roleData->option,
                'status'=> 1,
                'password' => Hash::make("Welcome@123"),
                'role_id' => $role,
                'created_by'=> $user->id,
                'type' => $roleData->type,
                'email' => $request->email,
                'mobile_no' => $request->mobile,
                'profile_image' => $profileImagePath,
                'address' => $request->address,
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
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'nullable|string|email|unique:users,email,' . $request->id,
            'mobile' => 'required|string|unique:users,mobile_no,' . $request->id,
            'role' => 'required',
        ]);
        try {
            DB::beginTransaction();
    
            $userID = $request->id;

           $user = Auth::user();
    
            $user = User::find($userID);
    
            $roleData = Role::find($request->role);

            if(!empty($request->first_name)){
                $name = trim($request->first_name . " " . $request->last_name);
            }
            else{
                $name = $request->name;
            }
    
            if ($user) {
                $user->first_name = $request->first_name;
                $user->last_name =  $request->last_name;
                $user->name = $name;
                $user->menu = $roleData->menu;
                $user->sub_menu = $roleData->sub_menu;
                $user->option = $roleData->option;
                $user->role_id = $request->role;
                $user->mobile_no = $request->mobile;
                $user->address = $request->address;
                $user->updated_by = $user->id;
                $user->email = $request->email;
                $user->save();
            }

            
            
                DB::commit();
                return response()->json(['success' => true, 'message' => 'Employee Data Update Successfully'], 200);
            
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
    }

    public function clientList(Request $request){

        $role = $request->input('client_role', 0);  
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');    



        $query = User::where('type',1)->with(['statusInfo','roleInfo:id,role','createdByInfo:id,name','updatedByInfo:id,name','bankInfo.createdByInfo:id,name','bankInfo.updatedByInfo:id,name'])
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
            
            
        ])->orderBy('id', 'desc');


        if ($role != 0) {
            $query->where('role_id', $role); 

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
                      ->orWhere('mobile_no', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%")
                      ->orWhereHas('roleInfo', function ($q) use ($search) {
                          $q->where('role', 'LIKE', "%{$search}%");
                      });
            });
        }

        $clientList = $query->paginate(10)->appends($request->query());

        $totalClientCount = User::where('type',1)->count();

        $clientCount = User::where('type',1)->where('role_id',4)->count();

        $suplierCount = User::where('type',1)->where('role_id',5)->count();

        $suplierClientCount = User::where('type',1)->where('role_id',6)->count();

        $options = Options::all();

        $menus = Menu::whereNull('parent_id')->get();

        $subMenus = Menu::whereNotNull('parent_id')->get();

        $roles = Role::where('type',1)->get();

        $statusList = Status::all();

        return view('content.user-management.client-list', compact('statusList','suplierCount','suplierClientCount','clientCount','totalClientCount','clientList','options','roles','menus','subMenus'));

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
            'email' => 'nullable|string|unique:users,email',
            'mobile' => 'required|numeric|unique:users,mobile_no',
            'role' => 'required',
            'gst_no' => 'nullable|string',
            // Optionally validate bank details fields if provided
            'bank_name' => 'nullable|string',
            'ac_no' => 'nullable|string',
            'ifsc' => 'nullable|string',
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

            $profileImagePath = $this->generateProfileImage($request->first_name, $request->last_name);

            $UserCount = User::where('type',1)->withTrashed()->count();

            $userID = "C-". $UserCount + 1;

            $client = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'name' => trim($request->first_name . " " . $request->last_name),
                'user_id' => $userID,
                'menu'=> $roleData->menu,
                'sub_menu'=> $roleData->sub_menu,
                'option'=> $roleData->option,
                'status'=> 1,
                'password' =>Hash::make("Welcome@123"),
                'role_id' => $role,
                'created_by'=> $user->id,
                'type' => $roleData->type,
                'email' => $request->email,
                'mobile_no' => $request->mobile,
                'company' => $request->company,
                'contact_no'=> $request->contact_no,
                'contact_person'=> $request->contact_person,
                'profile_image' => $profileImagePath,
                'gst_no' => $request->gst_no,
                'address' => $request->address,

                'billing_name' => $request->billing_name ?? trim($request->first_name . " " . $request->last_name),
                'billing_mobile' => $request->billing_mobile ?? $request->mobile,
                'billing_address' => $request->billing_address ?? $request->address,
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

    public function clientUpdation(Request $request){

        $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'nullable|string|email|unique:users,email,' . $request->client_id,
            'mobile' => 'required|string|unique:users,mobile_no,' . $request->client_id,
            'role' => 'required',
        ]);
        try {
            DB::beginTransaction();
    
            $clientID = $request->client_id;
    
            $bankID = $request->bank_id;

           $user = Auth::user();
    
            $client = User::find($clientID);
    
            $roleData = Role::find($request->role);

            if(!empty($request->first_name)){
                $name = trim($request->first_name . " " . $request->last_name);
            }
            else{
                $name = $request->name;
            }
    
            if ($client) {
                $client->first_name = $request->first_name;
                $client->last_name =  $request->last_name;
                $client->name = $name;
                $client->menu = $roleData->menu;
                $client->sub_menu = $roleData->menu;
                $client->option = $roleData->option;
                $client->role_id = $request->role;
                $client->mobile_no = $request->mobile;
                $client->address = $request->address;
                $client->updated_by = $user->id;
                $client->company = $request->company;
                $client->contact_no = $request->contact_no;
                $client->contact_person = $request->contact_person;
                $client->email = $request->email;
                $client->gst_no = $request->gst_no;
                $client->billing_name = $request->billing_name;
                $client->billing_mobile = $request->billing_mobile;
                $client->billing_address = $request->billing_address;
                $client->save();
            }

            if($bankID == 0){
                if (!empty($request->bank_name) && !empty($request->ac_no) && !empty($request->ifsc)) {
            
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
            }
            else{

                $bankDetails = BankDetails::find($bankID);
                if($bankDetails){

                       $bankDetails->user_id = $client->id; // Assuming you link bank details to the client
                       $bankDetails->name = $request->bank_name;
                       $bankDetails->ac_no = $request->ac_no;
                       $bankDetails->ifsc = $request->ifsc;
                       $bankDetails->address = $request->bank_address;
                       $bankDetails->branch = $request->branch;
                       $bankDetails->status = 1;
                       $bankDetails->updated_by = $user->id;
                       $bankDetails->save();

                }
            }
            
                DB::commit();
                return response()->json(['success' => true, 'message' => 'Client Data Update Successfully'], 200);
            
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
    }

    public function generateProfileImage($firstName, $lastName)
{
    // Set the image size
    $width = 120;
    $height = 120;

    // Generate initials from first and last name
    $initials = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));

    // Create a blank image
    $image = imagecreatetruecolor($width, $height);
    if ($image === false) {
        Log::error('Failed to create image resource.');
        return null; // Handle error
    }

    // Generate a random background color
    $backgroundColor = $this->generateRandomColorGD();
    imagefill($image, 0, 0, $backgroundColor);

    // Set the text color (white)
    $textColor = imagecolorallocate($image, 255, 255, 255);

    // Set the path to the local font file
    $fontPath = public_path('assets/static/SpaceGrotesk-Bold.ttf'); // Update this path

    // Set the font size
    $fontSize = 30; // Adjust this size for larger text

    // Calculate the bounding box for the text
    $boundingBox = imagettfbbox($fontSize, 0, $fontPath, $initials);
    $textWidth = $boundingBox[2] - $boundingBox[0]; // Width of the text
    $textHeight = $boundingBox[1] - $boundingBox[7]; // Height of the text

    // Calculate the position of the text (centered)
    $x = ($width - $textWidth) / 2;
    $y = ($height - $textHeight) / 2 + $textHeight; // Adjust y position to account for baseline

    // Add initials text to the image using the TrueType font
    imagettftext($image, $fontSize, 0, $x, $y, $textColor, $fontPath, $initials);

    // Generate a unique file name
    $profileImageName = uniqid() . '.png';

    // Define the path to save the image in the public directory
    $profileImagePath = 'profile_images/' . $profileImageName;

    // Ensure directory exists
    if (!File::exists(public_path('profile_images'))) {
        File::makeDirectory(public_path('profile_images'), 0755, true);
    }

    // Save the image directly to a file in the public directory
    if (!imagepng($image, public_path($profileImagePath))) {
        Log::error('Failed to create PNG image.');
        return null; // Return null or handle error appropriately
    }

    Log::info('Profile image saved at: ' . $profileImagePath);

    // Free memory
    imagedestroy($image);

    // Return the path of the saved image for later use
    return $profileImageName;
}

// Random color generator for GD
public function generateRandomColorGD()
{
    // Generate random RGB values
    return imagecolorallocate(imagecreatetruecolor(1, 1), rand(0, 255), rand(0, 255), rand(0, 255));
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

public function accountUpdate(Request $request){
    $request->validate([
        'firstName' => 'required|string',
        'lastName' => 'required|string',
        'email' => 'required|string|unique:users,email,' . $request->id,
        'mobile' => 'required|string|unique:users,mobile_no,' . $request->id,
        'role' => 'required',
    ]);
    try {
        DB::beginTransaction();

        $id = $request->id;

       $user = Auth::user();

        $userData = User::find($id);

        $roleData = Role::find($request->role);

        if ($userData) {
            $userData->first_name = $request->firstName;
            $userData->last_name =  $request->lastName;
            $userData->name = trim($request->firstName . " " . $request->lastName);
            $userData->menu = $roleData->menu;
            $userData->sub_menu = $roleData->menu;
            $userData->option = $roleData->option;
            $userData->role_id = $request->role;
            $userData->mobile_no = $request->mobile;
            $userData->address = $request->address;
            $userData->updated_by = $user->id;
            $userData->save();

            DB::commit();
       
            return response()->json(['success' => true, 'message' => 'Account Data update successfully'], 200);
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

public function updateProfile(Request $request)
{
    $request->validate([
        'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB max size
    ]);

    try {
        DB::beginTransaction();

        $user = User::find($request->id); // Retrieve the user by ID
        $profileImageName = $user->profile_image; // Get the current profile image name

        if ($request->hasFile('profile_image')) {
            // Delete the old image if it exists
            if ($profileImageName && Storage::disk('profile_images')->exists($profileImageName)) {
                Storage::disk('profile_images')->delete($profileImageName);
            }

            // Store the new image using the profile_images disk
            $newProfileImage = $request->file('profile_image');
            $profileImageName = time() . '.' . $newProfileImage->getClientOriginalExtension();
            $newProfileImage->storeAs('', $profileImageName, 'profile_images');

            // Update the user data
            $user->profile_image = $profileImageName;
            $user->save();
        }

        DB::commit();

        return response()->json(['success' => true, 'message' => 'Profile updated successfully'], 200);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
}

public function bankDetails(Request $request,$id){

    $data = BankDetails::where('user_id',$id)->first();

    return view('content.pages.pages-bank-details',compact('data','id'));


}

public function theme(Request $request)
{
    $request->validate([
        'theme' => 'required|in:0,1', // Only allow 0 or 1
    ]);

    try {
        DB::beginTransaction();

        $id = Auth::user()->id;

        $user = User::find($id);
        if ($user) {
            $user->theme = $request->theme;
            $user->updated_by = $user->id;
            $user->save();
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Theme switching successfully!',
        ], 200);

    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage(),
        ], 400);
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

    if($type == "user"){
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
    elseif($type == "estimate"){
        $estimate = EstimateAkc::find($id);
        if($estimate){
            $estimateService = EstimateServiceAkc::where('est_id',$estimate->id)->get();
            foreach($estimateService as $estService){
                $estService->updated_by = $user->id;
                $estService->save();
                $estService->delete();    
            }
            $estimate->updated_by = $user->id;
            $estimate->save();
            $estimate->delete();   

            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Deleted successfully!'], 200);

        }
        else{
            return response()->json([
                'success' => false,
                'message' => 'Data Not Found',
            ], 404);
    
        }
    }
    elseif($type == "status"){
        $status = Status::find($id);
        if($status){
            
            $status->delete();   

            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Deleted successfully!'], 200);

        }
        else{
            return response()->json([
                'success' => false,
                'message' => 'Data Not Found',
            ], 404);
    
        }
    }
    elseif($type == "stock"){
        $stock = StockSr::find($id);
        if($stock){
            $stock->deleted_by = $user->id;
            $stock->save();
            $stock->delete();   

            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Deleted successfully!'], 200);

        }
        else{
            return response()->json([
                'success' => false,
                'message' => 'Data Not Found',
            ], 404);
    
        }
    }
    elseif($type == "sales"){
        $billing = BillingSr::find($id);
        if($billing){
            
            $billing->delete();   

            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Deleted successfully!'], 200);

        }
        else{
            return response()->json([
                'success' => false,
                'message' => 'Data Not Found',
            ], 404);
    
        }
    }
    elseif($type == "job"){
        $job = JobListSr::find($id);
        if($job){
            $job->deleted_by = $user->id;
            $job->save();
            $job->delete();   

            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Deleted successfully!'], 200);

        }
        else{
            return response()->json([
                'success' => false,
                'message' => 'Data Not Found',
            ], 404);
    
        }
    }
    elseif($type == "order"){
        $order = OrderSr::find($id);
        if($order){
            $order->deleted_by = $user->id;
            $order->save();
            $order->delete();   

            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Deleted successfully!'], 200);

        }
        else{
            return response()->json([
                'success' => false,
                'message' => 'Data Not Found',
            ], 404);
    
        }
    }
    elseif($type == "purchase"){
        $purchase = PurchaseSr::find($id);
        if($purchase){
            $purchase->deleted_by = $user->id;
            $purchase->save();
            $purchase->purchaseItemInfo()->delete();
            $purchase->delete();   

            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Deleted successfully!'], 200);

        }
        else{
            return response()->json([
                'success' => false,
                'message' => 'Data Not Found',
            ], 404);
    
        }
    }
    elseif($type == "laptopEntry"){
        $purchase = LaptopSr::find($id);
        if($purchase){
        
            $purchase->delete();   

            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Deleted successfully!'], 200);

        }
        else{
            return response()->json([
                'success' => false,
                'message' => 'Data Not Found',
            ], 404);
    
        }
    }
    elseif($type == "laptopList"){
        $purchase = LaptopDetails::find($id);
        if($purchase){
        
            $purchase->delete();   

            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Deleted successfully!'], 200);

        }
        else{
            return response()->json([
                'success' => false,
                'message' => 'Data Not Found',
            ], 404);
    
        }
    }
    elseif($type == "estimate_sr"){
        $estimate = EstimationSr::find($id);
        if($estimate){
            $estimate->deleted_by = $user->id;
            $estimate->save();
            $estimate->estimateItemInfo()->forceDelete();
            $estimate->delete();   

            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Deleted successfully!'], 200);

        }
        else{
            return response()->json([
                'success' => false,
                'message' => 'Data Not Found',
            ], 404);
    
        }
    }
    elseif($type == "product"){
        $product = Productmaster::find($id);
        if($product){
            $product->delete();   

            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Deleted successfully!'], 200);

        }
        else{
            return response()->json([
                'success' => false,
                'message' => 'Data Not Found',
            ], 404);
    
        }
    }
    elseif($type == "expense"){
        $expense = Expense::find($id);
        if($expense){
            $expense->delete();   

            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Deleted successfully!'], 200);

        }
        else{
            return response()->json([
                'success' => false,
                'message' => 'Data Not Found',
            ], 404);
    
        }
    }
    elseif($type == "hosting"){
        $hosting = Hosting::find($id);
        if($hosting){
            $hosting->delete();   

            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Deleted successfully!'], 200);

        }
        else{
            return response()->json([
                'success' => false,
                'message' => 'Data Not Found',
            ], 404);
    
        }
    }
    elseif($type == "purchase_order"){
        $purchaseOrder = PurchaseOrder::find($id);
        if($purchaseOrder){
            $purchaseOrder->delete();   

            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Deleted successfully!'], 200);

        }
        else{
            return response()->json([
                'success' => false,
                'message' => 'Data Not Found',
            ], 404);
    
        }
    }
    elseif($type == "purchase_return"){
        $purchaseReturn = PurchaseReturn::find($id);
        if($purchaseReturn){


            $existingItemIds = $purchaseReturn->purchaseItemInfo()->pluck('id')->toArray();
    

            if (!empty($existingItemIds)) {

                $delete = $purchaseReturn->purchaseItemInfo()
                            ->whereIn('id', $existingItemIds)
                            ->pluck('purchase_item_id')
                            ->toArray();
                // Restore the related StockSr records
                StockSr::withTrashed()
                    ->whereIn('purchase_item_id', $delete)
                    ->restore();            
        }

            $purchaseReturn->delete();   

            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Deleted successfully!'], 200);

        }
        else{
            return response()->json([
                'success' => false,
                'message' => 'Data Not Found',
            ], 404);
    
        }
    }
    elseif($type == "salesOpen"){
        $salesOpen = SalesOpen::find($id);
        if($salesOpen){
            $salesOpen->delete();   

            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Deleted successfully!'], 200);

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
    
}
