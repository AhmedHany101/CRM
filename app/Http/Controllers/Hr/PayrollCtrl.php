<?php

namespace App\Http\Controllers\Hr;

use App\Models\Advance;
use App\Models\Payroll;
use Illuminate\Http\Request;
use App\Models\AtudeienceSetting;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;

class PayrollCtrl extends Controller
{
    //save payroll
    public function savePayroll(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'totalSalary' => 'required',
            'totalAdvance' => 'required|numeric',
            'bonusHours' => 'nullable|numeric',
            'discountHours' => 'nullable|numeric',
            'costPerDay' => 'nullable|numeric',
            'costPerHour' => 'nullable|numeric',
            'bonusRate' => 'nullable|numeric',
            'discountRate' => 'nullable|numeric',
            'totalHoursWorked' => 'required',
            'totalDaysAttended' => 'required|numeric',
            'nextMonthAdvance' => 'nullable|numeric',
            'extraHour' => 'nullable|numeric',
        ]);
        try {

            // Save payroll record
            $payroll = new Payroll();
            $atudeience_settings = AtudeienceSetting::first();

            $payroll->employee_id = $request->employee_id;
            $payroll->month = now()->format('Y-m'); // Store the current payroll month
            $payroll->salary = $request->totalSalary;
            $payroll->final_salary = $request->totalSalary;
            $payroll->discount = $request->discountRate;
            $payroll->bons = $request->bonusRate;
            $payroll->hours_work = $request->totalHoursWorked;
            $payroll->extra_work_hours = $request->extraHour;
            $payroll->absence_days = $atudeience_settings->work_days - $request->totalDaysAttended;
            $payroll->attend_days = $request->totalDaysAttended;
            $payroll->discount_hours = $request->discountHours;
            $payroll->bons_hours = $request->bonusHours;
            $payroll->advance = $request->totalAdvance;
            $payroll->save();
            // Update all advances of this employee from status 0 to 1
            Advance::where('employee_id', $request->employee_id)
                ->where('status', 0)
                ->update(['status' => 1, 'payroll_id' => $payroll->id]);

            return redirect()->back()->with('success', 'تم حفظ بيانات الرواتب بنجاح!');
        } catch (\Exception $e) {
            // Log the error details
            Log::error('Error saving project:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()->withErrors(['error' => 'فشل في حفظ البيانات']);
        }
    }
    //delete payroll
    public function deletePayroll($encryptId)
    {
        $id = Crypt::decryptString($encryptId);
        $data = Payroll::find($id);
        if (!$data) {
            return redirect()->back()->with(['error' => 'فشل في جلب البيانات']);
        }
        Advance::where('payroll_id', $data->id)
        ->where('status', 1)
        ->update(['status' => 0, 'payroll_id' => null]);
        $data->delete();
        return redirect()->back()->with('success', 'تم حذف بيانات الرواتب بنجاح!');

    }
    
}
