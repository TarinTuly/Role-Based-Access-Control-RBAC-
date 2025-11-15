<?php

namespace App\Http\Controllers\Admin;

use App\Models\AdminActivity;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Spatie\Activitylog\Models\Activity;
use App\Models\Todo;
use App\Models\User;
use App\Models\Admin;
use Auth;

class DashboardController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:admin');
    }


    public function index(Request $req)
    {
        
        $admin=Admin::where('id',Auth::id())->first();
        $admin->visit()->withSession();

        $page_title = 'Dashboard';
        $page_description = 'This is the base Admin Panel of Tork';
        $all_menu = ActiveModelData('App\Models\AdminMenu');


        $stored_todos=Todo::orderBy('id','desc')->get();
        $todos=[];
        foreach($stored_todos as $todo)
        {
            $todos[]=(object)[
                'id' => $todo->id,
                'name' => $todo->task,
                'is_complete' => $todo->is_complete,
                'check_class' =>$todo->is_complete? "checkbox-light-primary":"checkbox-light-danger",
                'bullet_class' =>$todo->is_complete? "bg-primary":"bg-danger",

            ];
        }

        $users=User::orderBy('id','desc')->get();
        $new_arrivals=[];
        foreach($users as $user)
        {
            $new_arrivals[]=(object)[
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_verified' => $user->email_verified_at? 1:0
            ];
        }


        $todays_visitors=Admin::popularToday()->get();

        
        if(Auth::user()->isSuperAdmin())
        {
            $activities = Activity::orderBy('id', 'desc')->where('causer_id','!=',Null)->take(10)->get();
        }
        else
        {
            $activities = Activity::orderBy('id', 'desc')->where('causer_id',Auth::user()->id)->take(10)->get();
            if(!$activities) 
            {
                $activities=[];
            }

        }

        $activities=mapActivity($activities)?? [];
        
        $data=[
            'all_menu'  => $all_menu,
            'todos'  => $todos,
            'new_arrivals'  => $new_arrivals,
            'todays_visitors'  => $todays_visitors,
            'activities' => $activities
        ];
 
        return view('admin.dashboard.index', compact('page_title', 'page_description', 'data'));
    }

    
}
