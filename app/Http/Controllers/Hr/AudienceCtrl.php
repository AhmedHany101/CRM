<?php

namespace App\Http\Controllers\Hr;

use Carbon\Carbon;
use App\Models\Employee;
use App\Models\Atudience;
use Illuminate\Http\Request;
use App\Models\AtudeienceSetting;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class AudienceCtrl extends Controller
{
    //recorde Audience page
    public function recordeAudience()
    {
        $atudience=AtudeienceSetting::find(1);

        return view('Hr/Attendance/audienceRecorder',compact('atudience'));
    }
    //recorde Audience barcode or qrCode
 
    
    // public function recordAttendance(Request $request)
    // {
    //     $request->validate([
    //         'qr_code' => 'required|string|max:255',
    //     ]);
    
    //     // Find employee by barcode
    //     $employee = Employee::where('qr_code', $request->qr_code)->first();
    
    //     if (!$employee) {
    //         return response()->json(['message' => 'Employee not found!'], 404);
    //     }
    
    //     // Get last attendance record for today
    //     $lastRecord = Atudience::where('employee_id', $employee->id)
    //         ->whereDate('created_at', Carbon::today())
    //         ->latest()
    //         ->first();
    
    //     // Determine if it's an arrival (1) or departure (0)
    //     $type = (!$lastRecord || $lastRecord->type == 0) ? 1 : 0;
    
    //     // Save attendance record
    //     Atudience::create([
    //         'employee_id' => $employee->id,
    //         'type' => $type,
    //         'time' => now()->format('H:i:s'),
    //     ]);
    
    //     $status = ($type == 1) ? 'Checked In' : 'Checked Out';
    //     return response()->json(['message' => "Employee {$employee->name} {$status} successfully!"]);
    // }


 
    
    public function recordBarcodeAttendance(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string|max:255',
        ]);
    
        // Find employee by QR code
        $employee = Employee::where('barcode', $request->barcode)->first();
        if (!$employee) {
            return response()->json(['message' => 'لم يتم العثور على الموظف'], 404);
        }
    
        // Get the last attendance record
        $lastRecord = Atudience::where('employee_id', $employee->id)
            ->orderBy('created_at', 'desc')
            ->first();
        $atudience = AtudeienceSetting::find(1);

        $now = Carbon::now();
    
        if ($lastRecord) {
            $lastTime = Carbon::parse($lastRecord->created_at);
            $hoursSinceLast = $lastTime->diffInHours($now);
    
            if ($lastRecord->type == 0 && $hoursSinceLast < $atudience->last_action) {
                return response()->json(['message' => 'خطأ: يجب عليك الانتظار لمدة 16 ساعة بعد تسجيل الخروج قبل تسجيل الدخول مرة أخرى!'], 400);
            }
        }
    
        // Determine check-in or check-out
        $type = ($lastRecord && $lastRecord->type == 1) ? 0 : 1;
    
        // Save attendance record
        Atudience::create([
            'employee_id' => $employee->id,
            'type' => $type,
            'time' => $now->format('H:i:s'),
        ]);
    
        $status = ($type == 1) ? 'Checked In' : 'Checked Out';
        return response()->json(['message' => "Employee {$employee->name} {$status} successfully!"]);
    }
    public function QrAttendance(Request $request)
    {
        $request->validate([
            'qrCode' => 'required|string|max:255',
        ]);
    
        // Find employee by QR code
        // $table->tinyInteger('atudiences_type')->default(0)->comment('0->barcod,1=>qr_code,2=>two');

        $employee = Employee::where('qr_code', $request->qrCode)->first();
        if (!$employee) {
            return response()->json(['message' => 'لم يتم العثور على الموظف'], 404);
        }
    
        // Get the last attendance record
        $lastRecord = Atudience::where('employee_id', $employee->id)
            ->orderBy('created_at', 'desc')
            ->first();
        $atudience = AtudeienceSetting::find(1);

        $now = Carbon::now();
    
        if ($lastRecord) {
            $lastTime = Carbon::parse($lastRecord->created_at);
            $hoursSinceLast = $lastTime->diffInHours($now);
    
            if ($lastRecord->type == 0 && $hoursSinceLast < $atudience->last_action) {
                return response()->json(['message' => 'خطأ: يجب عليك الانتظار لمدة 16 ساعة بعد تسجيل الخروج قبل تسجيل الدخول مرة أخرى!'], 400);
            }
        }
    
        // Determine check-in or check-out
        $type = ($lastRecord && $lastRecord->type == 1) ? 0 : 1;
    
        // Save attendance record
        Atudience::create([
            'employee_id' => $employee->id,
            'type' => $type,
            'time' => $now->format('H:i:s'),
        ]);
    
        $status = ($type == 1) ? 'Checked In' : 'Checked Out';
        return response()->json(['message' => "Employee {$employee->name} {$status} successfully!"]);
    }
    //this Month Atudiences
    public function thisMonthAtudiences()
    {
        $thisMonth = now()->format('Y-m'); // Get current month in YYYY-MM format
    
        $attendanceData = DB::table('atudiences as a1')
            ->join('atudiences as a2', function ($join) {
                $join->on('a1.employee_id', '=', 'a2.employee_id')
                     ->whereRaw('DATE(a1.created_at) = DATE(a2.created_at)');
            })
            ->join('employees as e', 'a1.employee_id', '=', 'e.id') // Join with employees table
            ->whereRaw('a1.type = 1 AND a2.type = 0') // Attendance (1) and dismissal (0)
            ->where('a1.created_at', 'like', "$thisMonth%") // Filter by current month
            ->select(
                'e.name as employee_name', // Get employee name
                'a1.created_at as attend_datetime', // Full timestamp for attendance
                'a2.created_at as dismissal_datetime' // Full timestamp for dismissal
            )
            ->groupBy('employee_name', 'attend_datetime', 'dismissal_datetime')
            ->get();
    
        return view('Hr/Attendance/monthlyAttendance', compact('attendanceData'));
    }
    

    // Atudiences History

    public function atudiencesHistory()
    {
        $attendanceData = DB::table('atudiences as a1')
            ->join('atudiences as a2', function ($join) {
                $join->on('a1.employee_id', '=', 'a2.employee_id')
                     ->on(DB::raw('DATE(a1.created_at)'), '=', DB::raw('DATE(a2.created_at)'));
            })
            ->join('employees as e', 'a1.employee_id', '=', 'e.id') // Join with employees table
            ->whereRaw('a1.type = 1 AND a2.type = 0') // Ensure one is attendance (1) and the other is dismissal (0)
            ->select(
                'e.name as employee_name', // Get employee name
                'a1.created_at as attend_datetime', // Full timestamp for attendance
                'a2.created_at as dismissal_datetime' // Full timestamp for dismissal
            )
            ->groupBy('employee_name', 'attend_datetime', 'dismissal_datetime')
            ->get();
    
        return view('Hr/Attendance/monthlyAttendance', compact('attendanceData'));
    }
    
}
