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

public function prefixSuffix(Request $request){
    $request->validate([
        'est_prefix' => 'required|string',
        'est_suffix' => 'required|string',
        'pre_inv_prefix' => 'required|string',
        'pre_inv_suffix' => 'required|string',
        'inv_prefix' => 'required|string',
        'inv_suffix' => 'required|string',
        'purchase_prefix' => 'required|string',
        'order_prefix' => 'required|string',
        'job_prefix' => 'required|string',
        'gst_percentage' => 'required|integer',
        'id' => 'required|integer',
    ]);

    DB::beginTransaction();

    $user = Auth::user();
    $id = $request->id;

    try {
        // Prepare the data to be saved or updated
        $data = [
            'estimation_prefix' => $request->est_prefix,
            'estimation_sufix' => $request->est_suffix,
            'invoice_prefix' => $request->inv_prefix,
            'invoice_sufix' => $request->inv_suffix,
            'preinvoice_prefix' => $request->pre_inv_prefix,
            'purchase_prefix' => $request->purchase_prefix,
            'order_prefix' => $request->order_prefix,
            'job_prefix' => $request->job_prefix,
            'gst_percentage' => $request->gst_percentage,
            'invoice_count' => $request->invoice_count,
            'job_count' => $request->job_count,
            'purchase_return_count' => $request->purchase_return_count,
            'purchase_return_suffix' => $request->purchase_return_suffix,
            'purchase_return_prefix' => $request->purchase_return_prefix,
            'purchase_order_count' => $request->purchase_order_count,
            'purchase_order_suffix' => $request->purchase_order_suffix,
            'purchase_order_prefix' => $request->purchase_order_prefix,
            'sales_open_prefix' => $request->sales_open_prefix,
            'sales_open_suffix' => $request->sales_open_suffix,
            'sales_open_count' => $request->sales_open_count,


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

        return response()->json(['success' => true, 'message' => 'Prefix & Suffix updated successfully'], 200);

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
}
