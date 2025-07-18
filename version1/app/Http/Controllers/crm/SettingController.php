<?php

namespace App\Http\Controllers\crm;
use App\Http\Controllers\Controller;
use App\Models\CommonData;
use App\Models\Settings;
use App\Models\ThemeColorPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendApiToken;

class SettingController extends Controller
{
    //
    public function appSettings(){

        $settings = Settings::first();

        $theme = ThemeColorPage::first();

        return view('content.crm.settings', compact('settings','theme'));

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
                'website' => $request->website,
                'youtube_link' => $request->youtube_link,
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


    public function themeUpdate(Request $request){

        $request->validate([
            'primary_color' => 'required|string',
            'hover_color' => 'required|string',
            'focus_color' => 'required|string',
            'text_color' => 'required|string',
            'id' => 'required|integer',
        ]);
    
        DB::beginTransaction();
    
        $user = Auth::user();
        $id = $request->id;
    
        try {
            // Prepare the data to be saved or updated
            $data = [
                'primaryColor' => $request->primary_color,
                'hoverColor' => $request->hover_color,
                'focusColor' => $request->focus_color,
                'textColor' => $request->text_color,
            ];
    
            // Add `updated_by` or `created_by` depending on the ID
            if ($id != 0) {
                $data['updated_by'] = $user->id;
            } else {
                $data['created_by'] = $user->id;
            }
    
            // Update if exists, otherwise create new
            ThemeColorPage::updateOrCreate(['id' => $id], $data);
    
            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Theme updated successfully'], 200);
    
        } catch (\Exception $e) {
            DB::rollBack();
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }

    }

    public function live(Request $request){

        $request->validate([
            'live' => 'required|integer',
        ]);
    
        DB::beginTransaction();
    
        $user = Auth::user();
        $id = $request->id;
    
        try {
            // Prepare the data to be saved or updated

            $settings = Settings::first();

            if($settings){
                $settings->live = $request->live;
                $settings->updated_by = $user->id;
                $settings->save();
            }
            
    
            DB::commit();

            if($request->live == 1){
                return response()->json(['success' => true, 'message' => 'Changed to Live'], 200);
            }
            else{
                return response()->json(['success' => true, 'message' => 'Changed to Offline'], 200);
            }
    
        } catch (\Exception $e) {
            DB::rollBack();
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }

    }
    public function apiInfo(Request $request){
    
        DB::beginTransaction();
    
        $user = Auth::user();
        $id = $request->id;
    
        try {
            // Prepare the data to be saved or updated

            $settings = Settings::first();

            if($settings){
                $apiToken = substr(str_shuffle(
                    '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*()_+=-'
                ), 0, 20);
                $settings->api_url = env('APP_URL');
                $settings->api_token = Hash::make($apiToken);
                $settings->updated_by = $user->id;
                $settings->save();

                 $companyName = $settings->company;

                 $apiUrl = env('APP_URL');

                Mail::to($settings->email)->send(new SendApiToken($apiToken, $companyName, $apiUrl));

            }
            
    
            DB::commit();

    
                return response()->json(['success' => true, 'message' => 'API Generated'], 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }

    }
}
