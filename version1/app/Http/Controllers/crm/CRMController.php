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

class CRMController extends Controller
{

    public function technologyList(){

        $technologyList = Technology::all();

    }

    public function roleList(){

        $roleList = ROle::all();
    }

    public function menuList(){
        
        $menus = Menu::paginate(10);

        return view('content.crm.menu-list', compact('menus'));

    }
}
