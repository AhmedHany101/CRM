<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ErrorLog;
use App\Models\LogActivitie;
use App\Models\LogActivity;
use App\Models\LoginHistory;
use Illuminate\Http\Request;

class SystemLogsCtrl extends Controller
{
    //daliy actvity logs
    public function activityLogs()
    {
        $logs=LogActivitie::orderBy('created_at', 'desc')->get();
        return view('SystemLogs.daliyLogs',compact('logs'));
    }
    //error activity logs
    public function errorLogs()
    {
        $logs=ErrorLog::orderBy('created_at', 'desc')->get();
        return view('SystemLogs.errorLogs',compact('logs'));
    }
    //login Logs
    public function loginLogs()
    {
        $logs=LoginHistory::orderBy('created_at', 'desc')->get();
        return view('SystemLogs.loginLogs',compact('logs'));
    }
}
