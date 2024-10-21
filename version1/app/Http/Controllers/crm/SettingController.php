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

}
