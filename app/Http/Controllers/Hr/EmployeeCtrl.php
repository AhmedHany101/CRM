<?php

namespace App\Http\Controllers\Hr;

use App\Models\User;
use App\Models\Salary;
use App\Models\Employee;
use App\Models\Department;
use App\Models\EmployeeFile;
use Illuminate\Http\Request;
use App\Models\Specialization;
use App\Traits\UploadFileTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;
use App\Http\Requests\Employee\EmployeeStore;
use App\Http\Requests\Employee\EmployeeUpdate;
use App\Models\Advance;
use App\Models\AtudeienceSetting;
use App\Models\Payroll;
use App\Models\PayrollSetting;

class EmployeeCtrl extends Controller
{
    use UploadFileTrait;
    //emplyee page
    public function employee()
    {
        $data = Employee::get();
        return view('HR/Employee/employes', compact('data'));
    }
    //add emplyee page
    public function addEmployee()
    {
        $department = Department::where('status', 1)->get();
        $specializations = Specialization::where('status', 1)->get();
        $users = User::get();
        return view('HR/Employee/addEmployee', compact('department', 'specializations', 'users'));
    }
    //save epmlpyee
    public function saveEmployee(EmployeeStore $request)
    {
        DB::beginTransaction(); // Start a transaction
        $validatedData = $request->validated();

        try {
            // Create the employee first
            $employee = Employee::create($validatedData);

            // Assign barcode & QR code
            $employee->barcode = str_pad(mt_rand(0, 9999999999), 7, '0', STR_PAD_LEFT);
            $employee->qr_code = str_pad(mt_rand(0, 9999999999), 7, '0', STR_PAD_LEFT);

            // Save updated values
            $employee->save();
            $this->salary($employee->id, $validatedData);
            if ($request->hasFile('files')) {

                $this->saveFiles($employee->id, $validatedData);
            }
            // Commit the transaction AFTER everything is successful
            DB::commit();

            return redirect()->back()->with('success', 'تم حفظ البيانات بنجاح');
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback transaction on failure

            // Log the error details
            Log::error('Error saving employee:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()->withErrors(['error' => 'فشل في حفظ البيانات']);
        }
    }
    private function saveFiles($employeeId, $validatedData)
    {
        if (isset($validatedData['files']) && count($validatedData['files']) > 0) {
            foreach ($validatedData['files'] as $index => $file) {
                // Get the file name
                $filename = $validatedData['filename'][$index] ?? 'غير معرف';

                // Call the method to upload the file
                $folder = 'uploads/employeeFiles';
                $filePath = $this->uploadFile($file, $folder);

                // You can save the file information (e.g., name and path) into the database
                // For example:
                $userFile = new EmployeeFile(); // Assuming you have a UserFile model
                $userFile->employee_id  = $employeeId;
                $userFile->name = $filename;
                $userFile->file = $filePath;
                $userFile->save();
            }
        }
    }
    private function salary($employeeId, $validatedData)
    {
        $salary = new Salary();
        $salary->employee_id  = $employeeId; // Corrected field
        $salary->salary = $validatedData['salary'] ?? 0;
        $salary->cost_per_day = $validatedData['cost_per_day'] ?? 0;
        $salary->cost_per_hour = $validatedData['cost_per_hour'] ?? 0;
        $salary->bons_hour = $validatedData['bons_hour'] ?? 0;
        $salary->discount_hour = $validatedData['discount_hour'] ?? 0;
        $salary->save(); // Save to database
    }
   
    //add employee extra files
    public function deleteFiles($fileId)
    {
        $file = EmployeeFile::findOrFail($fileId);
        if (file_exists(public_path($file->file))) {
            unlink(public_path($file->file));
        }
        $file->delete();
        return redirect()->back()->with('success', 'تم حذف الملف بنجاح');
    }
    //employee Data
    public function employeeData($encryptId)
    {
        $id = Crypt::decryptString($encryptId);
        $data = Employee::find($id);

        if (!$data) {
            return redirect()->back()->with(['error' => 'فشل في جلب البيانات']);
        }

        // Fetch all attendance records (keeping your original query)
        $attendanceData = DB::table('atudiences as a1')
            ->join('atudiences as a2', function ($join) {
                $join->on('a1.employee_id', '=', 'a2.employee_id')
                    ->on(DB::raw('DATE(a1.created_at)'), '=', DB::raw('DATE(a2.created_at)'));
            })
            ->where('a1.employee_id', $id)
            ->whereRaw('a1.type = 1 AND a2.type = 0')
            ->select(
                'a1.created_at as attend_datetime',
                'a2.created_at as dismissal_datetime'
            )
            ->groupBy('attend_datetime', 'dismissal_datetime')
            ->get();

        // Get the current month and year
        $currentMonth = now()->month;
        $currentYear = now()->year;

        // Calculate total days attended and total working hours/minutes for the current month
        $attendanceSummary = DB::table('atudiences as a1')
            ->join('atudiences as a2', function ($join) {
                $join->on('a1.employee_id', '=', 'a2.employee_id')
                    ->on(DB::raw('DATE(a1.created_at)'), '=', DB::raw('DATE(a2.created_at)'));
            })
            ->where('a1.employee_id', $id)
            ->whereRaw('a1.type = 1 AND a2.type = 0')
            ->whereMonth('a1.created_at', $currentMonth)
            ->whereYear('a1.created_at', $currentYear)
            ->select(
                DB::raw('COUNT(DISTINCT DATE(a1.created_at)) as total_days_attended'), // Count distinct days
                DB::raw('SUM(TIMESTAMPDIFF(MINUTE, a1.created_at, a2.created_at)) as total_minutes_worked') // Sum working minutes
            )
            ->first();

        // Extract results
        $totalDaysAttended = $attendanceSummary->total_days_attended ?? 0;
        $totalMinutesWorked = $attendanceSummary->total_minutes_worked ?? 0;

        // Convert total minutes to hours and minutes format
        $totalHoursWorked = floor($totalMinutesWorked / 60) . 'h ' . ($totalMinutesWorked % 60) . 'm';
        $payrollSetting = PayrollSetting::first();
        $advance = Advance::where('employee_id', $id)
            ->orderBy('created_at', 'desc') // Order by created_at in descending order (newest first)
            ->get();
        $totalAdvance = Advance::where('employee_id', $id)
            ->where('status', 0) // Filter only records with status = 0
            ->sum('advance'); // Sum the 'advance' column
        $lastPayroll = Payroll::where('employee_id', $id)
            ->latest()
            ->first();

        if ($lastPayroll && $lastPayroll->created_at->diffInDays(now()) <= 28) {
            $statusPayroll = 1;
        } else {
            $statusPayroll = 0; // Default status if no payroll exists within 28 days
        }
        $atudeience_settings=AtudeienceSetting::first();
        $totalHourWork=$atudeience_settings->shift_hours * $atudeience_settings->work_days;
        $payroll=Payroll::where('employee_id',$id)->get();
        return view('HR/Employee/employeeInfo', compact('payrollSetting', 'data', 'attendanceData', 'totalDaysAttended', 'totalHoursWorked', 'advance', 'totalAdvance','statusPayroll','totalHourWork','payroll'));
    }


    //edite emplyee page
    public function editeEmployee($encryptId)
    {
        $id = Crypt::decryptString($encryptId);
        $data = Employee::find($id);
        if (!$data) {
            return redirect()->back()->with(['error' => 'فشل في جلب البيانات']);
        }
        $users = User::get();

        $department = Department::where('status', 1)->get();
        $specializations = Specialization::where('status', 1)->get();
        return view('HR/Employee/editeEmployee', compact('data', 'users', 'specializations'));
    }
    //delete emplyee page
    public function deleteEmployee($encryptId)
    {
        $id = Crypt::decryptString($encryptId);
        $data = Employee::find($id);
        if (!$data) {
            return redirect()->back()->with(['error' => 'فشل في جلب البيانات']);
        }
        foreach($data->files as $file)
        {
            if (file_exists(public_path($file->file))) {
                unlink(public_path($file->file));
            }
            $file->delete();
        }
        $data->delete();
        return redirect()->back()->with('success', 'تم حذف البيانات بنجاح');
    }
    // //Employee Trush
    // public function employeeTrush()
    // {
    //     $date = Employee::onlyTrashed()->get();
    //     return view('HR/Employee/trushedEmployee', compact('date'));
    // }
    // //restore Employee 
    // public function restoreEmployee($encryptId)
    // {
    //     try {
    //         $id = Crypt::decryptString($encryptId);
    //         $data = Employee::onlyTrashed()->where('id', $id)->firstOrFail();
    //         if ($data) {
    //             $data->restore();
    //             return redirect()->back()->with('success', 'تم استرجاع البيانات بنجاح');
    //         } else {
    //             return redirect()->back()->with('error', 'هذا البيانات غير موجود');
    //         }
    //     } catch (\Exception $e) {
    //         //  ErrorLog::create([
    //         //      'message' => $e->getMessage(),
    //         //      'stack_trace' => $e->getTraceAsString(),
    //         //  ]);
    //         return redirect()->back()->with('error', 'حدث خطأ');
    //     }
    // }
    // Update Employee
    public function updateEmployee(EmployeeUpdate $request)
    {
        DB::beginTransaction(); // Start a transaction
        $validatedData = $request->validated();

        try {
            // Retrieve the employee first
            $employee = Employee::findOrFail($validatedData['id']); // Ensure 'id' is in the request

            // Update employee data
            $employee->update($validatedData);

            // Update salary data
            $this->Updatasalary($employee->id, $validatedData);

            // Handle file uploads if they exist
            if ($request->hasFile('files')) {
                $this->saveFiles($employee->id, $validatedData);
            }

            // Commit the transaction AFTER everything is successful
            DB::commit();

            return redirect()->back()->with('success', 'تم حفظ البيانات بنجاح');
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback transaction on failure

            // Log the error details
            Log::error('Error updating employee:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()->withErrors(['error' => 'فشل في حفظ البيانات']);
        }
    }

    // Update salary data
    private function Updatasalary($employeeId, $validatedData)
    {
        $salary = Salary::where('employee_id', $employeeId)->first();

        if (!$salary) {
            throw new \Exception('بيانات المستخدم غير موجودة');
        }

        // Update salary details
        $salary->update([
            'salary'   => $validatedData['salary'] ?? 0,
            'cost_per_day'   => $validatedData['cost_per_day'] ?? 0,
            'cost_per_hour'  => $validatedData['cost_per_hour'] ?? 0,
            'bons_hour'      => $validatedData['bons_hour'] ?? 0,
            'discount_hour'  => $validatedData['discount_hour'] ?? 0,
        ]);
    }
    //barcodes
    public function barcodes()
    {
        $emplotyeeBarcode=Employee::get();
        return view('HR/Employee/barcode',compact('emplotyeeBarcode'));
    }
    //qrCdoe
    public function qrCdoe()
    {
        $emplotyeeqrCdoe=Employee::get();
        return view('HR/Employee/qrCdoe',compact('emplotyeeqrCdoe'));
    }
    public function generateQRCodes()
    {
        $employees = Employee::all();

        foreach ($employees as $employee) {
            // $employee->barcode = str_pad(mt_rand(0, 9999999999), 7, '0', STR_PAD_LEFT);
            $employee->qr_code = str_pad(mt_rand(0, 9999999999), 7, '0', STR_PAD_LEFT);
            $employee->update();
        }

        return redirect()->back()->with('success', 'تم تحديث جميع الأكواد بنجاح');
    }
    public function generateBarcodes()
    {
        $employees = Employee::all();

        foreach ($employees as $employee) {
            $employee->barcode = str_pad(mt_rand(0, 9999999999), 7, '0', STR_PAD_LEFT);
            // $employee->qr_code = str_pad(mt_rand(0, 9999999999), 7, '0', STR_PAD_LEFT);
            $employee->update();
        }

        return redirect()->back()->with('success', 'تم تحديث جميع الأكواد بنجاح');
    }
}
