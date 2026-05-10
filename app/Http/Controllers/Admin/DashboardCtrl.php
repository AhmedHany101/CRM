<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Problem;
use Illuminate\Http\Request;
use Carbon\Carbon; // Import Carbon for date manipulation

class DashboardCtrl extends Controller
{
    //admin dahboard
    public function adminDashboard()
    {
        $data = Problem::where('status', 0)->where('type',0)->orderBy('created_at', 'desc')->get();

        $clinetsNo=Client::count();
        $vistMonthly = Problem::whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year)->count();
        $vistYear = Problem::whereYear('created_at', Carbon::now()->year)->count();
        $clinetsNo = Client::count();

        return view('Dashboards.AdminDashboard',compact('clinetsNo','vistMonthly','vistYear','data'));
    }
    //admin dahboard
    public function supportDashboard()
    {
        $user=auth()->user();
        $data = Problem::where('status', 0)->where('type',0)->where('user_id',$user->id)->orderBy('created_at', 'desc')->get();
        $clinetsNo = Client::count();
        return view('Dashboards.SupportDashboard',compact('data'));
    }
}