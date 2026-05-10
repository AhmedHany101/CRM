<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Client;
use App\Models\Problem;
use Illuminate\Http\Request;
use App\Models\ProblemStatus;
use App\Models\ProblemStatement;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;

class VisitsCtrl extends Controller
{
    //active Visits view
    public function activeVisits()
    {
        $data = Problem::where('status', 0)->where('type', 0)->orderBy('created_at', 'desc')->get();
        $statements = ProblemStatement::get();
        return view('Visits.activeVisits', compact('data', 'statements'));
    }
    //active Visits view
    public function unActiveVisits()
    {
        $data = Problem::where('status', 1)->where('type', 0)->orderBy('created_at', 'desc')->get();
        return view('Visits.unactiveVisits', compact('data'));
    }
    //add Problem Status
    public function addProblemStatus()
    {
        return view('Visits.addStatus');
    }
    //add visite
    public function addVisite()
    {
        $roles = [env('SUPPORT_USER'), env('MANAGER_USER')];
        $users = User::whereIn('type', $roles)->get();
        $clients = Client::get();
        $statment = ProblemStatement::get();
        return view('Visits.addVisite', compact('clients', 'users', 'statment'));
    }
    //save visit
    public function saveVisit(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'user_id' => 'required|exists:users,id',
            'statment_id' => 'required|exists:problem_statements,id',
            'module' => 'required|string',
            'reason' => 'nullable|string',
            'start_date' => 'nullable|date',
            'status' => 'required|in:0,1', // Updated here
        ], [
            'client_id.required' => 'الرجاء اختيار العميل.',
            'client_id.exists' => 'العميل المحدد غير موجود.',
            'user_id.required' => 'الرجاء اختيار الموظف.',
            'user_id.exists' => 'الموظف المحدد غير موجود.',
            'statment_id.required' => 'الرجاء اختيار البند.',
            'statment_id.exists' => 'البند المحدد غير موجود.',
            'module.required' => 'الرجاء إدخال الوحدة.',
            'start_date.date' => 'يرجى إدخال تاريخ صحيح.',
            'status.required' => 'الرجاء اختيار الحالة.',
            'status.in' => 'الحالة المختارة غير صحيحة.',
        ]);
        // Create a new Visit instance
        $visit = new Problem();
        $visit->code = str_pad(mt_rand(0, 99999), 5, '0', STR_PAD_LEFT);

        $visit->client_id = $request->input('client_id');
        $visit->user_id = $request->input('user_id');
        $visit->statement_id = $request->input('statment_id');
        $visit->module = $request->input('module');
        $visit->reason = $request->input('reason');
        $visit->start_date = $request->input('start_date');
        $visit->status = $request->input('status');

        if ($request->input('status') == "1") {
            $visit->end_date = now();
        }

        // Save the data to the database
        $visit->save();

        // Redirect or return a response
        return redirect()->back()->with('success', 'تم حفظ البيانات بنجاح!');
    }
    //editeVisit
    public function editeVisit($encryptId)
    {
        $id = Crypt::decryptString($encryptId);
        $data = Problem::find($id);

        if (!$data) {
            return redirect()->back()->with('error', 'البيانات غير متوفرة!');
        }
        $roles = [env('SUPPORT_USER'), env('MANAGER_USER')];
        $users = User::whereIn('type', $roles)->get();
        $clients = Client::get();
        $statment = ProblemStatement::get();
        return view('Visits.editeVisit', compact('data', 'clients', 'users', 'statment'));
    }
    //update visit
    public function updateVisit(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:problems,id',
            'client_id' => 'required|exists:clients,id',
            'user_id' => 'required|exists:users,id',
            'statment_id' => 'required|exists:problem_statements,id',
            'module' => 'required|string',
            'reason' => 'nullable|string',
            'start_date' => 'nullable|date',
            'status' => 'required|in:0,1', // Updated here
        ], [
            'client_id.required' => 'الرجاء اختيار العميل.',
            'client_id.exists' => 'العميل المحدد غير موجود.',
            'user_id.required' => 'الرجاء اختيار الموظف.',
            'user_id.exists' => 'الموظف المحدد غير موجود.',
            'statment_id.required' => 'الرجاء اختيار البند.',
            'statment_id.exists' => 'البند المحدد غير موجود.',
            'module.required' => 'الرجاء إدخال الوحدة.',
            'start_date.date' => 'يرجى إدخال تاريخ صحيح.',
            'status.required' => 'الرجاء اختيار الحالة.',
            'status.in' => 'الحالة المختارة غير صحيحة.',
        ]);
        // Create a new Visit instance
        $visit = Problem::find($request->id);
        if (!$visit) {
            return redirect()->back()->with('error', 'البيانات غير متوفرة!');
        }
        $visit->client_id = $request->input('client_id');
        $visit->user_id = $request->input('user_id');
        $visit->statement_id = $request->input('statment_id');
        $visit->module = $request->input('module');
        $visit->reason = $request->input('reason');
        $visit->start_date = $request->input('start_date');
        $visit->status = $request->input('status');
        if ($request->input('status') == "1") {
            $visit->end_date = now();
        }

        // Save the data to the database
        $visit->update();

        // Redirect or return a response
        return redirect()->back()->with('success', 'تم تعديل البيانات بنجاح!');
    }
    //delete visite
    public function deleteVisit($encryptId)
    {
        $id = Crypt::decryptString($encryptId);
        $data = Problem::find($id);
        if (!$data) {
            return redirect()->back()->with('error', 'البيانات غير متوفرة!');
        }
        $data->delete();
        if (auth()->user()->type === env('ADMIN_USER')) {
            return redirect('admin/active/visits')->with('success', 'تم حذف البيانات بنجاح!');
        } else {
            return redirect('support/dashboard')->with('success', 'تم حذف البيانات بنجاح!');
        }
    }
    //add Visit Status
    public function addVisitStatus(Request $request)
    {
        // Validate the input data
        $request->validate([
            'id' => 'required|exists:problems,id',
            'note' => 'required|string',
            'date' => 'nullable|date',
            'status' => 'required|in:0,1',
        ], [
            'id.required' => 'الرجاء تحديد معرف المشكلة.',
            'id.exists' => 'المشكلة المحددة غير موجودة.',
            'note.required' => 'الرجاء إدخال الملاحظات.',
            'note.string' => 'يجب أن تكون الملاحظات نصًا.',
            'date.date' => 'يرجى إدخال تاريخ صحيح.',
            'status.required' => 'الرجاء اختيار الحالة.',
            'status.in' => 'الحالة المختارة غير صحيحة. يجب أن تكون 0 أو 1.',
        ]);

        // Find the problem by ID
        $problem = Problem::find($request->id);
        if (!$problem) {
            return response()->json(['message' => 'المشكلة المحددة غير موجودة.'], 404);
        }

        // Create a new ProblemStatus instance
        $data = new ProblemStatus();
        $data->problem_id = $problem->id; // Ensure you're linking to the problem
        $data->note = $request->note;
        $data->date = $request->date;

        // Update the problem's end date and status if finished
        if ($request->input('status') == "1") {
            $problem->end_date = now();
            $problem->status = 1;
            $data->status = 1;
            $problem->update();
            $data->close_user_id  = $problem->user_id;
        } elseif ($request->input('status') == "0") {
            // Update only the updated_at timestamp
            $problem->status = 0;
            $problem->touch(); // This will update the updated_at timestamp
        }

        $data->save(); // Save the ProblemStatus

        // Return a success response
        return response()->json(['message' => 'تم تعديل الحالة بنجاح!'], 200);
    }
    //edite Visit Status
    public function editeVisitStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:problem_statuses,id',
            'note' => 'required|string',
            'date' => 'nullable|date',
            'editCaseStatus' => 'required|in:0,1',
        ], [
            'id.required' => 'الرجاء تحديد معرف المشكلة.',
            'id.exists' => 'المشكلة المحددة غير موجودة.',
            'note.required' => 'الرجاء إدخال الملاحظات.',
            'note.string' => 'يجب أن تكون الملاحظات نصًا.',
            'date.date' => 'يرجى إدخال تاريخ صحيح.',
            'editCaseStatus.required' => 'الرجاء اختيار الحالة.',
            'editCaseStatus.in' => 'الحالة المختارة غير صحيحة. يجب أن تكون 0 أو 1.',
        ]);
        $data = ProblemStatus::find($request->id);
        if (!$data) {
            return response()->json(['message' => 'البيانات  غير موجودة.'], 404);
        }
        $problem = Problem::find($data->problem_id);
        if (!$problem) {
            return response()->json(['message' => 'البيانات  غير موجودة.'], 404);
        }

        $data->date = $request->date;
        $data->note = $request->note;
        if ($request->input('editCaseStatus') == "1") {
            $problem->end_date = now();
            $problem->status = 1;
            $data->status = 1;
            $problem->update();
            $data->close_user_id  = $problem->user_id;
        } elseif ($request->input('editCaseStatus') == "0") {
            $problem->status = 0;
            $problem->touch();
        }
        $data->update();
        return response()->json(['message' => 'تم تعديل الحالة بنجاح!'], 200);
    }
    //status reports
    public function statusReport($encryptId)
    {
        $id = Crypt::decryptString($encryptId);
        $data = Problem::find($id);
        if (!$data) {
            return redirect()->back()->with('error', 'البيانات غير متوفرة!');
        }
        return view('Visits.statusReport', compact('data'));
    }
    //delete Status
    public function deleteStatus($encryptId)
    {
        $id = Crypt::decryptString($encryptId);
        $data = ProblemStatus::find($id);
        if (!$data) {
            return redirect()->back()->with('error', 'البيانات غير متوفرة!');
        }
        $data->delete();
        return redirect()->back()->with('success', 'تم حذف البيانات بنجاح!');
    }

    public function processFilter(Request $request)
    {
        // Initialize the query
        $query = Problem::where('status', 0);

        // Filter by statement ID
        if ($request->has('statement_id') && $request->statement_id) {
            $query->where('statement_id', $request->statement_id);
        }

        // Filter by start date range
        if ($request->has('start_date_from') && $request->start_date_from) {
            $query->whereDate('start_date', '>=', $request->start_date_from);
        }
        if ($request->has('start_date_to') && $request->start_date_to) {
            $query->whereDate('start_date', '<=', $request->start_date_to);
        }

        // Execute the query and return the result as JSON
        return response()->json($query->with(['client', 'user', 'statement'])->get());
    }



    //     public function processFilter(Request $request)
    // {
    //     Log::info($request->all()); // This logs the incoming data for debugging
    //     $data = Problem::where('status', 0);

    //     if ($request->statement_id) {
    //         $data->where('statement_id', $request->statement_id);
    //     }

    //     return response()->json($data->get());
    // }

    public function addClientNotice(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:clients,id',
            'note' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }


        $data = new Problem();
        $data->client_id = $request->id;
        $data->module = $request->note;
        $data->type = 2;
        $data->user_id = auth()->user()->id;
        $data->save();

        return response()->json(['message' => 'تم اضافة الملاحظة بنجاح'], 200);
    }
    //UpdateClientNote


    public function UpdateClientNote(Request $request)
    {
        try {
            // Validate request
            $request->validate([
                'id' => 'required|exists:problems,id',
                'note' => 'required|string'
            ]);

            // Find the problem
            $problem = Problem::findOrFail($request->id);

            // Update the note
            $problem->module = $request->note;
            $problem->save();

            return response()->json(['message' => 'تم تعديل الملاحظة بنجاح'], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'حدث خطأ أثناء تحديث الملاحظة',
                'error' => $exception->getMessage()
            ], 400);
        }
    }
}
