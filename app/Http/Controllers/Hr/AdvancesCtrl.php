<?php

namespace App\Http\Controllers\Hr;

use App\Models\Advance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;

class AdvancesCtrl extends Controller
{
    //add new advance
     //update Atudiences Setting
     public function addAdvance(Request $request)
     {
         $request->validate([
             'advance' => 'required',
             'note' => 'required',
             'employee_id'=>'required|exists:employees,id',
         ]);
     
        
         try {
             $data = new Advance();
           
             $data->advance = $request->input('advance');
             $data->note = $request->input('note');
             $data->employee_id = $request->input('employee_id');
             $data->save();
     
             return response()->json([
                 'message' => 'تمت حفظ البيانات بنجاح!',
             ], 200); // 200 OK
         } catch (\Exception $e) {
             return response()->json([
                 'message' => 'حدث خطأ أثناء حفظ البيانات: ' . $e->getMessage(),
             ], 500); // 500 Internal Server Error
         }
     }
     //epdate Advance
     public function updateAdvance(Request $request)
     {
        $request->validate([
            'id'=>'required|exists:advances,id',
            'advance' => 'required',
            'note' => 'required',
        ]);
    
       
        try {
            $data = Advance::find($request->id);
            $data->advance = $request->input('advance');
            $data->note = $request->input('note');
            $data->update();
    
            return response()->json([
                'message' => 'تمت حفظ البيانات بنجاح!',
            ], 200); // 200 OK
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'حدث خطأ أثناء حفظ البيانات: ' . $e->getMessage(),
            ], 500); // 500 Internal Server Error
        }
     }
     //delete Advance
     public function deleteAdvance($encryptId)
     {
        try{ 
            $id=Crypt::decryptString($encryptId);
            $data=Advance::find($id);
            if(!$data)
            {
                return redirect()->back()->with(['error' => 'فشل في جلب البيانات']);
            }
            $data->delete();
            return redirect()->back()->with('success', 'تم حذف بيانات الرواتب بنجاح!');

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
}
