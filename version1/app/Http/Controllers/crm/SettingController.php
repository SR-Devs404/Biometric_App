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

        $request->validate([
            'name' => 'required|string',
            'company' => 'required|string',
            'email' => 'required|string|unique:users,email,' . $request->id,
            'mobile' => 'required|string|unique:users,mobile_no,' . $request->id,
            'id' => 'required',
        ]);
        try {
            DB::beginTransaction();
    
            $id = $request->id;
    
           $user = Auth::user();
    
            if($id != 0){
                $settings = Settings::find($id);

            }
            else{
                $settings = new Settings;

            }

                $settings->Name = $request->name;
                $settings->company =  $request->company;
                $settings->email = $request->email;
                $settings->mobile = $request->mobile;
                $settings->role_id = $request->role;
                if($id != 0){
                    $settings->updated_by = $user->id;
                }
                else{

                }
                $settings->save();
    
                DB::commit();
           
                return response()->json(['success' => true, 'message' => 'Settings update successfully'], 200);
            
    
        } catch (\Exception $e) {
            // Rollback the transaction on error
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }

    }
}
