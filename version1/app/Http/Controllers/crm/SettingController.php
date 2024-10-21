<?php

namespace App\Http\Controllers\crm;
use App\Http\Controllers\Controller;
use App\Models\CommonData;
use App\Models\Settings;
use App\Models\ThemecolorPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class SettingController extends Controller
{
    //
    public function appSettings(){

        $settings = Settings::first();

        return view('content.crm.settings', compact('settings'));

    }

    public function basicInfo(Request $request){

        // Validate the incoming request
        $request->validate([
            'name' => 'required|string',
            'company' => 'required|string',
            'email' => 'required|string',
            'mobile' => 'required|string',
            'id' => 'required|integer',
        ]);

        DB::beginTransaction();

        $user = Auth::user();
        $id = $request->id;

        try {
            // Prepare the data to be saved or updated
            $data = [
                'Name' => $request->name,
                'company' => $request->company,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'role_id' => $request->role,
            ];

            // Add `updated_by` or `created_by` depending on the ID
            if ($id != 0) {
                $data['updated_by'] = $user->id;
            } else {
                $data['created_by'] = $user->id;
            }

            // Update if exists, otherwise create new
            Settings::updateOrCreate(['id' => $id], $data);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Settings updated successfully'], 200);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    }

    public function updateProfile(Request $request){

    $request->validate([
        'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB max size
        'id' => 'required|integer',
    ]);

    try {
        DB::beginTransaction();

        $id = $request->id;

        if($id != 0){
            $settings = Settings::find($request->id); // Retrieve the user by ID
            $profileImageName = $settings->icon_path; // Get the current profile image name
    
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
                $settings->icon_path = $profileImageName;
                $settings->icon_name = $profileImageName;
                $settings->save();
            }
    
        }
        else{
            
            if ($request->hasFile('profile_image')) {
    
                $newProfileImage = $request->file('profile_image');
                $profileImageName = time() . '.' . $newProfileImage->getClientOriginalExtension();
                $newProfileImage->storeAs('', $profileImageName, 'profile_images');
    
                $settings = Settings::create(['icon_path'=> $profileImageName,'icon_name'=> $profileImageName]);
            }
        }
        
        DB::commit();

        return response()->json(['success' => true, 'message' => 'Profile updated successfully'], 200);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
}


}
