<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\ProblemStatus;
use App\Models\ProblemStatement;
use App\Models\ClassificationNames;
use App\Http\Controllers\Controller;
use App\Models\AtudeienceSetting;
use App\Models\PayrollSetting;

class SettingCtrl extends Controller
{
    //the statments for visites
    public function statments()
    {
        $data=ProblemStatement::get();
        return view('Settings.statatments',compact('data'));
    }
    //savestatments
    public function savestatments(Request $request)
    {
        // Validate the input
        $request->validate([
            'data' => 'required|unique:problem_statements,name',
        ], [
            'data.required' => 'البند مطلوب',
            'data.unique' => 'هذا الاسم مسجل ',
        ]);

        try {
            // Create a new instance of the model
            $data = new ProblemStatement();
            $data->name = $request->input('data');
            $data->save();

            // Return a JSON response
            return response()->json([
                'message' => 'تمت إضافة العملية بنجاح!',
            ], 201); // 201 Created
        } catch (\Exception $e) {
            // Handle any exceptions
            return response()->json([
                'message' => 'حدث خطأ أثناء إضافة البيانات بنجاح: ' . $e->getMessage(),
            ], 500); // 500 Internal Server Error
        }
    }
    //update statment
    public function updateStatements(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:problem_statements,name,' . $id,
        ]);

        $data = ProblemStatement::findOrFail($id);
        $data->name = $request->input('name');
        $data->save();

        return response()->json(['message' => 'تم تعديل الاسم بنجاح!'], 200);
    }
    //delete statment
    public function deleteStatement($id)
    {
        $data = ProblemStatement::findOrFail($id);
        $data->delete();
        return response()->json(['message' => 'تم حذف العنصر بنجاح!'], 200);
    }
    //classfication
    public function classfications()
    {
        $data=ClassificationNames::find(1);
        return view('Settings.classfications',compact('data'));
    }
    //update classfications
    public function updateClassification(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'classification1' => 'required',
            'classification2' => 'required',
            'classification3' => 'required',
        ], [
            'classification1.required' => 'التصنيف 1 مطلوب',
            'classification2.required' => 'التصنيف 2 مطلوب',
            'classification3.required' => 'التصنيف 3 مطلوب',
        ]);
    
        // Check for duplicate classifications
        if (
            $request->classification1 === $request->classification2 ||
            $request->classification1 === $request->classification3 ||
            $request->classification2 === $request->classification3
        ) {
            return response()->json([
                'message' => 'لا يمكن أن تكون التصنيفات مكررة. يرجى إدخال قيم مختلفة.',
            ], 422); // 422 Unprocessable Entity
        }
        try {
            $data = ClassificationNames::find($request->id);
    
            if (!$data) {
                return response()->json([
                    'message' => 'لم يتم العثور على البيانات.',
                ], 404); // 404 Not Found
            }
            $data->classification1 = $request->input('classification1');
            $data->classification2 = $request->input('classification2');
            $data->classification3 = $request->input('classification3');
            $data->update();
    
            return response()->json([
                'message' => 'تمت تعديل البيانات بنجاح!',
            ], 200); // 200 OK
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'حدث خطأ أثناء تعديل البيانات: ' . $e->getMessage(),
            ], 500); // 500 Internal Server Error
        }
    }
    //atudience systing
    public function atudienceSetting()
    {
        $atudience=AtudeienceSetting::find(1);
        return view('Settings/atudience',compact('atudience'));
    }
    //update Atudiences Setting
    public function updateAtudiencesSetting(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'shift_hours' => 'required',
            'atudiences_type' => 'required',
            'last_action' => 'required',
            'work_days' => 'required',

        ]);
    
       
        try {
            $data = AtudeienceSetting::find($request->id);
    
            if (!$data) {
                return response()->json([
                    'message' => 'لم يتم العثور على البيانات.',
                ], 404); // 404 Not Found
            }
            $data->shift_hours = $request->input('shift_hours');
            $data->atudiences_type = $request->input('atudiences_type');
            $data->last_action = $request->input('last_action');
            $data->work_days = $request->input('work_days');

            $data->update();
    
            return response()->json([
                'message' => 'تمت تعديل البيانات بنجاح!',
            ], 200); // 200 OK
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'حدث خطأ أثناء تعديل البيانات: ' . $e->getMessage(),
            ], 500); // 500 Internal Server Error
        }
    }
    //payroll Setting
    public function payrollSetting()
    {
        $data=PayrollSetting::find(1);
        return view('Settings/payroll',compact('data'));
    }
    //update Payroll Setting
    public function updatePayrollSetting(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'bons_hour' => 'required',
            'descount_hour' => 'required',
        ]);
    
       
        try {
            $data = PayrollSetting::find($request->id);
    
            if (!$data) {
                return response()->json([
                    'message' => 'لم يتم العثور على البيانات.',
                ], 404); // 404 Not Found
            }
            $data->descount_hour = $request->input('descount_hour');
            $data->bons_hour = $request->input('bons_hour');
            $data->update();
    
            return response()->json([
                'message' => 'تمت تعديل البيانات بنجاح!',
            ], 200); // 200 OK
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'حدث خطأ أثناء تعديل البيانات: ' . $e->getMessage(),
            ], 500); // 500 Internal Server Error
        }
    }
    
}
